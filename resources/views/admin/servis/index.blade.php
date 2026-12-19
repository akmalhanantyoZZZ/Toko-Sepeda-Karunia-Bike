<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Servis Bengkel — Karunia Bike Admin</title>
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
    </style>
</head>
<body class="antialiased">
    @php
        $isPengaturanActive = request()->routeIs('admin.pengaturan.*');
        $search = $search ?? request('q', '');
        $statusFilter = $statusFilter ?? request('status', '');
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
                        <nav class="space-y-1 text-sm">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[var(--bg-warm-subtle)]">
                                <span class="material-symbols-outlined text-[20px]">grid_view</span>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[var(--bg-warm-subtle)]">
                                <span class="material-symbols-outlined text-[20px]">pedal_bike</span>
                                <span>Produk</span>
                            </a>

                            <a href="{{ route('admin.pesanan-beli.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[var(--bg-warm-subtle)]">
                                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                                <span>Pesanan Beli</span>
                            </a>

                            <a href="{{ route('admin.pesanan-sewa.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[var(--bg-warm-subtle)]">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>Pesanan Sewa</span>
                            </a>

                            <a href="{{ route('admin.servis.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold bg-[var(--accent-terracotta)] text-white shadow-xs">
                                <span class="material-symbols-outlined text-[20px]">build</span>
                                <span>Servis</span>
                            </a>

                            <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-medium text-[#334155] hover:bg-[var(--bg-warm-subtle)]">
                                <span class="material-symbols-outlined text-[20px]">payments</span>
                                <span>Pembayaran</span>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold tracking-wider uppercase text-[var(--text-muted)]">SISTEM</p>
                        <nav class="space-y-1 text-sm">
                            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-medium transition-colors {{ $isPengaturanActive ? 'bg-[var(--accent-terracotta)] text-white font-semibold shadow-xs' : 'text-[#334155] hover:bg-[var(--bg-warm-subtle)]' }}">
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
                <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">Antrean Servis Bengkel</h1>

                <form id="filterServisForm" method="GET" action="{{ route('admin.servis.index') }}" class="flex items-center gap-3">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari kode SV-xxxx..."
                        class="w-48 sm:w-56 rounded-full bg-[#FFFDF9] border-[#EADBC8] px-4 py-1.5 text-xs text-[var(--text-primary)] placeholder:text-[#94A3B8] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                    >
                    <select
                        name="status"
                        onchange="this.form.submit()"
                        class="rounded-full bg-[#FFFDF9] border-[#EADBC8] px-3.5 py-1.5 text-xs font-medium text-[var(--text-primary)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                    >
                        <option value="" {{ $statusFilter === '' ? 'selected' : '' }}>Semua Status</option>
                        <option value="dikerjakan" {{ $statusFilter === 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                        <option value="antrean" {{ $statusFilter === 'antrean' ? 'selected' : '' }}>Antrean Masuk</option>
                        <option value="cek" {{ $statusFilter === 'cek' ? 'selected' : '' }}>Cek Mekanik</option>
                        <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </form>
            </header>

            <main class="flex-1 px-8 py-6 space-y-5">
                @if (session('success'))
                    <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-[#EADBC8] hover:border-[var(--accent-terracotta)] text-xs font-semibold text-[var(--text-primary)] transition-colors">
                        <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                        <span>Kembali</span>
                    </a>
                </div>

                <div class="bg-white rounded-2xl border border-[#EADBC8] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#FFF4E6] border-b border-[#EADBC8] text-[10px] font-bold tracking-wider uppercase text-[#8A5A36]">
                                    <th class="py-3.5 px-5">KODE</th>
                                    <th class="py-3.5 px-4">PELANGGAN</th>
                                    <th class="py-3.5 px-4">JENIS SEPEDA</th>
                                    <th class="py-3.5 px-4">KELUHAN RINGKAS</th>
                                    <th class="py-3.5 px-4">TANGGAL ANTAR</th>
                                    <th class="py-3.5 px-4">STATUS</th>
                                    <th class="py-3.5 px-4">ESTIMASI</th>
                                    <th class="py-3.5 px-5 text-right">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3E6D8] text-xs">
                                @forelse ($items as $item)
                                    @php $isDikerjakan = $item->status_key === 'dikerjakan'; @endphp
                                    <tr class="hover:bg-[#FFFDF9] transition-colors">
                                        <td class="py-4 px-5 font-extrabold text-[var(--text-primary)] tabular-nums whitespace-nowrap">
                                            {{ $item->kode }}
                                        </td>
                                        <td class="py-4 px-4 text-[var(--text-primary)] font-medium">
                                            {{ $item->pelanggan }}
                                        </td>
                                        <td class="py-4 px-4 text-[#475569]">
                                            {{ $item->sepeda }}
                                        </td>
                                        <td class="py-4 px-4 text-[#475569] max-w-[200px]">
                                            {{ $item->keluhan }}
                                        </td>
                                        <td class="py-4 px-4 text-[#475569] whitespace-nowrap">
                                            {{ $item->tanggal_antar }}
                                        </td>
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            @if ($isDikerjakan)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FEF3C7] text-[#B45309]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                                                    <span>{{ $item->status_label }}</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FEF3C7] text-[#B45309]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    <span>{{ $item->status_label }}</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-[#475569] whitespace-nowrap">
                                            {{ $item->estimasi }}
                                        </td>
                                        <td class="py-4 px-5 text-right whitespace-nowrap">
                                            <a href="{{ $item->detail_url }}" class="font-bold text-[var(--accent-terracotta)] hover:underline">
                                                Kelola
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 px-4 text-center text-xs text-[var(--text-muted)]">
                                            Belum ada data antrean servis yang sesuai.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>