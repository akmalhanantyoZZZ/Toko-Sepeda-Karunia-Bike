<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Rental;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembayaranController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const LABEL_STATUS = [
        'lunas' => 'Berhasil',
        'menunggu' => 'Menunggu',
        'kedaluwarsa' => 'Kedaluwarsa',
    ];

    private const LABEL_BATAL = 'Dibatalkan';

    public function index(): View
    {
        $totalPerStatus = $this->transaksi()
            ->groupBy('status_pembayaran')
            ->selectRaw('status_pembayaran, SUM(jumlah) as total')
            ->pluck('total', 'status_pembayaran');

        $ringkasan = [];
        foreach (array_keys(self::LABEL_STATUS) as $status) {
            $ringkasan[$status] = (int) ($totalPerStatus[$status] ?? 0);
        }
        $ringkasan['kedaluwarsa'] += (int) ($totalPerStatus['dibatalkan'] ?? 0);

        $transaksi = $this->transaksiTerbaru()->paginate(20);
        $transaksi->through(function (object $baris): object {
            $baris->waktu = $this->waktuToko($baris->waktu)->translatedFormat('j M H:i');

            return $baris;
        });

        return view('admin.pembayaran.index', [
            'ringkasan' => $ringkasan,
            'transaksi' => $transaksi,
            'labelStatus' => [...self::LABEL_STATUS, 'dibatalkan' => self::LABEL_BATAL],
        ]);
    }

    public function updateStatus(Request $request, string $kode): RedirectResponse
    {
        $validated = $request->validate([
            'status_pembayaran' => ['required', Rule::in(array_keys(self::LABEL_STATUS))],
        ]);

        $transaksi = Order::query()->where('kode_order', $kode)->first()
            ?? Rental::query()->where('kode_sewa', $kode)->first()
            ?? Service::query()->where('kode_servis', $kode)->firstOrFail();

        $statusTransaksi = $transaksi->status_pesanan ?? $transaksi->status_sewa ?? $transaksi->status_servis;
        if ($statusTransaksi === 'dibatalkan') {
            return back(fallback: route('admin.pembayaran.index'))
                ->with('error', "Pembayaran {$kode} tidak diubah karena transaksinya sudah dibatalkan.");
        }

        $status = $validated['status_pembayaran'];
        $statusTersimpan = $status;

        if ($transaksi instanceof Service) {
            // Servis dibayar di toko setelah selesai, jadi tidak punya status kedaluwarsa.
            abort_if($status === 'kedaluwarsa', 422);
            $statusTersimpan = $status === 'lunas' ? 'lunas_di_toko' : 'belum_lunas';
        }

        if ($transaksi->status_pembayaran !== $statusTersimpan) {
            $transaksi->update([
                'status_pembayaran' => $statusTersimpan,
                'waktu_bayar' => $status === 'lunas' ? now() : null,
            ]);
        }

        $pesan = match ($status) {
            'lunas' => "Pembayaran {$kode} ditandai lunas.",
            'kedaluwarsa' => "Pembayaran {$kode} ditandai kedaluwarsa.",
            default => "Pembayaran {$kode} dikembalikan ke menunggu.",
        };

        return back(fallback: route('admin.pembayaran.index'))->with('success', $pesan);
    }

    public function exportCsv(): StreamedResponse
    {
        $namaFile = 'pembayaran-karunia-bike-'.now('Asia/Jakarta')->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $file = fopen('php://output', 'w');

            // Penanda UTF-8 dan pemisah titik koma supaya kolomnya rapi saat dibuka di Excel Indonesia.
            fwrite($file, "\xEF\xBB\xBF");
            $this->tulisBaris($file, ['Order ID', 'Layanan', 'Pelanggan', 'Metode', 'Jumlah', 'Status', 'Waktu']);

            foreach ($this->transaksiTerbaru()->cursor() as $baris) {
                $this->tulisBaris($file, [
                    $baris->kode,
                    $baris->layanan,
                    $baris->pelanggan,
                    $baris->metode_pembayaran,
                    (int) $baris->jumlah,
                    self::LABEL_STATUS[$baris->status_pembayaran] ?? self::LABEL_BATAL,
                    $this->waktuToko($baris->waktu)->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Gabungan pembayaran dari pesanan beli, sewa, dan servis.
     */
    private function transaksi(): Builder
    {
        $pembelian = $this->pembayaranDari('orders', 'kode_order', 'status_pesanan', 'Beli Sepeda & Aksesori');
        $penyewaan = $this->pembayaranDari('rentals', 'kode_sewa', 'status_sewa', 'Sewa Sepeda');

        return DB::query()->fromSub($pembelian->unionAll($penyewaan)->unionAll($this->pembayaranServis()), 'transaksi');
    }

    private function transaksiTerbaru(): Builder
    {
        return $this->transaksi()->orderByDesc('waktu')->orderByDesc('kode');
    }

    /**
     * Transaksi yang dibatalkan diberi status sendiri supaya tidak dihitung sebagai uang masuk atau tagihan.
     */
    private function pembayaranDari(string $tabel, string $kolomKode, string $kolomStatus, string $layanan): Builder
    {
        return DB::table($tabel)
            ->join('users', 'users.id', '=', "{$tabel}.user_id")
            ->select([
                "{$tabel}.{$kolomKode} as kode",
                'users.name as pelanggan',
                "{$tabel}.metode_pembayaran",
                "{$tabel}.total_harga as jumlah",
            ])
            ->selectRaw("CASE WHEN {$tabel}.{$kolomStatus} = 'dibatalkan' THEN 'dibatalkan' ELSE {$tabel}.status_pembayaran END as status_pembayaran")
            ->selectRaw('? as layanan', [$layanan])
            ->selectRaw("COALESCE({$tabel}.waktu_bayar, {$tabel}.created_at) as waktu");
    }

    /**
     * Servis baru ikut dihitung setelah admin mengisi biayanya.
     */
    private function pembayaranServis(): Builder
    {
        return DB::table('services')
            ->where('estimasi_biaya', '>', 0)
            ->where('status_servis', '!=', 'dibatalkan')
            ->select(['kode_servis as kode', 'nama_pelanggan as pelanggan'])
            ->selectRaw("'Bayar di Toko' as metode_pembayaran")
            ->addSelect('estimasi_biaya as jumlah')
            ->selectRaw("CASE WHEN status_pembayaran = 'lunas_di_toko' THEN 'lunas' ELSE 'menunggu' END as status_pembayaran")
            ->selectRaw('? as layanan', ['Servis Sepeda'])
            ->selectRaw('COALESCE(waktu_bayar, created_at) as waktu');
    }

    private function waktuToko(string $waktu): Carbon
    {
        return Carbon::parse($waktu)->timezone('Asia/Jakarta')->locale('id');
    }

    /**
     * @param  resource  $file
     * @param  list<int|string|null>  $kolom
     */
    private function tulisBaris($file, array $kolom): void
    {
        // Teks berawalan = + - @ dibaca Excel sebagai rumus, jadi diberi tanda petik.
        $aman = array_map(
            fn (int|string|null $isi): int|string|null => is_string($isi) && preg_match('/^[=+\-@\t\r]/', $isi) ? "'".$isi : $isi,
            $kolom,
        );

        fputcsv($file, $aman, ';', '"', '');
    }
}
