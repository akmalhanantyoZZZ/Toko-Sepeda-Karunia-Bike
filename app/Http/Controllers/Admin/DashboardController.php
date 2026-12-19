<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $now = Carbon::now();

        $pesananBaru = 18;
        $pesananHariIni = 4;
        if (Schema::hasTable('orders')) {
            $pesananBaru = DB::table('orders')->count();
            if (Schema::hasColumn('orders', 'created_at')) {
                $pesananHariIni = DB::table('orders')
                    ->whereDate('created_at', $now->toDateString())
                    ->count();
            }
        }

        $sewaMenunggu = 4;
        if (Schema::hasTable('rentals')) {
            $sewaMenunggu = Schema::hasColumn('rentals', 'status_sewa')
                ? DB::table('rentals')->whereIn('status_sewa', ['menunggu_bayar', 'menunggu'])->count()
                : DB::table('rentals')->count();
        }

        $servisBerjalan = 12;
        $servisPerluTindakanCount = 3;
        if (Schema::hasTable('services')) {
            $servisBerjalan = Schema::hasColumn('services', 'status_servis')
                ? DB::table('services')->whereIn('status_servis', ['menunggu', 'dikonfirmasi', 'dikerjakan', 'diproses'])->count()
                : DB::table('services')->count();
            $servisPerluTindakanCount = Schema::hasColumn('services', 'status_servis')
                ? DB::table('services')->whereIn('status_servis', ['menunggu', 'dikonfirmasi', 'dikerjakan', 'diproses'])->count()
                : min(3, $servisBerjalan);
        }

        $pendapatan = 48650000;
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'total_harga')) {
            $totalOrders = (int) DB::table('orders')->sum('total_harga');
            if ($totalOrders > 0) {
                $pendapatan = $totalOrders;
            }
        }

        $kpis = [
            'pesanan_baru' => $pesananBaru,
            'pesanan_hari_ini' => $pesananHariIni,
            'sewa_menunggu' => $sewaMenunggu,
            'servis_berjalan' => $servisBerjalan,
            'servis_perlu_tindakan' => $servisPerluTindakanCount,
            'pendapatan' => $pendapatan,
            'pertumbuhan_pendapatan' => '+14% vs bulan lalu',
        ];

        $chartLabels = ['1 Des', '5 Des', '10 Des', '15 Des', '20 Des', '25 Des', '30 Des'];
        $chartValues = [18000000, 24500000, 21000000, 34000000, 31500000, 42500000, $pendapatan];

        $layananStats = [
            ['label' => 'Beli Sepeda', 'count' => 24, 'max' => 40],
            ['label' => 'Beli Aksesori', 'count' => 38, 'max' => 40],
            ['label' => 'Sewa Sepeda', 'count' => 19, 'max' => 40],
            ['label' => 'Servis Sepeda', 'count' => 27, 'max' => 40],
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
            'layananStats',
            'pesananTerbaru',
            'servisTindakan',
            'sewaMenungguKonfirmasi',
            'notifikasiAdmin'
        ));
    }
}
