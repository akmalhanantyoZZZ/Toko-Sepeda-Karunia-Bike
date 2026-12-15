<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Operasional — Admin Karunia Bike</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'primary-orange': '#C2410C',
            'dark-orange': '#9A3412',
            'light-orange-tint': '#FFEDD5',
            'soft-orange-bg': '#FFF1E6',
            'amber-highlight': '#FEF3C7',
            'border-orange-subtle': '#FED7AA',
            'charcoal': '#1F2937',
            'surface-warm': '#FFF8F0',
            'surface-card': '#FFFFFF',
            'text-secondary': '#6B7280',
            'outline-subtle': '#E5E2DE',
            'status-menunggu': '#F59E0B',
            'status-dikonfirmasi': '#3B82F6',
            'status-berlangsung': '#8B5CF6',
            'status-selesai': '#16A34A',
            'status-dibatalkan': '#DC2626',
            'primary-30': '#783200',
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            mono: ['"Red Hat Mono"', 'monospace'],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; vertical-align: middle; }
  </style>
</head>
<body class="bg-surface-warm text-charcoal font-sans min-h-screen flex">
  @php
    $pesananBaru = $pesananBaru ?? \App\Models\Order::where('status_pesanan', 'menunggu_konfirmasi')->count();
    $sewaMenunggu = $sewaMenunggu ?? \App\Models\Rental::where('status_sewa', 'menunggu_bayar')->count();
    $servisBerjalan = $servisBerjalan ?? \App\Models\Service::whereIn('status_servis', ['menunggu', 'dikerjakan'])->count();
    $servisMenungguCount = \App\Models\Service::where('status_servis', 'menunggu')->count();
    $recentOrders = \App\Models\Order::with('user')->latest()->take(3)->get();
    $activeServices = \App\Models\Service::whereIn('status_servis', ['menunggu', 'dikerjakan'])->latest()->take(3)->get();
    $pendingRentals = \App\Models\Rental::with(['product', 'user'])->where('status_sewa', 'menunggu_bayar')->latest()->take(3)->get();
  @endphp

  <aside class="w-64 bg-surface-card border-r border-border-orange-subtle flex flex-col shrink-0 min-h-screen sticky top-0">
    <div class="p-6 flex items-center gap-3 border-b border-border-orange-subtle">
      <div class="w-10 h-10 rounded-full bg-light-orange-tint text-primary-orange flex items-center justify-center">
        <span class="material-symbols-outlined text-2xl">pedal_bike</span>
      </div>
      <div>
        <div class="font-bold text-base text-charcoal leading-tight">Karunia Bike</div>
        <div class="text-xs text-text-secondary">Admin Panel</div>
      </div>
    </div>

    <nav class="p-4 space-y-6 flex-1">
      <div>
        <div class="px-3 mb-2 text-[11px] font-bold tracking-wider text-text-secondary uppercase">Operasional</div>
        <div class="space-y-1">
          <a href="{{ url('/admin') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-primary-orange text-surface-card shadow-sm">
            <span class="material-symbols-outlined text-lg">dashboard</span>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">pedal_bike</span>
            <span>Produk</span>
          </a>
          <a href="{{ url('/admin/pesanan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">shopping_bag</span>
            <span>Pesanan Beli</span>
          </a>
          <a href="{{ url('/admin/sewa') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">event_available</span>
            <span>Pesanan Sewa</span>
          </a>
          <a href="{{ route('admin.servis.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">build</span>
            <span>Servis</span>
          </a>
          <a href="{{ url('/admin/pembayaran') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">payments</span>
            <span>Pembayaran</span>
          </a>
        </div>
      </div>

      <div>
        <div class="px-3 mb-2 text-[11px] font-bold tracking-wider text-text-secondary uppercase">Sistem</div>
        <a href="{{ url('/admin/pengaturan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
          <span class="material-symbols-outlined text-lg">settings</span>
          <span>Pengaturan</span>
        </a>
      </div>
    </nav>
  </aside>

  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-20 bg-surface-card border-b border-border-orange-subtle px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <form action="{{ route('admin.servis.index') }}" method="GET" class="w-full max-w-md relative">
        <span class="material-symbols-outlined text-text-secondary text-lg absolute left-4 top-1/2 -translate-y-1/2">search</span>
        <input
          type="text"
          name="q"
          placeholder="Cari kode pesanan, pelanggan, atau servis..."
          class="w-full pl-11 pr-4 py-2 rounded-full border border-outline-subtle bg-surface-warm/50 text-sm focus:border-primary-orange focus:ring-primary-orange"
        >
      </form>

      <div class="flex items-center gap-3">
        <a href="{{ route('admin.servis.index') }}" class="relative w-10 h-10 rounded-full border border-border-orange-subtle flex items-center justify-center text-charcoal hover:bg-soft-orange-bg">
          <span class="material-symbols-outlined text-xl">notifications</span>
          @if ($servisMenungguCount > 0)
            <span class="absolute top-2 right-2.5 w-2 h-2 rounded-full bg-status-dibatalkan"></span>
          @endif
        </a>

        <div class="flex items-center gap-2.5 pl-2 pr-3.5 py-1.5 rounded-full border border-border-orange-subtle bg-surface-warm">
          <div class="w-8 h-8 rounded-full bg-light-orange-tint text-primary-orange flex items-center justify-center font-bold text-xs">
            {{ mb_substr(auth()->user()->name ?? 'O', 0, 1) }}
          </div>
          <div class="text-left leading-tight">
            <div class="text-xs font-bold text-charcoal">{{ auth()->user()->name ?? 'Owner Toko' }}</div>
            <div class="text-[11px] text-text-secondary">{{ auth()->user()->email ?? 'admin@toko.com' }}</div>
          </div>
        </div>
      </div>
    </header>

    <main class="p-8 space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-charcoal">Dashboard Operasional</h1>
          <p class="text-sm text-text-secondary mt-0.5">Ringkasan penjualan, penyewaan unit, dan antrean bengkel hari ini.</p>
        </div>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg text-sm font-semibold text-charcoal transition-colors">
          <span class="material-symbols-outlined text-base">arrow_back</span>
          <span>Kembali</span>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-text-secondary">Pesanan Baru</span>
            <span class="w-8 h-8 rounded-lg bg-light-orange-tint text-primary-orange flex items-center justify-center">
              <span class="material-symbols-outlined text-lg">shopping_bag</span>
            </span>
          </div>
          <div class="text-3xl font-extrabold text-charcoal tabular-nums">{{ $pesananBaru }}</div>
          <div class="text-xs font-semibold text-status-selesai mt-2">+{{ $pesananBaru }} hari ini</div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-text-secondary">Sewa Menunggu</span>
            <span class="w-8 h-8 rounded-lg bg-amber-highlight text-status-menunggu flex items-center justify-center">
              <span class="material-symbols-outlined text-lg">event_note</span>
            </span>
          </div>
          <div class="text-3xl font-extrabold text-charcoal tabular-nums">{{ $sewaMenunggu }}</div>
          <div class="text-xs text-text-secondary mt-2">Perlu konfirmasi WA</div>
        </div>

        <a href="{{ route('admin.servis.index') }}" class="bg-surface-card rounded-2xl border border-border-orange-subtle hover:border-primary-orange p-6 shadow-sm transition-colors block">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-text-secondary">Servis Berjalan</span>
            <span class="w-8 h-8 rounded-lg bg-light-orange-tint text-primary-orange flex items-center justify-center">
              <span class="material-symbols-outlined text-lg">build</span>
            </span>
          </div>
          <div class="text-3xl font-extrabold text-charcoal tabular-nums">{{ $servisBerjalan }}</div>
          <div class="text-xs text-text-secondary mt-2">{{ $servisMenungguCount }} perlu tindakan</div>
        </a>

        <div class="bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-text-secondary">Pendapatan</span>
            <span class="w-8 h-8 rounded-lg bg-status-selesai/15 text-status-selesai flex items-center justify-center">
              <span class="material-symbols-outlined text-lg">payments</span>
            </span>
          </div>
          <div class="text-3xl font-extrabold text-charcoal tabular-nums">Rp 48.650.000</div>
          <div class="text-xs font-semibold text-status-selesai mt-2">+14% vs bulan lalu</div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-charcoal">Tren Pendapatan (Desember 2026)</h2>
            <span class="px-3 py-1 rounded-full bg-light-orange-tint text-primary-orange text-xs font-semibold">Bulan Ini</span>
          </div>
          <svg viewBox="0 0 600 180" class="w-full h-44">
            <line x1="20" y1="30" x2="580" y2="30" stroke="#F3EDE7" stroke-width="1" />
            <line x1="20" y1="70" x2="580" y2="70" stroke="#F3EDE7" stroke-width="1" />
            <line x1="20" y1="110" x2="580" y2="110" stroke="#F3EDE7" stroke-width="1" />
            <line x1="20" y1="150" x2="580" y2="150" stroke="#F3EDE7" stroke-width="1" />
            <polyline fill="none" stroke="#C2410C" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" points="30,130 120,115 210,122 300,82 400,88 500,48 575,32" />
            <circle cx="575" cy="32" r="5" fill="#C2410C" />
          </svg>
        </div>

        <div class="lg:col-span-5 bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm space-y-4">
          <h2 class="font-bold text-base text-charcoal">Pesanan per Layanan</h2>
          <div class="space-y-3.5 text-xs">
            <div>
              <div class="flex justify-between font-semibold mb-1.5"><span>Beli Sepeda</span><span class="text-primary-orange">24</span></div>
              <div class="w-full h-2.5 rounded-full bg-soft-orange-bg overflow-hidden"><div class="h-full bg-primary-orange rounded-full" style="width: 65%;"></div></div>
            </div>
            <div>
              <div class="flex justify-between font-semibold mb-1.5"><span>Beli Aksesoris</span><span class="text-primary-orange">38</span></div>
              <div class="w-full h-2.5 rounded-full bg-soft-orange-bg overflow-hidden"><div class="h-full bg-primary-orange rounded-full" style="width: 90%;"></div></div>
            </div>
            <div>
              <div class="flex justify-between font-semibold mb-1.5"><span>Sewa Sepeda</span><span class="text-primary-orange">19</span></div>
              <div class="w-full h-2.5 rounded-full bg-soft-orange-bg overflow-hidden"><div class="h-full bg-primary-orange rounded-full" style="width: 50%;"></div></div>
            </div>
            <div>
              <div class="flex justify-between font-semibold mb-1.5"><span>Servis Sepeda</span><span class="text-primary-orange">27</span></div>
              <div class="w-full h-2.5 rounded-full bg-soft-orange-bg overflow-hidden"><div class="h-full bg-primary-orange rounded-full" style="width: 72%;"></div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-charcoal">Pesanan Terbaru</h2>
            <a href="{{ url('/admin/pesanan') }}" class="text-xs font-semibold text-primary-orange hover:underline">Lihat Semua</a>
          </div>
          <div class="divide-y divide-border-orange-subtle text-xs">
            @forelse ($recentOrders as $ord)
              <div class="py-3 flex items-center justify-between gap-2">
                <div>
                  <span class="font-mono font-bold text-charcoal">{{ $ord->kode_order }}</span>
                  <span class="text-text-secondary ml-2">{{ $ord->user?->name ?? 'Pelanggan' }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="font-bold text-charcoal">Rp {{ number_format($ord->total_harga, 0, ',', '.') }}</span>
                  <span class="px-2.5 py-0.5 rounded-full bg-status-dikonfirmasi/15 text-status-dikonfirmasi font-semibold">{{ ucfirst($ord->status_pesanan) }}</span>
                </div>
              </div>
            @empty
              <p class="py-6 text-center text-text-secondary">Belum ada pesanan pembelian baru.</p>
            @endforelse
          </div>
        </div>

        <div class="lg:col-span-4 bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-charcoal">Servis Perlu Tindakan</h2>
            <a href="{{ route('admin.servis.index') }}" class="text-xs font-semibold text-primary-orange hover:underline">Kelola</a>
          </div>
          <div class="space-y-3 text-xs">
            @forelse ($activeServices as $srv)
              <a href="{{ route('admin.servis.index', ['q' => $srv->kode_servis]) }}" class="block p-3.5 rounded-xl bg-surface-warm border border-border-orange-subtle hover:border-primary-orange transition-colors">
                <div class="flex items-center justify-between font-bold text-charcoal">
                  <span class="font-mono">{{ $srv->kode_servis }}</span>
                  <span class="text-primary-orange">{{ $srv->status_servis === 'dikerjakan' ? 'Dikerjakan' : 'Antrean Masuk' }}</span>
                </div>
                <div class="text-text-secondary mt-1">{{ $srv->jenis_sepeda }} &bull; {{ $srv->nama_pelanggan }}</div>
              </a>
            @empty
              <p class="py-6 text-center text-text-secondary">Tidak ada antrean servis aktif.</p>
            @endforelse
          </div>
        </div>

        <div class="lg:col-span-3 bg-surface-card rounded-2xl border border-border-orange-subtle p-6 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-charcoal">Sewa Menunggu Konfirmasi</h2>
          </div>
          <div class="space-y-3 text-xs">
            @forelse ($pendingRentals as $rent)
              <div class="p-3.5 rounded-xl bg-amber-highlight/60 border border-status-menunggu/40">
                <div class="font-mono font-bold text-charcoal">{{ $rent->kode_sewa }}</div>
                <div class="text-primary-30 mt-1">{{ $rent->product?->nama_produk ?? 'Sepeda' }} &bull; {{ $rent->user?->name ?? 'Penyewa' }}</div>
                <div class="text-text-secondary mt-0.5">Mulai {{ \Carbon\Carbon::parse($rent->tanggal_mulai)->translatedFormat('d M Y') }}</div>
              </div>
            @empty
              <p class="py-6 text-center text-text-secondary">Tidak ada sewa menunggu.</p>
            @endforelse
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>