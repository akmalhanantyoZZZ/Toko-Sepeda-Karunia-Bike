<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Pelanggan — Karunia Bike Purwokerto</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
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
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
<body class="bg-surface-warm text-charcoal font-body min-h-screen">
  <main class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
    <!-- Left Brand & Showcase Panel -->
    <section class="lg:col-span-6 bg-primary-orange bg-gradient-to-br from-primary-orange via-primary-orange to-dark-orange p-6 sm:p-10 xl:p-12 flex flex-col justify-between text-surface-card relative overflow-hidden">
      <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-surface-card/5 pointer-events-none"></div>
      <div class="absolute -bottom-32 -left-24 w-[28rem] h-[28rem] rounded-full bg-dark-orange/40 pointer-events-none"></div>

      <!-- Brand Header -->
      <div class="flex flex-wrap items-center justify-between gap-3 relative z-10">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3.5">
          <div class="w-11 h-11 rounded-full bg-surface-card flex items-center justify-center shadow-md">
            <span class="material-symbols-outlined text-primary-orange text-2xl" aria-hidden="true">pedal_bike</span>
          </div>
          <div>
            <span class="font-title text-title-lg block leading-tight tracking-tight">Karunia Bike</span>
            <span class="font-label text-label-sm text-surface-card block">Purwokerto</span>
          </div>
        </a>
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-dark-orange/75 border border-surface-card/25 text-surface-card font-label text-label-sm">
          <span class="material-symbols-outlined text-sm" aria-hidden="true">verified</span>
          Toko &amp; Bengkel Resmi
        </span>
      </div>

      <!-- Featured Visual Card -->
      <div class="hidden lg:block my-8 relative z-10">
        <div class="rounded-xl overflow-hidden shadow-2xl border border-surface-card/25 bg-dark-orange/30 relative">
          <img src="{{ asset('images/toko-karunia-bike.jpg') }}" alt="Deretan sepeda di toko Karunia Bike Purwokerto" class="w-full h-72 xl:h-80 object-cover">
          <div class="p-5 bg-dark-orange/90 border-t border-surface-card/15 flex items-center justify-between gap-4">
            <div>
              <p class="font-title text-title-md text-surface-card">Pusat Sepeda Purwokerto</p>
              <p class="font-body text-body-md text-surface-card/85">Penjualan, Penyewaan &amp; Servis Profesional</p>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-card/15 border border-surface-card/25 shrink-0">
              <span class="material-symbols-outlined text-surface-card text-base" aria-hidden="true">star</span>
              <span class="font-label text-label-md text-surface-card">4.9</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Value Proposition & Highlights -->
      <div class="mt-8 lg:mt-0 relative z-10">
        <h1 class="font-headline text-headline-lg text-balance lg:mb-4">
          Kelola pesanan, sewa, dan servis sepeda dalam satu akun
        </h1>
        <div class="hidden lg:grid grid-cols-3 gap-3 pt-2">
          <div class="rounded-md bg-surface-card/10 border border-surface-card/15 px-3.5 py-3">
            <span class="material-symbols-outlined text-xl mb-1.5 block text-light-orange-tint" aria-hidden="true">shopping_bag</span>
            <p class="font-label text-label-sm text-surface-card">Riwayat Belanja</p>
          </div>
          <div class="rounded-md bg-surface-card/10 border border-surface-card/15 px-3.5 py-3">
            <span class="material-symbols-outlined text-xl mb-1.5 block text-light-orange-tint" aria-hidden="true">pedal_bike</span>
            <p class="font-label text-label-sm text-surface-card">Pantau Masa Sewa</p>
          </div>
          <div class="rounded-md bg-surface-card/10 border border-surface-card/15 px-3.5 py-3">
            <span class="material-symbols-outlined text-xl mb-1.5 block text-light-orange-tint" aria-hidden="true">build</span>
            <p class="font-label text-label-sm text-surface-card">Lacak Servis</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Right Login Card Panel -->
    <section class="lg:col-span-6 flex items-center justify-center p-6 sm:p-8 xl:p-12 bg-surface-warm">
      <div class="w-full max-w-md space-y-4">
        <div class="bg-surface-card rounded-xl border border-outline-subtle shadow-xl p-6 sm:p-8 xl:p-10">
          <div class="mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-soft-orange-bg border border-border-orange-subtle text-light-primary font-label text-label-sm mb-3">
              Portal Pelanggan
            </span>
            <h2 class="font-headline text-headline-lg text-charcoal mb-2">Masuk atau Daftar</h2>
            <p class="font-body text-body-md text-text-secondary">
              Gunakan akun Google Anda untuk masuk. Akun baru akan dibuat secara otomatis tanpa kata sandi.
            </p>
          </div>

          @if (session('error') || session('info'))
            <div class="mb-5 rounded-lg bg-amber-highlight border border-status-menunggu/40 p-3.5 flex items-start gap-2.5 text-primary-30 font-body text-body-md">
              <span class="material-symbols-outlined text-status-menunggu text-lg shrink-0 mt-0.5" aria-hidden="true">info</span>
              <span>{{ session('error') ?? session('info') }}</span>
            </div>
          @endif

          <a href="{{ route('auth.google', ['portal' => 'customer']) }}" class="w-full flex items-center justify-center gap-3 px-6 py-[18px] rounded-full border-2 border-outline-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange transition-colors shadow-sm">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"></path>
              <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"></path>
              <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"></path>
              <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"></path>
            </svg>
            <span class="font-label text-label-lg text-charcoal">Lanjutkan dengan Google</span>
          </a>

          <div class="mt-6 rounded-lg bg-soft-orange-bg border border-border-orange-subtle p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-primary-orange text-xl shrink-0 mt-0.5" aria-hidden="true">verified_user</span>
            <div>
              <p class="font-label text-label-md text-charcoal mb-0.5">Login Cepat &amp; Aman</p>
              <p class="font-body text-body-md text-charcoal">
                Tanpa perlu mengingat kata sandi. Riwayat belanja, sewa, dan servis Anda langsung tersinkronisasi.
              </p>
            </div>
          </div>

          @env('local')
            <!-- Simulasi Login Cepat (hanya tampil saat APP_ENV=local) -->
            <div class="mt-5 pt-4 border-t border-outline-subtle space-y-2.5">
              <p class="font-body text-label-sm text-text-secondary">Simulasi Login Cepat (Mode Lokal)</p>
              <form action="{{ route('auth.quick') }}" method="POST">
                @csrf
                <input type="hidden" name="portal" value="customer">
                <input type="hidden" name="email" value="pelanggan@gmail.com">
                <input type="hidden" name="name" value="Rizky Pratama">
                <button type="submit" class="w-full py-2.5 px-3 rounded-full bg-soft-orange-bg hover:bg-light-orange-tint text-primary-orange font-label text-label-sm transition-colors">
                  Masuk sebagai Pelanggan (Rizky Pratama)
                </button>
              </form>
            </div>
          @endenv
        </div>

        <div class="flex items-center justify-between px-2 font-label text-label-sm">
          <a href="{{ route('beranda') }}" class="text-text-secondary hover:text-primary-orange transition-colors">&larr; Beranda</a>
          <a href="{{ route('admin.login') }}" class="text-primary-orange hover:underline">Portal Login Admin &rarr;</a>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
