<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan {{ $pesanan['kode'] }} - Karunia Bike Purwokerto</title>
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
            <main class="flex-1 px-8 py-6 space-y-6">
                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-800" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <a href="{{ route('admin.pesanan-beli.index') }}" aria-label="Kembali ke daftar pesanan beli" class="w-9 h-9 rounded-full bg-[var(--bg-warm-subtle)] border border-[var(--border-warm)] hover:border-[var(--accent-terracotta)] text-[var(--accent-terracotta)] flex items-center justify-center transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        </a>
                        <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Detail Pesanan {{ $pesanan['kode'] }}</h1>
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[var(--accent-terracotta)] hover:bg-[var(--accent-terracotta-hover)] text-white text-xs font-semibold shadow-xs transition-colors">
                        <span class="material-symbols-outlined text-[16px]">chat</span>
                        <span>Hubungi via WhatsApp</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    <div class="lg:col-span-8 space-y-5">
                        <section class="admin-card p-6">
                            <h2 class="text-sm font-bold text-[var(--text-primary)] mb-4">Info Pelanggan &amp; Pengiriman</h2>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-[11px] text-[var(--text-muted)]">Nama</p>
                                    <p class="text-xs font-bold text-[var(--text-primary)] mt-0.5">{{ $pesanan['nama_pelanggan'] }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-[var(--text-muted)]">No. Whatsapp</p>
                                    <p class="text-xs font-bold text-[var(--text-primary)] tabular-nums mt-0.5">{{ $pesanan['no_whatsapp'] }}</p>
                                </div>
                            </div>

                            <div class="mt-4">
                                <p class="text-[11px] text-[var(--text-muted)]">Alamat Pengiriman</p>
                                <p class="text-xs font-bold text-[var(--text-primary)] mt-0.5">{{ $pesanan['alamat_pengiriman'] }}</p>
                            </div>
                        </section>

                        <section class="admin-card p-6">
                            <h2 class="text-sm font-bold text-[var(--text-primary)] mb-4">Item Pesanan</h2>

                            <div class="space-y-3 text-xs">
                                @foreach ($pesanan['items'] as $item)
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-[var(--text-primary)]">{{ $item['nama'] }}</span>
                                        <span class="font-bold text-[var(--text-primary)] tabular-nums">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                                    </div>
                                @endforeach

                                <div class="flex items-center justify-between gap-4 text-[var(--text-muted)] pt-0.5">
                                    <span>{{ $pesanan['label_ongkir'] }}</span>
                                    <span class="tabular-nums">Rp {{ number_format($pesanan['ongkir'], 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="border-t border-[var(--border-warm)] mt-4 pt-4 flex items-center justify-between gap-4">
                                <span class="text-xs font-bold text-[var(--text-primary)]">Total (Konfirmasi via WhatsApp)</span>
                                <span class="text-lg font-extrabold text-[var(--accent-terracotta)] tabular-nums">Rp {{ number_format($pesanan['total'], 0, ',', '.') }}</span>
                            </div>
                        </section>
                    </div>

                    <div class="lg:col-span-4">
                        <section class="admin-card p-6">
                            <h2 class="text-sm font-bold text-[var(--text-primary)] mb-4">Update Status Pesanan</h2>

                            <form action="{{ route('admin.pesanan-beli.update-status', ['kode' => $pesanan['kode']]) }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label for="status_pesanan" class="block text-[11px] font-semibold text-[var(--text-primary)] mb-1.5">Status Pesanan</label>
                                    <select
                                        id="status_pesanan"
                                        name="status_pesanan"
                                        class="w-full rounded-lg border-[var(--border-warm)] bg-white text-xs font-medium text-[var(--text-primary)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                                    >
                                        @foreach ($opsiStatus as $statusOpt)
                                            <option value="{{ $statusOpt }}" {{ $pesanan['status_pesanan'] === $statusOpt ? 'selected' : '' }}>
                                                {{ $statusOpt }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="nomor_resi" class="block text-[11px] font-semibold text-[var(--text-primary)] mb-1.5">Nomor Resi / Kurir Toko</label>
                                    <input
                                        type="text"
                                        id="nomor_resi"
                                        name="nomor_resi"
                                        value="{{ $pesanan['nomor_resi'] }}"
                                        placeholder="Contoh: KURIR-PWT-012"
                                        class="w-full rounded-lg border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                                    >
                                </div>

                                <button
                                    type="submit"
                                    class="w-full py-2.5 px-4 rounded-lg bg-[var(--accent-terracotta)] hover:bg-[var(--accent-terracotta-hover)] text-white text-xs font-bold shadow-xs transition-colors"
                                >
                                    Simpan Perubahan Status
                                </button>
                            </form>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>