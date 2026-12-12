<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=1440">
  <title>Beranda &amp; Katalog — Karunia Bike Purwokerto</title>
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
      <a href="../03-home/Home.html" class="flex items-center gap-3 shrink-0">
        <div class="w-10 h-10 rounded-full bg-light-orange-tint flex items-center justify-center">
          <span class="material-symbols-outlined text-primary-orange text-2xl">pedal_bike</span>
        </div>
        <div>
          <span class="font-title text-title-md text-charcoal block leading-tight">Karunia Bike</span>
          <span class="font-label text-label-sm text-text-secondary block">Purwokerto</span>
        </div>
      </a>

      <nav class="flex items-center gap-7" aria-label="Menu utama">
        <a href="../03-home/Home.html" class="font-label text-label-md text-primary-orange border-b-2 border-primary-orange py-1">Beranda</a>
        <a href="../04-beli-sepeda/BeliSepeda.html" class="font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">Beli Sepeda</a>
        <a href="../14-form-servis/FormServis.html" class="font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">Servis</a>
        <a href="../06a-beli-aksesori/BeliAksesori.html" class="font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">Aksesori</a>
        <a href="../11-sewa-sepeda/SewaSepeda.html" class="font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">Sewa Sepeda</a>
        <a href="../16-lacak-servis/LacakServis.html" class="font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">Cek Status</a>
      </nav>

      <div class="flex items-center gap-3 shrink-0">
        <a href="../07-keranjang/Keranjang.html" title="Lihat Keranjang" aria-label="Keranjang Belanja" class="relative w-10 h-10 rounded-full border border-border-orange-subtle hover:border-primary-orange bg-surface-card flex items-center justify-center text-charcoal hover:text-primary-orange transition-colors">
          <span class="material-symbols-outlined text-xl">shopping_cart</span>
          <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-primary-orange text-surface-card font-label text-label-sm flex items-center justify-center">2</span>
        </a>
        <a href="../18-akun-saya/AkunSaya.html" title="Akun Saya" class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full border border-border-orange-subtle bg-surface-warm hover:border-primary-orange transition-colors">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrBaXdF5IYHSkFTmz6lJ-9N27wS_VlDj538QdOqs--QOAzz1Jt3EXNrb0nnjGG9VZw_qDxX_T9ws9dXyXLNqqOcHy2D6unpojUMYua6saHUmIoNmWy9jggEjiYvnMr6qG-QrOwdUh-ZzKlbBu7AYmAvD_d-dVDZDknKXsW4zIQK7eSqNIoK_hWIot1vEyKsFGErH4_QABeF1yHOl-6dybuirZn-l6lQUF4Rq0H8yJo-JMUkaBbiU7x8RjQ" alt="Rizky Pratama" class="w-8 h-8 rounded-full object-cover">
          <span class="font-label text-label-md text-charcoal">Rizky Pratama</span>
          <span class="material-symbols-outlined text-text-secondary text-base">expand_more</span>
        </a>
      </div>
    </div>
  </header>

  <main class="flex-1">
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-10 pt-12 pb-10 grid grid-cols-12 gap-10 items-center">
      <div class="col-span-6">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-highlight text-primary-30 font-label text-label-sm mb-5">
          <span class="w-2 h-2 rounded-full bg-primary-orange"></span>
          Belanja &amp; Pembayaran Langsung di Website
        </span>
        <h1 class="font-display text-display-lg text-charcoal text-balance mb-4">
          Sepeda siap gowes, sewa harian, dan bengkel tepercaya.
        </h1>
        <p class="font-body text-body-lg text-text-secondary mb-8 max-w-lg">
          Temukan sepeda gunung, road bike, hingga aksesori resmi di Karunia Bike Purwokerto. Klik Beli Sekarang untuk langsung melakukan pembayaran di website, atau atur jadwal sewa dan servis tanpa antre.
        </p>
        <div class="flex flex-wrap items-center gap-3">
          <a href="#katalog" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md shadow-sm transition-colors">
            <span>Jelajahi Katalog</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
          </a>
          <a href="../11-sewa-sepeda/SewaSepeda.html" class="px-5 py-3.5 rounded-full border border-border-orange-subtle bg-surface-card hover:border-primary-orange text-charcoal font-label text-label-md transition-colors">
            Sewa Sepeda
          </a>
          <a href="../14-form-servis/FormServis.html" class="px-5 py-3.5 rounded-full border border-border-orange-subtle bg-surface-card hover:border-primary-orange text-charcoal font-label text-label-md transition-colors">
            Servis Sepeda
          </a>
        </div>
      </div>

      <div class="col-span-6">
        <div class="rounded-lg overflow-hidden shadow-md border border-border-orange-subtle bg-surface-card">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAHCyKHnpgUJMQB8yrcIa8T9Yu3eEWmYqtVNdRbELCYILRGcy7oBXKvmfizP2g0Qyc4U2tBHFFoR6KO_LJ4YSnhOpevMns0p0yIObJ3n8dBgAUX-uh5H4KXrJDA6wba4U4sQKjUWXnF3Iyzkx_OR04urQZG96khh-BTAgk1kurxKTFlUfaDyFalyuXqq6h-hhNVR6GRF4QeIBR8nC_Nf_jtOALfcELxy1DGDIMnF1-Nhf5aup4k" alt="Interior toko sepeda Karunia Bike Purwokerto" class="w-full h-[360px] object-cover">
        </div>
      </div>
    </section>

    <!-- 4 Small Feature Cards -->
    <section class="max-w-7xl mx-auto px-10 pb-12">
      <div class="grid grid-cols-4 gap-5 items-stretch">
        <a href="../04-beli-sepeda/BeliSepeda.html" class="bg-surface-card rounded-lg border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex items-start gap-4 transition-colors">
          <div class="w-10 h-10 rounded-md bg-light-orange-tint text-primary-orange flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined">pedal_bike</span>
          </div>
          <div>
            <h2 class="font-title text-title-md text-charcoal">Beli Sepeda</h2>
            <p class="font-body text-body-md text-text-secondary mt-0.5">Pilih unit &amp; kirim pesanan otomatis ke WA admin.</p>
          </div>
        </a>

        <a href="../06a-beli-aksesori/BeliAksesori.html" class="bg-surface-card rounded-lg border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex items-start gap-4 transition-colors">
          <div class="w-10 h-10 rounded-md bg-light-orange-tint text-primary-orange flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined">sports_motorsports</span>
          </div>
          <div>
            <h2 class="font-title text-title-md text-charcoal">Beli Aksesori</h2>
            <p class="font-body text-body-md text-text-secondary mt-0.5">Helm, lampu LED, kunci, dan perlengkapan gowes.</p>
          </div>
        </a>

        <a href="../11-sewa-sepeda/SewaSepeda.html" class="bg-surface-card rounded-lg border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex items-start gap-4 transition-colors">
          <div class="w-10 h-10 rounded-md bg-amber-highlight text-primary-orange flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined">calendar_month</span>
          </div>
          <div>
            <h2 class="font-title text-title-md text-charcoal">Sewa Sepeda</h2>
            <p class="font-body text-body-md text-text-secondary mt-0.5">Booking unit harian &amp; pantau kode SW-XXXX.</p>
          </div>
        </a>

        <a href="../14-form-servis/FormServis.html" class="bg-surface-card rounded-lg border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex items-start gap-4 transition-colors">
          <div class="w-10 h-10 rounded-md bg-amber-highlight text-primary-orange flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined">build</span>
          </div>
          <div>
            <h2 class="font-title text-title-md text-charcoal">Servis Sepeda</h2>
            <p class="font-body text-body-md text-text-secondary mt-0.5">Booking jadwal &amp; cek progres dengan kode SV-XXXX.</p>
          </div>
        </a>
      </div>
    </section>

    <!-- Alur Layanan Karunia Bike -->
    <section class="max-w-7xl mx-auto px-10 pb-14">
      <div class="bg-surface-card rounded-xl border border-border-orange-subtle p-8 shadow-sm">
        <span class="font-label text-label-sm text-text-secondary uppercase tracking-wide block mb-1">ALUR LAYANAN</span>
        <h2 class="font-headline text-headline-lg text-charcoal mb-2">Alur Layanan Karunia Bike</h2>
        <p class="font-body text-body-md text-text-secondary mb-8 max-w-xl">Tahapan singkat dan terstruktur untuk memudahkan pelanggan dalam mengakses keempat layanan utama kami.</p>

        <!-- Horizontal Dotted Timeline -->
        <div class="relative flex items-center justify-between px-4 mb-8">
          <div class="absolute left-6 right-6 top-1/2 -translate-y-1/2 border-t-2 border-dotted border-primary-orange/40" aria-hidden="true"></div>
          <span class="relative z-10 w-8 h-8 rounded-full bg-light-orange-tint border border-primary-orange text-primary-orange flex items-center justify-center"><span class="material-symbols-outlined text-base">person</span></span>
          <span class="relative z-10 w-3 h-3 rounded-full bg-primary-orange"></span>
          <span class="relative z-10 w-3 h-3 rounded-full bg-primary-orange"></span>
          <span class="relative z-10 w-3 h-3 rounded-full bg-primary-orange"></span>
          <span class="relative z-10 w-3 h-3 rounded-full bg-primary-orange"></span>
          <span class="relative z-10 w-8 h-8 rounded-full bg-light-orange-tint border border-primary-orange text-primary-orange flex items-center justify-center"><span class="material-symbols-outlined text-base">storefront</span></span>
        </div>

        <!-- 2x2 Grid -->
        <div class="grid grid-cols-2 gap-5">
          <div class="p-6 rounded-lg bg-surface-warm border border-border-orange-subtle flex items-center justify-between">
            <div>
              <h3 class="font-title text-title-md text-charcoal mb-1">Beli Sepeda</h3>
              <p class="font-body text-body-md text-text-secondary mb-3">Pilih sepeda dari katalog lalu kirim pesan otomatis ke WhatsApp admin.</p>
              <a href="../05-detail-sepeda/DetailSepeda.html" class="inline-block px-4 py-2 rounded-md border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-sm">Lihat Alur Lengkap</a>
            </div>
          </div>

          <div class="p-6 rounded-lg bg-surface-warm border border-border-orange-subtle flex items-center justify-between">
            <div>
              <h3 class="font-title text-title-md text-charcoal mb-1">Servis Sepeda</h3>
              <p class="font-body text-body-md text-text-secondary mb-3">Isi form keluhan, antar sepeda, dan lacak progres mekanik secara real-time.</p>
              <a href="../16-lacak-servis/LacakServis.html" class="inline-block px-4 py-2 rounded-md border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-sm">Lihat Alur Lengkap</a>
            </div>
          </div>

          <div class="p-6 rounded-lg bg-surface-warm border border-border-orange-subtle flex items-center justify-between">
            <div>
              <h3 class="font-title text-title-md text-charcoal mb-1">Beli Aksesori</h3>
              <p class="font-body text-body-md text-text-secondary mb-3">Pilih helm, lampu, atau gembok dan konfirmasi stok lewat WhatsApp.</p>
              <a href="../06a-beli-aksesori/BeliAksesori.html" class="inline-block px-4 py-2 rounded-md border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-sm">Lihat Alur Lengkap</a>
            </div>
          </div>

          <div class="p-6 rounded-lg bg-surface-warm border border-border-orange-subtle flex items-center justify-between">
            <div>
              <h3 class="font-title text-title-md text-charcoal mb-1">Sewa Sepeda</h3>
              <p class="font-body text-body-md text-text-secondary mb-3">Pilih sepeda tersedia, tentukan durasi hari, dan konfirmasi via WhatsApp.</p>
              <a href="../11-sewa-sepeda/SewaSepeda.html" class="inline-block px-4 py-2 rounded-md border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-sm">Lihat Alur Lengkap</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Katalog Sepeda & Aksesori -->
    <section id="katalog" class="max-w-7xl mx-auto px-10 pb-14">
      <div class="flex items-end justify-between mb-6">
        <div>
          <h2 class="font-headline text-headline-lg text-charcoal">Katalog Sepeda &amp; Aksesori</h2>
          <p class="font-body text-body-md text-text-secondary mt-1">Klik “Beli Sekarang” untuk langsung memilih metode pembayaran di website kami.</p>
        </div>
        <div class="inline-flex rounded-full bg-surface-card border border-border-orange-subtle p-1">
          <button type="button" class="px-5 py-2 rounded-full bg-primary-orange text-surface-card font-label text-label-md">Sepeda</button>
          <a href="../06a-beli-aksesori/BeliAksesori.html" class="px-5 py-2 rounded-full text-charcoal hover:text-primary-orange font-label text-label-md">Aksesori</a>
        </div>
      </div>

      <div class="grid grid-cols-3 gap-6 items-stretch">
        <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange shadow-sm p-5 flex flex-col transition-colors">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAwPUZfhh62yprJ0kOIpdrZqTOepPonMVCoIM2ujAWY5LkOuh9nwgs4x0In8Yypsr80Fp5lJMXLloZ9-Nu4ec8q5HcQP5KWEM-k59lwWtqoOYQ8hFwxFZFAuUZJfUtk9epKtzGsK71r-cRYxsthSwvc5iZokfn7mF6bMgLCKgSWBlRA_p4KXtU-crZ0_p58DGhG-ozcp2-Jw1CxpCostSsDg4k562yuwsGqVZC5JD0cA1Gxi0eyy3TDdA" alt="Polygon Xtrada 7" class="w-full h-52 object-cover rounded-lg bg-surface-warm mb-4">
          <span class="font-label text-label-sm text-primary-orange">MTB • Ready Stock</span>
          <h3 class="font-title text-title-lg text-charcoal mt-1">Polygon Xtrada 7</h3>
          <p class="font-body text-body-md text-text-secondary mt-1 mb-4 line-clamp-2">Frame ALX Alloy, Shimano Deore 1x12 Speed, Fork Suntour XCR 120mm.</p>
          <p class="font-headline text-headline-md text-primary-orange tabular-nums mt-auto mb-4">Rp 8.450.000</p>
          <a href="../05-detail-sepeda/DetailSepeda.html" class="w-full py-3 px-5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
            <span>Beli Sekarang</span>
          </a>
        </article>

        <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange shadow-sm p-5 flex flex-col transition-colors">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrASfkDA0Y2YF8f8v2t01MhNJaEqxynL7B-uIY8ukefSoU8yNnILyuH_pJkAoP9cpV5SE2_2cI3vs8AuF5sZQv7HV3NFp0ZZ1uFkD8wqhN8uxffqXfJccz_LAw-T08i1seyGJdaDwK9LoUPfQLRV3rT97TloyOfAfkgdqH5EBwLGGyiOZb86h0ABfDWjv9IgNFn2zQfuDNURY_4YmfdelbneBTsqIzW6M9IHO8E7o5j4ncwhMJIJSukMI9lo" alt="United Stratos S3" class="w-full h-52 object-cover rounded-lg bg-surface-warm mb-4">
          <span class="font-label text-label-sm text-primary-orange">Road Bike • Ready Stock</span>
          <h3 class="font-title text-title-lg text-charcoal mt-1">United Stratos S3</h3>
          <p class="font-body text-body-md text-text-secondary mt-1 mb-4 line-clamp-2">Frame Carbon Aero, Shimano 105 2x11 Speed, Rem Cakram Hidrolik.</p>
          <p class="font-headline text-headline-md text-primary-orange tabular-nums mt-auto mb-4">Rp 14.200.000</p>
          <a href="../05-detail-sepeda/DetailSepeda.html" class="w-full py-3 px-5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
            <span>Beli Sekarang</span>
          </a>
        </article>

        <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange shadow-sm p-5 flex flex-col transition-colors">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrD8aAbCnkOVeWOLuSlUKX6rAXDVv7wqXuYaEZPcjvsG0FcTXHDPPYSsLEdJ2_JT_fouo2NlpxEi9P9bb7HWnhJQFBPmx4X7GxA3jKxR1-P6SzqRsvrY8vpDeF_NvnHv8F_NIZKikVj5tLs4RZ9QL_Xw0OmcD70v7e3TPnfQjTY1GjAjWvzIm4heN0qLJvFX5vR3ylS04GJFQ0xAihztsZTfI03B--INr9WViLjCTl63w4NU8PG4RhpGjV-pDbY" alt="Pacific Noris Pro 20" class="w-full h-52 object-cover rounded-lg bg-surface-warm mb-4">
          <span class="font-label text-label-sm text-primary-orange">Sepeda Lipat • Ready Stock</span>
          <h3 class="font-title text-title-lg text-charcoal mt-1">Pacific Noris Pro 20&#34;</h3>
          <p class="font-body text-body-md text-text-secondary mt-1 mb-4 line-clamp-2">Alloy 6061 Folding Frame, Shimano Sora 9 Speed, Ringkas untuk Komuter.</p>
          <p class="font-headline text-headline-md text-primary-orange tabular-nums mt-auto mb-4">Rp 4.650.000</p>
          <a href="../05-detail-sepeda/DetailSepeda.html" class="w-full py-3 px-5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
            <span>Beli Sekarang</span>
          </a>
        </article>
      </div>
    </section>
  </main>

  <footer class="bg-surface-card border-t border-border-orange-subtle py-6">
    <div class="max-w-7xl mx-auto px-10 flex items-center justify-between text-body-md">
      <p class="text-text-secondary">Jl. Jenderal Sudirman No. 412, Purwokerto Timur, Jawa Tengah</p>
      <p class="font-label text-label-md text-primary-orange">WA Owner: +62 812-2700-4455</p>
    </div>
  </footer>


</body></html>