<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Karunia Bike Purwokerto')</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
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
        'primary-10': '#341100',
        'primary-30': '#783200',
        'primary-50': '#C45600',
        'primary-90': '#FFDBCA',
        'primary-95': '#FFEDE6',
        'light-primary': '#9D4300',
        'light-on-primary': '#FFFFFF',
        'light-surface': '#FFF8F0',
        'light-on-surface': '#1F2937',
        'light-surface-container': '#FFFFFF',
        'light-on-surface-variant': '#6B7280',
        'light-outline': '#E5E2DE',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'page-margin': '40px',
      },
      fontFamily: {
        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
        'body': ['"Plus Jakarta Sans"', 'sans-serif'],
        'label': ['"Plus Jakarta Sans"', 'sans-serif'],
        'mono': ['"Red Hat Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.5px', fontWeight: '800' }],
        'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '800' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.15px', fontWeight: '700' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
        'title-md': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '250ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Red+Hat+Mono:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-surface-warm text-charcoal font-body min-h-screen flex flex-col">
  <!-- Global Navbar -->
  <header class="bg-surface-card border-b border-border-orange-subtle sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-10 lg:px-6 xl:px-10 lg:h-20 flex flex-wrap lg:flex-nowrap items-center justify-between gap-x-6 gap-y-3 pt-3 lg:pt-0 @hasSection('kembali-url') pb-3 lg:pb-0 @endif">
      @hasSection('kembali-url')
      <a href="@yield('kembali-url')" class="inline-flex items-center gap-2 font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
        <span>@yield('kembali-teks', 'Kembali')</span>
      </a>
      <a href="{{ url('/') }}" class="hidden md:flex items-center gap-3">
        <span class="w-9 h-9 rounded-full bg-light-orange-tint flex items-center justify-center">
          <span class="material-symbols-outlined text-primary-orange text-xl" aria-hidden="true">pedal_bike</span>
        </span>
        <span class="font-title text-title-md text-charcoal">Karunia Bike Purwokerto</span>
      </a>
      @else
      <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
        <div class="w-10 h-10 rounded-full bg-light-orange-tint flex items-center justify-center">
          <span class="material-symbols-outlined text-primary-orange text-2xl">pedal_bike</span>
        </div>
        <div>
          <span class="font-title text-title-md text-charcoal block leading-tight">Karunia Bike</span>
          <span class="font-label text-label-sm text-text-secondary block">Purwokerto</span>
        </div>
      </a>

      @php
        $diDetailProduk = request()->routeIs('produk.detail');
        $menuSepedaAktif = request()->is('beli-sepeda*') || ($diDetailProduk && ! ($isAksesori ?? false));
        $menuAksesoriAktif = request()->is('aksesori*', 'beli-aksesori*', 'detail-aksesori*') || ($diDetailProduk && ($isAksesori ?? false));
      @endphp
      <nav class="order-last lg:order-none w-full lg:w-auto flex items-center gap-5 xl:gap-7 overflow-x-auto lg:overflow-visible whitespace-nowrap pb-3 lg:pb-0" aria-label="Menu utama">
        <a href="{{ url('/') }}" class="font-label text-label-md {{ request()->is('/') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Beranda</a>
        <a href="{{ url('/beli-sepeda') }}" class="font-label text-label-md {{ $menuSepedaAktif ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Beli Sepeda</a>
        <a href="{{ url('/servis') }}" class="font-label text-label-md {{ request()->is('servis*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Servis</a>
        <a href="{{ url('/aksesori') }}" class="font-label text-label-md {{ $menuAksesoriAktif ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Aksesori</a>
        <a href="{{ url('/sewa-sepeda') }}" class="font-label text-label-md {{ request()->is('sewa-sepeda*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Sewa Sepeda</a>
        <a href="{{ url('/cek-status') }}" class="font-label text-label-md {{ request()->is('cek-status*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Cek Status</a>
      </nav>
      @endif

      <!-- BAGIAN YANG DIUBAH: Keranjang & Status Login Dinamis -->
      <div class="flex items-center gap-3 shrink-0">
        @php
          $cartCount = collect(session('cart', []))->sum('qty');
        @endphp
        <a href="{{ url('/keranjang') }}" title="Lihat Keranjang" aria-label="Keranjang Belanja" class="relative w-10 h-10 rounded-full border hover:border-primary-orange flex items-center justify-center hover:text-primary-orange transition-colors {{ request()->is('keranjang*') ? 'border-primary-orange bg-light-orange-tint text-primary-orange' : 'border-border-orange-subtle bg-surface-card text-charcoal' }}">
          <span class="material-symbols-outlined text-xl">shopping_cart</span>
          <span id="cart-badge" class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-primary-orange text-surface-card font-label text-label-sm flex items-center justify-center">{{ $cartCount }}</span>
        </a>

        @auth
          @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.produk.index') }}" class="px-4 py-2 rounded-full bg-soft-orange-bg border border-border-orange-subtle text-primary-orange font-label text-label-sm hover:bg-light-orange-tint transition-colors">
              Panel Admin
            </a>
          @endif

          <details id="menu-akun" class="relative">
            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-full border px-3 py-1.5 font-label text-label-md text-charcoal transition-colors hover:border-primary-orange [&::-webkit-details-marker]:hidden {{ request()->routeIs('akun.*') ? 'border-primary-orange bg-light-orange-tint' : 'border-border-orange-subtle bg-surface-warm' }}">
              <img src="{{ asset('images/admin-produk/profile-photo.png') }}" alt="" class="h-7 w-7 rounded-full object-cover">
              <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
              <span class="material-symbols-outlined text-base" aria-hidden="true">keyboard_arrow_down</span>
            </summary>
            <div class="absolute right-0 z-50 mt-3 w-64 divide-y divide-outline-subtle rounded-lg border border-outline-subtle bg-surface-card py-2 shadow-lg">
              <div class="px-4 py-3">
                <p class="break-words font-label text-label-md text-charcoal">{{ auth()->user()->name }}</p>
                <p class="break-words font-body text-body-md text-text-secondary">{{ auth()->user()->email }}</p>
              </div>
              <a href="{{ route('akun.index') }}" class="block px-4 py-2.5 font-body text-body-md text-charcoal transition-colors hover:bg-surface-warm">Riwayat Saya</a>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="block w-full px-4 py-2.5 text-left font-label text-label-md text-status-dibatalkan transition-colors hover:bg-surface-warm">Keluar</button>
              </form>
            </div>
          </details>
        @else
          <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors shadow-sm">
            <span class="material-symbols-outlined text-base">login</span>
            <span>Masuk</span>
          </a>
        @endauth
      </div>
    </div>
  </header>

  <main class="flex-1">
    @yield('content')
  </main>

  <footer class="bg-surface-card border-t border-border-orange-subtle py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-body-md">
      <p class="text-text-secondary">{{ $toko->alamat_lengkap }}<br>{{ $toko->jam_buka }}</p>
      <p class="font-label text-label-md text-primary-orange">WA Owner: {{ $toko->no_wa_admin }}</p>
    </div>
  </footer>

  <script>
    // Menu akun ditutup saat klik di luar menu atau menekan Esc.
    const menuAkun = document.getElementById('menu-akun');
    document.addEventListener('click', event => {
      if (menuAkun && !menuAkun.contains(event.target)) menuAkun.open = false;
    });
    document.addEventListener('keydown', event => {
      if (menuAkun && event.key === 'Escape') menuAkun.open = false;
    });
  </script>
</body>
</html>