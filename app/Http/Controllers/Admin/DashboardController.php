<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Service;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $now = Carbon::now();

        $servisBerjalan = Service::query()->whereIn('status_servis', ['menunggu', 'dikonfirmasi', 'dikerjakan', 'diproses'])->count();

        $pendapatanHarian = $this->pendapatanHarian($now->copy()->subMonthNoOverflow()->startOfMonth());
        $awalBulan = $now->copy()->startOfMonth()->toDateString();
        $pendapatanBulanIni = (int) $pendapatanHarian->filter(fn (int $jumlah, string $tanggal): bool => $tanggal >= $awalBulan)->sum();
        $pendapatanBulanLalu = (int) $pendapatanHarian->sum() - $pendapatanBulanIni;

        $kpis = [
            'pesanan_baru' => Order::query()->where('status_pesanan', 'menunggu_konfirmasi')->count(),
            'pesanan_hari_ini' => Order::query()->where('status_pesanan', 'menunggu_konfirmasi')->whereDate('created_at', $now->toDateString())->count(),
            'sewa_menunggu' => Rental::query()->where('status_sewa', 'menunggu_bayar')->count(),
            'servis_berjalan' => $servisBerjalan,
            'servis_perlu_tindakan' => $servisBerjalan,
            'pendapatan' => $pendapatanBulanIni,
            'pertumbuhan_pendapatan' => $pendapatanBulanLalu > 0
                ? sprintf('%+d%% vs bulan lalu', round(($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu * 100))
                : 'Belum ada data bulan lalu',
            'pendapatan_turun' => $pendapatanBulanIni < $pendapatanBulanLalu,
        ];

        $chartLabels = [];
        $chartValues = [];
        $terkumpul = 0;
        foreach (CarbonPeriod::create($awalBulan, $now->toDateString()) as $tanggal) {
            $terkumpul += $pendapatanHarian->get($tanggal->toDateString(), 0);
            $chartLabels[] = $tanggal->locale('id')->translatedFormat('j M');
            $chartValues[] = $terkumpul;
        }
        $bulanGrafik = $now->copy()->locale('id')->translatedFormat('F Y');

        $layananStats = [
            ['label' => 'Beli Sepeda', 'count' => $this->jumlahPesanan(array_keys(Product::KATEGORI_SEPEDA))],
            ['label' => 'Beli Aksesori', 'count' => $this->jumlahPesanan(array_keys(Product::KATEGORI_AKSESORI))],
            ['label' => 'Sewa Sepeda', 'count' => Rental::query()->where('status_sewa', '!=', 'dibatalkan')->count()],
            ['label' => 'Servis Sepeda', 'count' => Service::query()->where('status_servis', '!=', 'dibatalkan')->count()],
        ];

        $pesananTerbaru = Order::query()
            ->with('user')
            ->when($search !== '', fn (EloquentBuilder $query) => $query->where(
                fn (EloquentBuilder $query) => $query->whereLike('kode_order', "%{$search}%")
                    ->orWhereHas('user', fn (EloquentBuilder $user) => $user->whereLike('name', "%{$search}%"))
            ))
            ->latest()
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (Order $order): object => (object) [
                'kode' => $order->kode_order,
                'pelanggan' => $order->user->name,
                'total' => $order->total_harga,
                'status' => Order::LABEL_STATUS[$order->status_pesanan],
                'type' => match ($order->status_pesanan) {
                    'selesai' => 'selesai',
                    'dibatalkan' => 'batal',
                    default => 'proses',
                },
            ]);

        $servisTindakan = Service::query()
            ->whereIn('status_servis', ['menunggu', 'dikonfirmasi', 'dikerjakan', 'diproses'])
            ->when($search !== '', fn (EloquentBuilder $query) => $query->whereAny(['kode_servis', 'nama_pelanggan', 'jenis_sepeda'], 'like', "%{$search}%"))
            ->latest('id')
            ->limit(3)
            ->get()
            ->map(function (Service $service): object {
                $dikerjakan = in_array($service->status_servis, ['dikerjakan', 'diproses'], true);

                return (object) [
                    'kode' => $service->kode_servis,
                    'status' => $dikerjakan ? 'Dikerjakan' : ($service->status_servis === 'dikonfirmasi' ? 'Cek Mekanik' : 'Antrean Masuk'),
                    'status_color' => $dikerjakan ? 'text-[#C84B11]' : 'text-[#6B7280]',
                    'meta' => $service->jenis_sepeda.' • '.$service->nama_pelanggan,
                ];
            });

        $sewaMenungguKonfirmasi = Rental::query()
            ->with(['user', 'product'])
            ->where('status_sewa', 'menunggu_bayar')
            ->when($search !== '', fn (EloquentBuilder $query) => $query->where(
                fn (EloquentBuilder $query) => $query->whereLike('kode_sewa', "%{$search}%")
                    ->orWhereHas('user', fn (EloquentBuilder $user) => $user->whereLike('name', "%{$search}%"))
                    ->orWhereHas('product', fn (EloquentBuilder $product) => $product->whereLike('nama_produk', "%{$search}%"))
            ))
            ->latest('id')
            ->limit(2)
            ->get()
            ->map(fn (Rental $rental): object => (object) [
                'kode' => $rental->kode_sewa,
                'meta' => $rental->product->nama_produk.' • '.$rental->user->name,
                'jadwal' => $rental->jadwal(),
            ]);

        $notifikasiAdmin = $this->notifikasi();

        return view('admin.dashboard', compact(
            'search',
            'kpis',
            'chartLabels',
            'chartValues',
            'bulanGrafik',
            'layananStats',
            'pesananTerbaru',
            'servisTindakan',
            'sewaMenungguKonfirmasi',
            'notifikasiAdmin'
        ));
    }

    /**
     * Pesanan, sewa, dan servis yang belum ditangani admin, terbaru lebih dulu.
     *
     * @return list<array{title: string, subtitle: string, url: string}>
     */
    private function notifikasi(): array
    {
        $pesanan = Order::query()->with('user')->where('status_pesanan', 'menunggu_konfirmasi')->latest()->limit(5)->get()
            ->map(fn (Order $order): array => [
                'waktu' => $order->created_at,
                'title' => "Pesanan Baru {$order->kode_order}",
                'subtitle' => $order->user->name.' • Rp '.number_format($order->total_harga, 0, ',', '.'),
                'url' => route('admin.pesanan-beli.show', ['kode' => $order->kode_order]),
            ]);

        $sewa = Rental::query()->with(['user', 'product'])->where('status_sewa', 'menunggu_bayar')->latest()->limit(5)->get()
            ->map(fn (Rental $rental): array => [
                'waktu' => $rental->created_at,
                'title' => "Sewa Menunggu {$rental->kode_sewa}",
                'subtitle' => "{$rental->user->name} • {$rental->product->nama_produk} ({$rental->durasi_hari} hari)",
                'url' => route('admin.pesanan-sewa.show', ['kode' => $rental->kode_sewa]),
            ]);

        $servis = Service::query()->where('status_servis', 'menunggu')->latest()->limit(5)->get()
            ->map(fn (Service $service): array => [
                'waktu' => $service->created_at,
                'title' => "Servis Masuk {$service->kode_servis}",
                'subtitle' => "{$service->nama_pelanggan} • {$service->jenis_sepeda}",
                'url' => route('admin.servis.show', ['service' => $service->id]),
            ]);

        return $pesanan->toBase()->concat($sewa)->concat($servis)
            ->sortByDesc('waktu')
            ->take(5)
            ->map(fn (array $item): array => Arr::except($item, 'waktu'))
            ->values()
            ->all();
    }

    /**
     * Pembayaran beli, sewa, dan servis yang sudah lunas, dijumlahkan per tanggal.
     * Transaksi yang dibatalkan tidak dihitung karena uangnya dikembalikan ke pelanggan.
     *
     * @return Collection<string, int>
     */
    private function pendapatanHarian(Carbon $sejak): Collection
    {
        $lunas = fn (string $tabel, string $kolomStatus): Builder => DB::table($tabel)
            ->where('status_pembayaran', 'lunas')
            ->where($kolomStatus, '!=', 'dibatalkan')
            ->selectRaw('total_harga, COALESCE(waktu_bayar, created_at) as waktu');
        $servisLunas = DB::table('services')
            ->where('status_pembayaran', 'lunas_di_toko')
            ->where('status_servis', '!=', 'dibatalkan')
            ->selectRaw('estimasi_biaya as total_harga, COALESCE(waktu_bayar, created_at) as waktu');

        return DB::query()
            ->fromSub($lunas('orders', 'status_pesanan')->unionAll($lunas('rentals', 'status_sewa'))->unionAll($servisLunas), 'pembayaran')
            ->where('waktu', '>=', $sejak->toDateTimeString())
            ->get()
            ->groupBy(fn (object $baris): string => Carbon::parse($baris->waktu)->toDateString())
            ->map(fn (Collection $baris): int => (int) $baris->sum('total_harga'));
    }

    /**
     * @param  list<string>  $kategori
     */
    private function jumlahPesanan(array $kategori): int
    {
        return Order::query()
            ->where('status_pesanan', '!=', 'dibatalkan')
            ->whereHas('items.product', fn (EloquentBuilder $query) => $query->whereIn('kategori', $kategori))
            ->count();
    }
}
