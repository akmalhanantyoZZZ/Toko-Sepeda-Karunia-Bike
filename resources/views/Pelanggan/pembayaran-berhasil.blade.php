<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $order->status_pesanan === 'dibatalkan' ? 'Pesanan Dibatalkan' : ($order->status_pembayaran === 'lunas' ? 'Pembayaran Berhasil' : 'Pesanan Berhasil') }} — Karunia Bike Purwokerto</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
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
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.15px', fontWeight: '700' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
        'title-md': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
      },
    },
  },
};
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-surface-warm text-charcoal font-body min-h-screen flex flex-col">
  @php
    $cartCount = collect(session('cart', []))->sum('qty');
    $sudahDibayar = $order->status_pembayaran === 'lunas';
    $dibatalkan = $order->status_pesanan === 'dibatalkan';
    [$judul, $keterangan] = match (true) {
        $dibatalkan => ['Pesanan Dibatalkan', 'Pesanan ini sudah dibatalkan. Hubungi Karunia Bike kalau kamu memerlukan bantuan.'],
        $sudahDibayar => ['Pembayaran Berhasil', 'Terima kasih, pesanan kamu sedang diproses oleh tim Karunia Bike Purwokerto.'],
        default => ['Pesanan Berhasil Dibuat', 'Terima kasih, pesanan kamu telah dicatat oleh tim Karunia Bike Purwokerto.'],
    };

    $daftarProduk = $order->items->map(function ($item) {
        $nama = $item->product?->nama_produk ?? 'Produk';
        return $nama . ($item->qty > 1 ? ' (x' . $item->qty . ')' : '');
    })->implode(' + ');

    $labelKurir = [
        'ambil_toko' => 'Ambil di Toko Karunia Bike',
        'kurir_toko' => 'Kurir Toko — ' . $order->alamat_pengiriman,
        'jne' => 'JNE Reguler — ' . $order->alamat_pengiriman,
        'jnt' => 'J&T Express — ' . $order->alamat_pengiriman,
    ][$order->metode_pengiriman] ?? $order->alamat_pengiriman;

    $waPesan = urlencode("Halo Admin Karunia Bike, saya sudah membuat pesanan dengan kode *{$order->kode_order}* total Rp " . number_format($order->total_harga, 0, ',', '.') . " ({$order->metode_pembayaran}). Mohon konfirmasinya.");
  @endphp

  <!-- Header Sesuai Desain Stitch Pembayaran Berhasil -->
  <header class="bg-surface-card border-b border-border-orange-subtle sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-10 h-20 flex items-center justify-between gap-3">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-2 font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">
        <span class="material-symbols-outlined">arrow_back</span>
        <span>Kembali ke Beranda</span>
      </a>

      <a href="{{ url('/') }}" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-light-orange-tint flex items-center justify-center">
          <span class="material-symbols-outlined text-primary-orange text-xl">pedal_bike</span>
        </div>
        <span class="hidden md:inline font-title text-title-md text-charcoal">Karunia Bike Purwokerto</span>
      </a>

      <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('keranjang.index') }}" title="Lihat Keranjang" aria-label="Keranjang Belanja" class="relative w-10 h-10 rounded-full border border-border-orange-subtle hover:border-primary-orange bg-surface-card flex items-center justify-center text-charcoal hover:text-primary-orange transition-colors">
          <span class="material-symbols-outlined text-xl">shopping_cart</span>
          <span id="cart-badge" class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-primary-orange text-surface-card font-label text-label-sm flex items-center justify-center">{{ $cartCount }}</span>
        </a>

        @auth
          <div class="hidden sm:inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full border border-border-orange-subtle bg-surface-warm">
            <div class="w-8 h-8 rounded-full bg-primary-orange text-surface-card font-label text-label-sm flex items-center justify-center uppercase">
              {{ mb_substr(auth()->user()->name, 0, 1) }}
            </div>
            <span class="font-label text-label-md text-charcoal">{{ auth()->user()->name }}</span>
          </div>
        @endauth
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-10 py-8 sm:py-12 flex items-center justify-center">
    <section class="w-full max-w-3xl bg-surface-card rounded-xl border border-border-orange-subtle p-5 sm:p-12 shadow-sm text-center">
      <div class="w-20 h-20 rounded-full {{ $dibatalkan ? 'bg-status-dibatalkan/15 text-status-dibatalkan' : 'bg-status-selesai/15 text-status-selesai' }} flex items-center justify-center mx-auto mb-5">
        <span class="material-symbols-outlined" style="font-size: 44px;">{{ $dibatalkan ? 'cancel' : 'check_circle' }}</span>
      </div>
      <h1 class="font-headline text-headline-lg text-charcoal mb-2">{{ $judul }}</h1>
      <p class="font-body text-body-lg text-text-secondary mb-8">{{ $keterangan }}</p>

      <div class="bg-surface-warm rounded-xl border border-border-orange-subtle p-4 sm:p-7 text-left space-y-3.5 mb-8">
        <div class="flex justify-between items-center border-b border-border-orange-subtle pb-3.5">
          <span class="font-label text-label-md text-text-secondary">Kode Pesanan</span>
          <span class="font-mono text-title-lg text-charcoal font-semibold">{{ $order->kode_order }}</span>
        </div>
        <div class="flex justify-between text-body-lg">
          <span class="text-text-secondary">Tanggal Transaksi</span>
          <span class="font-semibold text-charcoal">{{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
        </div>
        <div class="flex justify-between text-body-lg gap-4">
          <span class="text-text-secondary shrink-0">Produk</span>
          <span class="font-semibold text-charcoal text-right">{{ $daftarProduk }}</span>
        </div>
        <div class="flex justify-between text-body-lg">
          <span class="text-text-secondary">Metode Pembayaran</span>
          <span class="font-semibold text-charcoal">{{ $order->metode_pembayaran }}</span>
        </div>
        <div class="flex justify-between text-body-lg gap-4">
          <span class="text-text-secondary shrink-0">Pengiriman</span>
          <span class="font-semibold text-charcoal text-right">{{ $labelKurir }}</span>
        </div>
        <div class="flex justify-between items-center pt-3 border-t border-border-orange-subtle">
          <span class="font-title text-title-lg text-charcoal">{{ $sudahDibayar ? 'Total Dibayar' : ($dibatalkan ? 'Total Pesanan' : 'Total yang Harus Dibayar') }}</span>
          <span class="font-headline text-headline-md sm:text-headline-lg text-primary-orange tabular-nums whitespace-nowrap">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
        </div>
      </div>

      @include('partials.tombol-bayar', ['transaksi' => $order, 'kelas' => 'mb-4'])

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <a href="{{ route('cek-status', ['kode' => $order->kode_order]) }}" class="py-4 px-6 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg transition-colors">
          Lihat Pesanan Saya
        </a>
        <a href="{{ url('/') }}" class="py-4 px-6 rounded-full border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-lg transition-colors">
          Kembali ke Beranda
        </a>
      </div>

      <a href="https://wa.me/{{ $toko->nomorWaLink() }}?text={{ $waPesan }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">
        <span class="material-symbols-outlined text-primary-orange">chat</span>
        <span>Konfirmasi &amp; Tanya via WhatsApp</span>
      </a>
    </section>
  </main>

  <footer class="bg-surface-card border-t border-border-orange-subtle py-6 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-body-md">
      <p class="text-text-secondary">{{ $toko->alamat_lengkap }}<br>{{ $toko->jam_buka }}</p>
      <p class="font-label text-label-md text-primary-orange">WA Owner: {{ $toko->no_wa_admin }}</p>
    </div>
  </footer>
</body>
</html>