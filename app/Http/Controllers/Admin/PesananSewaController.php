<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PesananSewaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');

        $pesanan = Rental::query()
            ->with(['user', 'product'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('kode_sewa', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $user) => $user->whereLike('name', "%{$search}%"));
                });
            })
            ->when(isset(Rental::LABEL_STATUS[$statusFilter]), fn (Builder $query) => $query->where('status_sewa', $statusFilter))
            ->latest()
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pesanan-sewa.index', [
            'pesanan' => $pesanan,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'labelStatus' => Rental::LABEL_STATUS,
        ]);
    }

    public function show(Request $request, string $kode = 'SW-0012')
    {
        $cleanKode = $kode ?: 'SW-0012';

        $sewa = [
            'kode' => $cleanKode,
            'pelanggan' => 'Alin',
            'no_whatsapp' => '0812-3456-7890',
            'sepeda' => 'Polygon Xtrada 7',
            'jadwal_sewa' => '5 – 8 Des 2026 (3 hari)',
            'total' => 150000,
            'status_sewa' => session('sewa_status_'.$cleanKode, 'Menunggu Konfirmasi'),
            'catatan_admin' => session('sewa_catatan_'.$cleanKode, ''),
        ];

        if (Schema::hasTable('rentals')) {
            $row = DB::table('rentals')
                ->where('kode_sewa', $cleanKode)
                ->orWhere('id', $cleanKode)
                ->first();

            if ($row) {
                $sewa['kode'] = $row->kode_sewa ?? $sewa['kode'];

                if (Schema::hasTable('users') && isset($row->user_id)) {
                    $usr = DB::table('users')->where('id', $row->user_id)->first();
                    if ($usr && ! empty($usr->name)) {
                        $sewa['pelanggan'] = $usr->name;
                    }
                    if ($usr && ! empty($usr->no_wa ?? $usr->no_whatsapp ?? $usr->telepon ?? null)) {
                        $sewa['no_whatsapp'] = $usr->no_wa ?? $usr->no_whatsapp ?? $usr->telepon;
                    }
                }

                if (Schema::hasTable('products') && isset($row->product_id)) {
                    $prod = DB::table('products')->where('id', $row->product_id)->first();
                    if ($prod && ! empty($prod->nama_produk)) {
                        $sewa['sepeda'] = $prod->nama_produk;
                    }
                }

                if (! empty($row->no_wa)) {
                    $sewa['no_whatsapp'] = $row->no_wa;
                }

                if (! empty($row->tanggal_mulai)) {
                    $days = max(1, (int) ($row->durasi_hari ?? 1));
                    $start = Carbon::parse($row->tanggal_mulai);
                    $end = $start->copy()->addDays($days);
                    $sewa['jadwal_sewa'] = $start->translatedFormat('j M').' – '.$end->translatedFormat('j M Y')." ({$days} hari)";
                }

                if (isset($row->total_harga) && (int) $row->total_harga > 0) {
                    $sewa['total'] = (int) $row->total_harga;
                } elseif (isset($row->total) && (int) $row->total > 0) {
                    $sewa['total'] = (int) $row->total;
                }

                $rawStatus = strtolower((string) ($row->status_sewa ?? $row->status ?? 'menunggu_konfirmasi'));
                $mappedStatus = match ($rawStatus) {
                    'siap_diambil', 'dikonfirmasi', 'konfirmasi' => 'Dikonfirmasi',
                    'sedang_disewa', 'disewa', 'berjalan' => 'Sedang Disewa',
                    'selesai', 'kembali' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                    default => 'Menunggu Konfirmasi',
                };

                $sewa['status_sewa'] = $mappedStatus;
                $sewa['catatan_admin'] = session('sewa_catatan_'.$sewa['kode'], (string) ($row->catatan_admin ?? ''));
            }
        }

        $waNumber = preg_replace('/\D+/', '', $sewa['no_whatsapp']);
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62'.substr($waNumber, 1);
        }
        $waText = urlencode("Halo {$sewa['pelanggan']}, konfirmasi penyewaan unit {$sewa['sepeda']} ({$sewa['kode']}) jadwal {$sewa['jadwal_sewa']} di Karunia Bike Purwokerto.");
        $waUrl = "https://wa.me/{$waNumber}?text={$waText}";

        $langkahAksi = [
            [
                'key' => 'Dikonfirmasi',
                'label' => '1. Konfirmasi Pesanan',
                'icon' => 'arrow_forward',
            ],
            [
                'key' => 'Sedang Disewa',
                'label' => '2. Tandai Sedang Disewa',
                'icon' => 'pedal_bike',
            ],
            [
                'key' => 'Selesai',
                'label' => '3. Tandai Selesai (Sepeda Kembali)',
                'icon' => 'check_circle',
            ],
        ];

        return view('admin.pesanan-sewa.show', compact('sewa', 'waUrl', 'langkahAksi'));
    }

    public function updateStatus(Request $request, string $kode)
    {
        $validated = $request->validate([
            'status_sewa' => ['required', 'string', 'max:100'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $cleanKode = $kode ?: 'SW-0012';
        $catatan = trim((string) ($validated['catatan_admin'] ?? ''));

        session([
            'sewa_status_'.$cleanKode => $validated['status_sewa'],
            'sewa_catatan_'.$cleanKode => $catatan,
        ]);

        if (Schema::hasTable('rentals')) {
            $query = DB::table('rentals')->where('kode_sewa', $cleanKode);
            if ($query->exists()) {
                $dbStatus = match ($validated['status_sewa']) {
                    'Dikonfirmasi' => 'siap_diambil',
                    'Sedang Disewa' => 'sedang_disewa',
                    'Selesai' => 'selesai',
                    'Dibatalkan' => 'dibatalkan',
                    default => 'menunggu_bayar',
                };

                $updateData = [];
                if (Schema::hasColumn('rentals', 'status_sewa')) {
                    $updateData['status_sewa'] = $dbStatus;
                } elseif (Schema::hasColumn('rentals', 'status')) {
                    $updateData['status'] = $dbStatus;
                }
                if (Schema::hasColumn('rentals', 'catatan_admin')) {
                    $updateData['catatan_admin'] = $catatan;
                }
                if (! empty($updateData)) {
                    $query->update($updateData);
                }
            }
        }

        return redirect()
            ->route('admin.pesanan-sewa.show', ['kode' => $cleanKode])
            ->with('success', 'Status sewa dan catatan admin berhasil disimpan.');
    }
}
