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
<body class="bg-surface-warm text-charcoal font-body min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">
  <!-- Global Navbar -->
  <header class="bg-surface-card border-b border-border-orange-subtle sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-10 h-20 flex items-center justify-between gap-6">
      <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
        <div class="w-10 h-10 rounded-full bg-light-orange-tint flex items-center justify-center">
          <span class="material-symbols-outlined text-primary-orange text-2xl">pedal_bike</span>
        </div>
        <div>
          <span class="font-title text-title-md text-charcoal block leading-tight">Karunia Bike</span>
          <span class="font-label text-label-sm text-text-secondary block">Purwokerto</span>
        </div>
      </a>

      <nav class="flex items-center gap-7" aria-label="Menu utama">
        <a href="{{ url('/') }}" class="font-label text-label-md {{ request()->is('/') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Beranda</a>
        <a href="{{ url('/beli-sepeda') }}" class="font-label text-label-md {{ request()->is('beli-sepeda*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Beli Sepeda</a>
        <a href="{{ url('/servis') }}" class="font-label text-label-md {{ request()->is('servis*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Servis</a>
        <a href="{{ url('/aksesori') }}" class="font-label text-label-md {{ request()->is('aksesori*', 'detail-aksesori*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Aksesori</a>
        <a href="{{ url('/sewa-sepeda') }}" class="font-label text-label-md {{ request()->is('sewa-sepeda*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Sewa Sepeda</a>
        <a href="{{ url('/cek-status') }}" class="font-label text-label-md {{ request()->is('cek-status*') ? 'text-primary-orange border-b-2 border-primary-orange py-1' : 'text-charcoal hover:text-primary-orange transition-colors' }}">Cek Status</a>
      </nav>

      <div class="flex items-center gap-3 shrink-0">
        <a href="{{ url('/keranjang') }}" title="Lihat Keranjang" aria-label="Keranjang Belanja" class="relative w-10 h-10 rounded-full border border-border-orange-subtle hover:border-primary-orange bg-surface-card flex items-center justify-center text-charcoal hover:text-primary-orange transition-colors">
          <span class="material-symbols-outlined text-xl">shopping_cart</span>
          <span id="cart-badge" class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-primary-orange text-surface-card font-label text-label-sm flex items-center justify-center">2</span>
        </a>
        <a href="{{ url('/akun') }}" title="Akun Saya" class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full border border-border-orange-subtle bg-surface-warm hover:border-primary-orange transition-colors">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaXdF5IYHSkFTmz6lJ-9N27wS_VlDj538QdOqs--QOAzz1Jt3EXNrb0nnjGG9VZw_qDxX_T9ws9dXyXLNqqOcHy2D6unpojUMYua6saHUmIoNmWy9jggEjiYvnMr6qG-QrOwdUh-ZzKlbBu7AYmAvD_d-dVDZDknKXsW4zIQK7eSqNIoK_hWIot1vEyKsFGErH4_QABeF1yHOl-6dybuirZn-l6lQUF4Rq0H8yJo-JMUkaBbiU7x8RjQ" alt="Rizky Pratama" class="w-8 h-8 rounded-full object-cover">
          <span class="font-label text-label-md text-charcoal">Rizky Pratama</span>
          <span class="material-symbols-outlined text-text-secondary text-base">expand_more</span>
        </a>
      </div>
    </div>
  </header>

  <main class="flex-1">
    @yield('content')
  </main>

  <footer class="bg-surface-card border-t border-border-orange-subtle py-6">
    <div class="max-w-7xl mx-auto px-10 flex items-center justify-between text-body-md">
      <p class="text-text-secondary">Jl. Jenderal Sudirman No. 412, Purwokerto Timur, Jawa Tengah</p>
      <p class="font-label text-label-md text-primary-orange">WA Owner: +62 812-2700-4455</p>
    </div>
  </footer>
</body>
</html>