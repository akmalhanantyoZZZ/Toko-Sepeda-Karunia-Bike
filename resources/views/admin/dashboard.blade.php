<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Karunia Bike Purwokerto</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #FFF8EE;
            --bg-surface: #FFFFFF;
            --bg-sidebar: #FFFFFF;
            --bg-warm-subtle: #FFF4E6;
            --bg-amber-soft: #FEF3C7;
            --border-warm: #EADBC8;
            --accent-terracotta: #C84B11;
            --accent-terracotta-hover: #A83D0C;
            --accent-tint: #FFEDD5;
            --text-primary: #1E293B;
            --text-muted: #64748B;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-primary);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .admin-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-warm);
            border-radius: 16px;
        }

        .nav-item-active {
            background-color: var(--accent-terracotta);
            color: #FFFFFF;
        }

        .nav-item-idle {
            color: #334155;
        }

        .nav-item-idle:hover {
            background-color: var(--bg-warm-subtle);
            color: var(--text-primary);
        }
    </style>
</head>
<body class="antialiased">
    @php
        $isDashboardActive = request()->routeIs('admin.dashboard');
        $isProdukActive = request()->routeIs('admin.produk.*');
        $isPesananBeliActive = request()->routeIs('admin.pesanan-beli.*');
        $isPesananSewaActive = request()->routeIs('admin.pesanan-sewa.*');
        $isServisActive = request()->routeIs('admin.servis.*');
        $isPengaturanActive = request()->routeIs('admin.pengaturan.*');
        $adminUser = auth()->user();
        $displayName = $adminUser?->name ?? 'Hendra Wijaya';
        $displayEmail = $adminUser?->email ?? 'admin@karuniabike.id';
        $search = $search ?? request('q', '');

        $kpis = $kpis ?? [
            'pesanan_baru' => 18,
            'pesanan_hari_ini' => 4,
            'sewa_menunggu' => 4,
            'servis_berjalan' => 12,
            'servis_perlu_tindakan' => 3,
            'pendapatan' => 48650000,
            'pertumbuhan_pendapatan' => '+14% vs bulan lalu',
        ];

        $chartLabels = $chartLabels ?? ['1 Des', '5 Des', '10 Des', '15 Des', '20 Des', '25 Des', '30 Des'];
        $chartValues = $chartValues ?? [18000000, 24500000, 21000000, 34000000, 31500000, 42500000, 48650000];

        $layananStats = $layananStats ?? [
            ['label' => 'Beli Sepeda', 'count' => 24, 'max' => 40],
            ['label' => 'Beli Aksesori', 'count' => 38, 'max' => 40],
            ['label' => 'Sewa Sepeda', 'count' => 19, 'max' => 40],
            ['label' => 'Servis Sepeda', 'count' => 27, 'max' => 40],
        ];

        $pesananTerbaru = $pesananTerbaru ?? collect([
            (object) ['kode' => 'BL-0021', 'pelanggan' => 'Rizky Pratama', 'total' => 7250000, 'status' => 'Diproses', 'type' => 'proses'],
            (object) ['kode' => 'BL-0020', 'pelanggan' => 'Siti Rahmawati', 'total' => 5450000, 'status' => 'Selesai', 'type' => 'selesai'],
        ]);

        $servisTindakan = $servisTindakan ?? collect([
            (object) ['kode' => 'SV-0007', 'status' => 'Dikerjakan', 'status_color' => 'text-[#C84B11]', 'meta' => 'Polygon Xtrada 7 • Alin'],
            (object) ['kode' => 'SV-0008', 'status' => 'Antrean Masuk', 'status_color' => 'text-[#6B7280]', 'meta' => 'United Trifold • Bagus'],
        ]);

        $sewaMenungguKonfirmasi = $sewaMenungguKonfirmasi ?? collect([
            (object) ['kode' => 'SW-0012', 'meta' => 'Polygon Xtrada 7 • Alin', 'jadwal' => 'Mulai 5 Des 2026'],
        ]);

        $notifikasiAdmin = $notifikasiAdmin ?? [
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
                'url' => route('admin.servis.show-kode', ['kode' => 'SV-0007']),
            ],
        ];
    @endphp

    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-[var(--bg-sidebar)] border-r border-[var(--border-warm)] flex flex-col justify-between">
            <div>
                <div class="px-5 py-5 border-b border-[var(--border-warm)] flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[var(--accent-tint)] text-[var(--accent-terracotta)] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">pedal_bike</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[var(--text-primary)] leading-tight truncate">Karunia Bike</p>
                        <p class="text-xs font-semibold text-[var(--accent-terracotta)] leading-tight mt-0.5">Admin Panel</p>
                    </div>
                </div>

                <div class="px-3.5 py-5 space-y-6">
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold tracking-wider uppercase text-[var(--text-muted)]">OPERASIONAL</p>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isDashboardActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">grid_view</span>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isProdukActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">pedal_bike</span>
                                <span>Produk</span>
                            </a>

                            <a href="{{ route('admin.pesanan-beli.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isPesananBeliActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                                <span>Pesanan Beli</span>
                            </a>

                            <a href="{{ route('admin.pesanan-sewa.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isPesananSewaActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>Pesanan Sewa</span>
                            </a>

                            <a href="{{ route('admin.servis.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $isServisActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">build</span>
                                <span>Servis</span>
                            </a>

                            <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors nav-item-idle">
                                <span class="material-symbols-outlined text-[20px]">payments</span>
                                <span>Pembayaran</span>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold tracking-wider uppercase text-[var(--text-muted)]">SISTEM</p>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $isPengaturanActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">settings</span>
                                <span>Pengaturan</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="p-3.5 border-t border-[var(--border-warm)]">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#334155] hover:bg-red-50 hover:text-red-600 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-16 bg-white border-b border-[var(--border-warm)] px-8 flex items-center justify-between gap-4">
                <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full max-w-md relative">
                    <span class="material-symbols-outlined text-[var(--text-muted)] text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari kode pesanan, pelanggan, atau servis..."
                        class="w-full pl-10 pr-4 py-2 rounded-full bg-[var(--bg-canvas)] border border-[var(--border-warm)] text-xs sm:text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                    >
                </form>

                <div class="flex items-center gap-3 shrink-0">
                    <div id="adminNotifWrapper" class="relative">
                        <button
                            id="adminNotifBtn"
                            type="button"
                            aria-label="Notifikasi"
                            aria-expanded="false"
                            aria-controls="adminNotifDropdown"
                            class="relative w-9 h-9 rounded-full bg-[var(--bg-canvas)] border border-[var(--border-warm)] hover:border-[var(--accent-terracotta)] flex items-center justify-center text-[var(--text-primary)] transition-colors"
                        >
                            <span class="material-symbols-outlined text-[19px]">notifications</span>
                            <span class="w-2 h-2 rounded-full bg-red-500 absolute top-2 right-2.5"></span>
                        </button>

                        <div
                            id="adminNotifDropdown"
                            class="hidden absolute right-0 mt-2.5 w-72 sm:w-80 rounded-2xl bg-[var(--bg-canvas)] border border-[var(--border-warm)] shadow-lg p-3.5 z-50"
                        >
                            <div class="flex items-center justify-between gap-2 pb-2.5 mb-2 border-b border-[var(--border-warm)]">
                                <span class="text-xs font-extrabold text-[var(--text-primary)]">Notifikasi Admin</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[var(--accent-tint)] text-[var(--accent-terracotta)]">
                                    {{ count($notifikasiAdmin) }} Baru
                                </span>
                            </div>

                            <div class="space-y-1.5">
                                @foreach ($notifikasiAdmin as $notif)
                                    <a
                                        href="{{ $notif['url'] }}"
                                        class="block p-2.5 rounded-xl hover:bg-white transition-colors"
                                    >
                                        <p class="text-xs font-bold text-[var(--text-primary)] leading-snug">{{ $notif['title'] }}</p>
                                        <p class="text-[11px] text-[var(--text-muted)] leading-snug mt-0.5">{{ $notif['subtitle'] }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 pl-2 pr-3.5 py-1 rounded-full bg-[var(--bg-canvas)] border border-[var(--border-warm)]">
                        <div class="w-7 h-7 rounded-full bg-[var(--accent-tint)] text-[var(--accent-terracotta)] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[17px]">person</span>
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs font-bold text-[var(--text-primary)]">{{ $displayName }}</p>
                            <p class="text-[11px] text-[var(--text-muted)]">{{ $displayEmail }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-8 py-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-[var(--text-primary)]">Dashboard Operasional</h1>
                        <p class="text-sm text-[var(--text-muted)] mt-0.5">Ringkasan penjualan, penyewaan unit, dan antrean bengkel hari ini.</p>
                    </div>

                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-[var(--border-warm)] hover:border-[var(--accent-terracotta)] text-xs font-semibold text-[var(--text-primary)] transition-colors">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                        <span>Kembali</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="admin-card p-5 flex flex-col justify-between min-h-[132px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[var(--text-muted)]">Pesanan Baru</span>
                            <div class="w-8 h-8 rounded-lg bg-[var(--bg-warm-subtle)] text-[var(--accent-terracotta)] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                            </div>
                        </div>
                        <p class="text-3xl font-extrabold text-[var(--text-primary)] tabular-nums mt-2">{{ $kpis['pesanan_baru'] }}</p>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                +{{ $kpis['pesanan_hari_ini'] }} hari ini
                            </span>
                        </div>
                    </div>

                    <div class="admin-card p-5 flex flex-col justify-between min-h-[132px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[var(--text-muted)]">Sewa Menunggu</span>
                            <div class="w-8 h-8 rounded-lg bg-[var(--bg-amber-soft)] text-amber-600 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                            </div>
                        </div>
                        <p class="text-3xl font-extrabold text-[var(--text-primary)] tabular-nums mt-2">{{ $kpis['sewa_menunggu'] }}</p>
                        <p class="text-xs font-semibold text-[var(--accent-terracotta)] mt-2">Perlu konfirmasi WA</p>
                    </div>

                    <div class="admin-card p-5 flex flex-col justify-between min-h-[132px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[var(--text-muted)]">Servis Berjalan</span>
                            <div class="w-8 h-8 rounded-lg bg-[var(--bg-warm-subtle)] text-[var(--accent-terracotta)] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">build</span>
                            </div>
                        </div>
                        <p class="text-3xl font-extrabold text-[var(--text-primary)] tabular-nums mt-2">{{ $kpis['servis_berjalan'] }}</p>
                        <p class="text-xs font-semibold text-[var(--accent-terracotta)] mt-2">{{ $kpis['servis_perlu_tindakan'] }} perlu tindakan</p>
                    </div>

                    <div class="admin-card p-5 flex flex-col justify-between min-h-[132px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[var(--text-muted)]">Pendapatan</span>
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">payments</span>
                            </div>
                        </div>
                        <p class="text-2xl font-extrabold text-[var(--text-primary)] tabular-nums mt-2">Rp {{ number_format($kpis['pendapatan'], 0, ',', '.') }}</p>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                {{ $kpis['pertumbuhan_pendapatan'] }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <section class="lg:col-span-7 admin-card p-6 flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h2 class="text-sm font-bold text-[var(--text-primary)]">Tren Pendapatan (Desember 2026)</h2>
                            <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-[var(--bg-warm-subtle)] text-[var(--accent-terracotta)]">Bulan Ini</span>
                        </div>

                        <div class="relative h-48 w-full">
                            <canvas id="revenueLineChart"></canvas>
                        </div>
                    </section>

                    <section class="lg:col-span-5 admin-card p-6 flex flex-col justify-between">
                        <h2 class="text-sm font-bold text-[var(--text-primary)] mb-4">Pesanan per Layanan</h2>

                        <div class="space-y-4">
                            @foreach ($layananStats as $item)
                                @php
                                    $widthPct = min(100, max(10, (int) round(($item['count'] / max(1, $item['max'])) * 100)));
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                                        <span class="text-[var(--text-primary)]">{{ $item['label'] }}</span>
                                        <span class="text-[var(--accent-terracotta)] tabular-nums">{{ $item['count'] }}</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-[var(--bg-warm-subtle)] overflow-hidden">
                                        <div class="h-full rounded-full bg-[var(--accent-terracotta)]" style="width: {{ $widthPct }}%;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    <section class="lg:col-span-6 admin-card p-6">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <h2 class="text-sm font-bold text-[var(--text-primary)]">Pesanan Terbaru</h2>
                            <a href="{{ route('admin.pesanan-beli.index') }}" class="text-xs font-semibold text-[var(--accent-terracotta)] hover:underline">Lihat Semua</a>
                        </div>

                        <div class="divide-y divide-[var(--border-warm)]">
                            @forelse ($pesananTerbaru as $order)
                                <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                                    <span class="text-xs font-bold text-[var(--text-primary)] tabular-nums shrink-0">{{ $order->kode }}</span>
                                    <span class="text-xs text-[var(--text-muted)] truncate flex-1">{{ $order->pelanggan }}</span>
                                    <span class="text-xs font-bold text-[var(--text-primary)] tabular-nums shrink-0">Rp {{ number_format($order->total, 0, ',', '.') }}</span>

                                    @if ($order->type === 'selesai')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>{{ $order->status }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-600 shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                            <span>{{ $order->status }}</span>
                                        </span>
                                    @endif
                                </div>
                            @empty
                                <p class="py-4 text-center text-xs text-[var(--text-muted)]">Data pesanan tidak ditemukan.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="lg:col-span-3 admin-card p-6">
                        <h2 class="text-sm font-bold text-[var(--text-primary)] mb-4">Servis Perlu Tindakan</h2>

                        <div class="space-y-3">
                            @forelse ($servisTindakan as $srv)
                                <div class="p-3 rounded-xl bg-[var(--bg-warm-subtle)] border border-[var(--border-warm)]">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-[var(--text-primary)] tabular-nums">{{ $srv->kode }}</span>
                                        <span class="text-[11px] font-semibold {{ $srv->status_color }}">{{ $srv->status }}</span>
                                    </div>
                                    <p class="text-[11px] text-[var(--text-muted)] mt-1 truncate">{{ $srv->meta }}</p>
                                </div>
                            @empty
                                <p class="py-4 text-center text-xs text-[var(--text-muted)]">Data servis tidak ditemukan.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="lg:col-span-3 admin-card p-6">
                        <h2 class="text-sm font-bold text-[var(--text-primary)] mb-4">Sewa Menunggu Konfirmasi</h2>

                        <div class="space-y-3">
                            @forelse ($sewaMenungguKonfirmasi as $rent)
                                <div class="p-3 rounded-xl bg-[var(--bg-amber-soft)] border border-amber-200">
                                    <p class="text-xs font-bold text-[var(--text-primary)] tabular-nums">{{ $rent->kode }}</p>
                                    <p class="text-[11px] text-[var(--text-primary)]/80 mt-0.5 truncate">{{ $rent->meta }}</p>
                                    <p class="text-[11px] font-semibold text-[var(--accent-terracotta)] mt-1">{{ $rent->jadwal }}</p>
                                </div>
                            @empty
                                <p class="py-4 text-center text-xs text-[var(--text-muted)]">Data sewa tidak ditemukan.</p>
                            @endforelse
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notifBtn = document.getElementById('adminNotifBtn');
            const notifDropdown = document.getElementById('adminNotifDropdown');
            const notifWrapper = document.getElementById('adminNotifWrapper');

            if (notifBtn && notifDropdown && notifWrapper) {
                notifBtn.addEventListener('click', function (event) {
                    event.stopPropagation();
                    const isHidden = notifDropdown.classList.contains('hidden');
                    notifDropdown.classList.toggle('hidden', !isHidden);
                    notifBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                });

                document.addEventListener('click', function (event) {
                    if (!notifWrapper.contains(event.target)) {
                        notifDropdown.classList.add('hidden');
                        notifBtn.setAttribute('aria-expanded', 'false');
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        notifDropdown.classList.add('hidden');
                        notifBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            const ctx = document.getElementById('revenueLineChart');
            if (!ctx) return;

            const labels = @json($chartLabels);
            const values = @json($chartValues);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        borderColor: '#C84B11',
                        backgroundColor: '#C84B11',
                        borderWidth: 2,
                        tension: 0.12,
                        pointRadius: function (context) {
                            return context.dataIndex === values.length - 1 ? 3.5 : 0;
                        },
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#C84B11'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Rp ' + Number(context.parsed.y || 0).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: {
                                color: '#EADBC8',
                                borderDash: [3, 3]
                            },
                            ticks: { display: false }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>