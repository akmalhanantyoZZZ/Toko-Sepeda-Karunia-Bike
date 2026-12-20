<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Rental;
use App\Models\Service;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * @var list<string>
     */
    private const KATEGORI_SEPEDA = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh'];

    /**
     * @var list<string>
     */
    private const KATEGORI_AKSESORI = ['aksesoris', 'helm', 'lampu', 'sparepart'];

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
            ['label' => 'Beli Sepeda', 'count' => $this->jumlahPesanan(self::KATEGORI_SEPEDA)],
            ['label' => 'Beli Aksesori', 'count' => $this->jumlahPesanan(self::KATEGORI_AKSESORI)],
            ['label' => 'Sewa Sepeda', 'count' => Rental::query()->count()],
            ['label' => 'Servis Sepeda', 'count' => Service::query()->count()],
        ];

        $pesananTerbaru = collect([
            (object) [
                'kode' => 'BL-0021',
                'pelanggan' => 'Rizky Pratama',
                'total' => 7250000,
                'status' => 'Diproses',
                'type' => 'proses',
            ],
            (object) [
                'kode' => 'BL-0020',
                'pelanggan' => 'Siti Rahmawati',
                'total' => 5450000,
                'status' => 'Selesai',
                'type' => 'selesai',
            ],
        ]);

        if (Schema::hasTable('orders')) {
            $query = DB::table('orders');
            if (Schema::hasColumn('orders', 'created_at')) {
                $query->orderByDesc('created_at');
            } else {
                $query->orderByDesc('id');
            }
            $rows = $query->limit(5)->get();
            if ($rows->isNotEmpty()) {
                $pesananTerbaru = $rows->map(function ($row) {
                    $statusRaw = strtolower((string) ($row->status_pesanan ?? $row->status ?? 'diproses'));
                    $isDone = in_array($statusRaw, ['selesai', 'completed', 'lunas'], true);

                    return (object) [
                        'kode' => $row->kode_order ?? ('BL-'.str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)),
                        'pelanggan' => $row->nama_penerima ?? $row->nama_pelanggan ?? 'Pelanggan',
                        'total' => (int) ($row->total_harga ?? $row->total ?? 0),
                        'status' => $isDone ? 'Selesai' : ucfirst(str_replace('_', ' ', $statusRaw)),
                        'type' => $isDone ? 'selesai' : 'proses',
                    ];
                });
            }
        }

        $servisTindakan = collect([
            (object) [
                'kode' => 'SV-0007',
                'status' => 'Dikerjakan',
                'status_color' => 'text-[#C84B11]',
                'meta' => 'Polygon Xtrada 7 • Alin',
            ],
            (object) [
                'kode' => 'SV-0008',
                'status' => 'Antrean Masuk',
                'status_color' => 'text-[#6B7280]',
                'meta' => 'United Trifold • Bagus',
            ],
        ]);

        if (Schema::hasTable('services')) {
            $query = DB::table('services');
            if (Schema::hasColumn('services', 'status_servis')) {
                $query->whereIn('status_servis', ['menunggu', 'dikonfirmasi', 'dikerjakan', 'diproses', 'antrean']);
            }
            $rows = $query->orderByDesc('id')->limit(3)->get();
            if ($rows->isNotEmpty()) {
                $servisTindakan = $rows->map(function ($row) {
                    $st = strtolower((string) ($row->status_servis ?? 'menunggu'));
                    $inProgress = in_array($st, ['dikerjakan', 'diproses'], true);
                    $sepeda = $row->jenis_sepeda ?? 'Unit Sepeda';
                    $pelanggan = $row->nama_pelanggan ?? 'Pelanggan';

                    return (object) [
                        'kode' => $row->kode_servis ?? ('SV-'.str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)),
                        'status' => $inProgress ? 'Dikerjakan' : ($st === 'dikonfirmasi' ? 'Cek Mekanik' : 'Antrean Masuk'),
                        'status_color' => $inProgress ? 'text-[#C84B11]' : 'text-[#6B7280]',
                        'meta' => $sepeda.' • '.$pelanggan,
                    ];
                });
            }
        }

        $sewaMenungguKonfirmasi = collect([
            (object) [
                'kode' => 'SW-0012',
                'meta' => 'Polygon Xtrada 7 • Alin',
                'jadwal' => 'Mulai 5 Des 2026',
            ],
        ]);

        if (Schema::hasTable('rentals')) {
            $query = DB::table('rentals');
            if (Schema::hasColumn('rentals', 'status_sewa')) {
                $query->whereIn('status_sewa', ['menunggu_bayar', 'menunggu']);
            }
            $rows = $query->orderByDesc('id')->limit(2)->get();
            if ($rows->isNotEmpty()) {
                $sewaMenungguKonfirmasi = $rows->map(function ($row) {
                    $productName = 'Unit Sepeda';
                    if (Schema::hasTable('products') && isset($row->product_id)) {
                        $prod = DB::table('products')->where('id', $row->product_id)->first();
                        if ($prod && isset($prod->nama_produk)) {
                            $productName = $prod->nama_produk;
                        }
                    }
                    $customerName = 'Penyewa';
                    if (Schema::hasTable('users') && isset($row->user_id)) {
                        $usr = DB::table('users')->where('id', $row->user_id)->first();
                        if ($usr && isset($usr->name)) {
                            $customerName = $usr->name;
                        }
                    }
                    $tgl = isset($row->tanggal_mulai)
                        ? 'Mulai '.Carbon::parse($row->tanggal_mulai)->translatedFormat('j M Y')
                        : 'Menunggu jadwal';

                    return (object) [
                        'kode' => $row->kode_sewa ?? ('SW-'.str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)),
                        'meta' => $productName.' • '.$customerName,
                        'jadwal' => $tgl,
                    ];
                });
            }
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $pesananTerbaru = $pesananTerbaru->filter(fn ($item) => str_contains(mb_strtolower($item->kode), $needle) || str_contains(mb_strtolower($item->pelanggan), $needle)
            )->values();
            $servisTindakan = $servisTindakan->filter(fn ($item) => str_contains(mb_strtolower($item->kode), $needle) || str_contains(mb_strtolower($item->meta), $needle)
            )->values();
            $sewaMenungguKonfirmasi = $sewaMenungguKonfirmasi->filter(fn ($item) => str_contains(mb_strtolower($item->kode), $needle) || str_contains(mb_strtolower($item->meta), $needle)
            )->values();
        }

        $servisNotifUrl = route('admin.servis.show-kode', ['kode' => 'SV-0007']);
        if (Schema::hasTable('services')) {
            $srvTarget = Schema::hasColumn('services', 'kode_servis')
                ? DB::table('services')->where('kode_servis', 'SV-0007')->first()
                : null;

            if ($srvTarget && isset($srvTarget->id)) {
                $servisNotifUrl = route('admin.servis.show', ['service' => $srvTarget->id]);
            }
        }

        $notifikasiAdmin = [
            [
                'title' => 'Pesanan Baru BL-0021',
                'subtitle' => 'Alinda Cahyani • Rp 7.250.000',
                'url' => route('admin.pesanan-beli.show', ['kode' => 'BL-0021']),
            ],
            [
                'title' => 'Sewa Menunggu SW-0012',
                'subtitle' => 'Alin • Polygon Xtrada 7 (3 hari)',
                'url' => route('admin.pesanan-sewa.show', ['kode' => 'SW-0012']),
            ],
            [
                'title' => 'Servis SV-0007 Dikerjakan',
                'subtitle' => 'Estimasi selesai 7 Des 2026',
                'url' => $servisNotifUrl,
            ],
        ];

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
     * Pembayaran beli dan sewa yang sudah lunas, dijumlahkan per tanggal.
     *
     * @return Collection<string, int>
     */
    private function pendapatanHarian(Carbon $sejak): Collection
    {
        $lunas = fn (string $tabel): Builder => DB::table($tabel)
            ->where('status_pembayaran', 'lunas')
            ->selectRaw('total_harga, COALESCE(waktu_bayar, created_at) as waktu');

        return DB::query()
            ->fromSub($lunas('orders')->unionAll($lunas('rentals')), 'pembayaran')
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
            ->whereHas('items.product', fn (EloquentBuilder $query) => $query->whereIn('kategori', $kategori))
            ->count();
    }
}
