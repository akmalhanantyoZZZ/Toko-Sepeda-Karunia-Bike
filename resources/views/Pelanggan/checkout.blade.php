<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout — Karunia Bike Purwokerto</title>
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
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-light-surface text-charcoal font-body min-h-screen flex flex-col">
  @php
    $cartCount = collect($cart)->sum('qty');
    $defaultDelivery = old('delivery', 'ship');
    $defaultCourier = old('courier', 'kurir_toko');
    $defaultPayment = old('metode_pembayaran', 'QRIS');
  @endphp

  <!-- Header Sesuai Desain Stitch Checkout -->
  <header class="bg-surface-card border-b border-outline-subtle sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-10 h-20 flex items-center justify-between gap-3">
      <a href="{{ route('keranjang.index') }}" class="inline-flex items-center gap-2 font-label text-label-md text-charcoal hover:text-light-primary transition-colors">
        <span class="material-symbols-outlined">arrow_back</span>
        <span>Kembali ke Keranjang</span>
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

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-10 py-8 sm:py-10">
    <h1 class="font-headline text-headline-lg text-charcoal mb-8">Checkout Pesanan</h1>

    @if (session('error'))
      <div class="mb-6 p-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 flex items-center gap-3 text-status-dibatalkan">
        <span class="material-symbols-outlined text-2xl">error</span>
        <p class="font-label text-label-md">{{ session('error') }}</p>
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 p-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 text-status-dibatalkan">
        <ul class="list-disc list-inside font-body text-body-md space-y-1">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form id="checkout-form" action="{{ route('keranjang.checkout') }}" method="POST" onsubmit="return validateCheckoutForm()">
      @csrf
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Form -->
        <section class="lg:col-span-7 bg-surface-card rounded-lg border border-outline-subtle p-5 sm:p-8 shadow-sm space-y-6">
          <h2 class="font-title text-title-lg text-charcoal">Data Pemesan</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-charcoal">Nama Lengkap</span>
              <input type="text" value="{{ auth()->user()->name }}" readonly class="rounded-md border border-outline-subtle bg-light-surface px-4 py-2.5 text-body-lg text-text-secondary cursor-not-allowed">
            </label>
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-charcoal">Email</span>
              <input type="email" value="{{ auth()->user()->email }}" readonly class="rounded-md border border-outline-subtle bg-light-surface px-4 py-2.5 text-body-lg text-text-secondary cursor-not-allowed">
            </label>
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="input-wa" class="font-label text-label-md text-charcoal">No. WhatsApp <span class="text-status-dibatalkan">*</span></label>
            <input id="input-wa" name="no_wa" type="tel" value="{{ old('no_wa', auth()->user()->no_wa) }}" placeholder="08xx-xxxx-xxxx" oninput="clearFieldError('input-wa', 'error-wa')" class="rounded-md border border-outline-subtle bg-surface-card px-4 py-2.5 text-body-lg text-charcoal focus:border-primary-orange focus:ring-primary-orange transition-colors">
            <p id="error-wa" class="hidden font-body text-body-md text-status-dibatalkan font-medium">Nomor WhatsApp wajib diisi untuk konfirmasi pesanan.</p>
          </div>

          <div class="pt-4 border-t border-outline-subtle">
            <h2 class="font-title text-title-lg text-charcoal mb-3">Metode Pengambilan / Pengiriman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
              <label id="delivery-pickup-card" class="flex items-start gap-3 p-4 rounded-md border border-outline-subtle bg-surface-card cursor-pointer transition-colors">
                <input type="radio" name="delivery" value="pickup" {{ $defaultDelivery === 'pickup' ? 'checked' : '' }} onchange="updateDeliveryMode()" class="mt-1 text-primary-orange focus:ring-primary-orange">
                <div>
                  <span class="font-label text-label-lg text-charcoal block">Ambil di Toko</span>
                  <span class="font-body text-body-md text-text-secondary">Gratis &bull; {{ $toko->alamat_lengkap }}</span>
                </div>
              </label>
              <label id="delivery-ship-card" class="flex items-start gap-3 p-4 rounded-md border-2 border-primary-orange bg-light-orange-tint cursor-pointer transition-colors">
                <input type="radio" name="delivery" value="ship" {{ $defaultDelivery === 'ship' ? 'checked' : '' }} onchange="updateDeliveryMode()" class="mt-1 text-primary-orange focus:ring-primary-orange">
                <div>
                  <span class="font-label text-label-lg text-charcoal block">Kirim ke Alamat</span>
                  <span class="font-body text-body-md text-primary-30">Kurir Toko Purwokerto / Ekspedisi</span>
                </div>
              </label>
            </div>

            <div id="shipping-details-section">
              <div class="mb-5">
                <span class="font-label text-label-md text-charcoal block mb-2.5">Pilih Kurir Pengiriman</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                  <label data-courier-card class="flex items-center gap-2.5 p-3.5 rounded-md border-2 border-primary-orange bg-light-orange-tint cursor-pointer transition-colors">
                    <input type="radio" name="courier" value="kurir_toko" data-label="Kurir Toko" data-fee="15000" {{ $defaultCourier === 'kurir_toko' ? 'checked' : '' }} onchange="updateCourier()" class="text-primary-orange focus:ring-primary-orange shrink-0">
                    <div class="min-w-0">
                      <span class="font-label text-label-md text-charcoal block">Kurir Toko</span>
                      <span class="font-body text-body-md text-primary-orange font-semibold tabular-nums block">Rp 15.000</span>
                      <span class="font-label text-label-sm text-charcoal block">Hari ini (Purwokerto)</span>
                    </div>
                  </label>

                  <label data-courier-card class="flex items-center gap-2.5 p-3.5 rounded-md border border-outline-subtle bg-surface-card hover:border-primary-orange cursor-pointer transition-colors">
                    <input type="radio" name="courier" value="jne" data-label="JNE Reguler" data-fee="28000" {{ $defaultCourier === 'jne' ? 'checked' : '' }} onchange="updateCourier()" class="text-primary-orange focus:ring-primary-orange shrink-0">
                    <div class="min-w-0">
                      <span class="font-label text-label-md text-charcoal block">JNE Reguler</span>
                      <span class="font-body text-body-md text-charcoal font-semibold tabular-nums block">Rp 28.000</span>
                      <span class="font-label text-label-sm text-text-secondary block">Est. 2–3 hari</span>
                    </div>
                  </label>

                  <label data-courier-card class="flex items-center gap-2.5 p-3.5 rounded-md border border-outline-subtle bg-surface-card hover:border-primary-orange cursor-pointer transition-colors">
                    <input type="radio" name="courier" value="jnt" data-label="J&T Express" data-fee="26000" {{ $defaultCourier === 'jnt' ? 'checked' : '' }} onchange="updateCourier()" class="text-primary-orange focus:ring-primary-orange shrink-0">
                    <div class="min-w-0">
                      <span class="font-label text-label-md text-charcoal block">J&amp;T Express</span>
                      <span class="font-body text-body-md text-charcoal font-semibold tabular-nums block">Rp 26.000</span>
                      <span class="font-label text-label-sm text-text-secondary block">Est. 2–3 hari</span>
                    </div>
                  </label>
                </div>
                <p class="mt-2.5 flex items-center gap-1.5 font-body text-body-md text-text-secondary">
                  <span class="material-symbols-outlined text-base text-primary-orange shrink-0">info</span>
                  <span>Pengiriman sepeda utuh akan disesuaikan volume/perakitannya.</span>
                </p>
              </div>

              <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-charcoal">Kota / Kabupaten</span>
                    <input id="input-city" name="kota" type="text" value="{{ old('kota', 'Kab. Banyumas (Purwokerto)') }}" placeholder="Contoh: Kab. Banyumas / Kota Bandung" class="rounded-md border border-outline-subtle bg-surface-card px-4 py-2.5 text-body-lg text-charcoal focus:border-primary-orange focus:ring-primary-orange">
                  </label>
                  <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-charcoal">Kecamatan</span>
                    <input id="input-district" name="kecamatan" type="text" value="{{ old('kecamatan', 'Purwokerto Timur') }}" placeholder="Contoh: Purwokerto Timur" class="rounded-md border border-outline-subtle bg-surface-card px-4 py-2.5 text-body-lg text-charcoal focus:border-primary-orange focus:ring-primary-orange">
                  </label>
                </div>
                <div class="flex flex-col gap-1.5">
                  <label for="input-address" class="font-label text-label-md text-charcoal">Alamat Lengkap <span class="text-status-dibatalkan">*</span></label>
                  <textarea id="input-address" name="alamat_jalan" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan" oninput="clearFieldError('input-address', 'error-address')" class="rounded-md border border-outline-subtle bg-surface-card px-4 py-2.5 text-body-lg text-charcoal focus:border-primary-orange focus:ring-primary-orange transition-colors">{{ old('alamat_jalan', auth()->user()->alamat) }}</textarea>
                  <p id="error-address" class="hidden font-body text-body-md text-status-dibatalkan font-medium">Alamat lengkap wajib diisi untuk pengiriman.</p>
                </div>
              </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="pt-5 mt-5 border-t border-outline-subtle">
              <span class="font-label text-label-md text-charcoal block mb-2.5">Metode Pembayaran <span class="text-status-dibatalkan">*</span></span>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label data-payment-card class="flex items-center gap-2.5 p-3.5 rounded-md border-2 border-primary-orange bg-light-orange-tint cursor-pointer transition-colors">
                  <input type="radio" name="metode_pembayaran" value="QRIS" {{ $defaultPayment === 'QRIS' ? 'checked' : '' }} onchange="updatePaymentCard()" class="text-primary-orange focus:ring-primary-orange shrink-0">
                  <div>
                    <span class="font-label text-label-md text-charcoal block">QRIS</span>
                    <span class="font-label text-label-sm text-text-secondary block">E-Wallet &amp; M-Banking</span>
                  </div>
                </label>

                <label data-payment-card class="flex items-center gap-2.5 p-3.5 rounded-md border border-outline-subtle bg-surface-card hover:border-primary-orange cursor-pointer transition-colors">
                  <input type="radio" name="metode_pembayaran" value="Transfer Bank BCA" {{ $defaultPayment === 'Transfer Bank BCA' ? 'checked' : '' }} onchange="updatePaymentCard()" class="text-primary-orange focus:ring-primary-orange shrink-0">
                  <div>
                    <span class="font-label text-label-md text-charcoal block">Transfer BCA</span>
                    <span class="font-label text-label-sm text-text-secondary block">Rek. 1234-567-890</span>
                  </div>
                </label>

                <label data-payment-card data-khusus="{{ \App\Models\Order::BAYAR_LANGSUNG['Bayar di Toko'] }}" class="hidden flex items-center gap-2.5 p-3.5 rounded-md border border-outline-subtle bg-surface-card hover:border-primary-orange cursor-pointer transition-colors">
                  <input type="radio" name="metode_pembayaran" value="Bayar di Toko" {{ $defaultPayment === 'Bayar di Toko' ? 'checked' : '' }} onchange="updatePaymentCard()" class="text-primary-orange focus:ring-primary-orange shrink-0">
                  <div>
                    <span class="font-label text-label-md text-charcoal block">Bayar di Toko</span>
                    <span class="font-label text-label-sm text-text-secondary block">Tunai / Kartu Debit</span>
                  </div>
                </label>

                <label data-payment-card data-khusus="{{ \App\Models\Order::BAYAR_LANGSUNG['Bayar Saat Kurir Datang'] }}" class="hidden flex items-center gap-2.5 p-3.5 rounded-md border border-outline-subtle bg-surface-card hover:border-primary-orange cursor-pointer transition-colors">
                  <input type="radio" name="metode_pembayaran" value="Bayar Saat Kurir Datang" {{ $defaultPayment === 'Bayar Saat Kurir Datang' ? 'checked' : '' }} onchange="updatePaymentCard()" class="text-primary-orange focus:ring-primary-orange shrink-0">
                  <div>
                    <span class="font-label text-label-md text-charcoal block">Bayar Saat Kurir Datang</span>
                    <span class="font-label text-label-sm text-text-secondary block">Tunai ke Kurir Toko</span>
                  </div>
                </label>
              </div>
            </div>

            <div class="mt-5">
              <label for="input-note" class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-charcoal">Catatan Pesanan (Opsional)</span>
                <textarea id="input-note" name="catatan" rows="2" placeholder="Contoh: Tolong sepeda dirakitkan sebelum dikirim / patokan warna pagar rumah" class="rounded-md border border-outline-subtle bg-surface-card px-4 py-2.5 text-body-lg text-charcoal focus:border-primary-orange focus:ring-primary-orange">{{ old('catatan') }}</textarea>
              </label>
            </div>
          </div>
        </section>

        <!-- Right Sticky Summary -->
        <aside class="lg:col-span-5 bg-surface-card rounded-lg border border-outline-subtle p-5 sm:p-8 shadow-sm lg:sticky lg:top-28">
          <h2 class="font-title text-title-lg text-charcoal mb-4">Ringkasan Pesanan</h2>
          <div id="checkout-items" class="space-y-3 border-b border-outline-subtle pb-4 mb-4">
            @foreach ($cart as $id => $item)
              @php
                $hargaItem = $products[$id]->harga ?? $item['harga'];
              @endphp
              <div class="flex items-center justify-between text-body-md">
                <span class="text-charcoal">{{ $item['nama_produk'] }} <span class="text-text-secondary">x{{ $item['qty'] }}</span></span>
                <span class="font-semibold text-charcoal tabular-nums">Rp {{ number_format($hargaItem * $item['qty'], 0, ',', '.') }}</span>
              </div>
            @endforeach
          </div>
          <div class="space-y-2 text-body-md border-b border-outline-subtle pb-4 mb-4">
            <div class="flex justify-between">
              <span class="text-text-secondary">Subtotal</span>
              <span id="checkout-subtotal" class="font-semibold tabular-nums">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
              <span id="checkout-shipping-label" class="text-text-secondary">Ongkos Kirim (Kurir Toko)</span>
              <span id="checkout-shipping-fee" class="font-semibold tabular-nums">Rp 15.000</span>
            </div>
          </div>
          <div class="flex justify-between items-center mb-6">
            <span class="font-title text-title-lg text-charcoal">Total Bayar</span>
            <span id="checkout-total" class="font-headline text-headline-md text-light-primary tabular-nums">Rp {{ number_format($subtotal + 15000, 0, ',', '.') }}</span>
          </div>
          <button id="checkout-submit" type="submit" class="block w-full text-center py-4 px-6 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg shadow-md transition-colors">
            Bayar Sekarang
          </button>
        </aside>
      </div>
    </form>
  </main>

  <a href="https://wa.me/{{ $toko->nomorWaLink() }}" target="_blank" rel="noopener noreferrer" aria-label="Tanya via WhatsApp" class="fixed bottom-6 right-6 z-50 flex items-center gap-2.5 px-5 py-3.5 rounded-full bg-status-selesai hover:bg-green-700 text-surface-card font-label text-label-md shadow-xl transition-colors">
    <span class="material-symbols-outlined">chat</span>
    <span>Tanya WhatsApp</span>
  </a>

  <script>
    const CHECKOUT_SUBTOTAL = {{ (int) $subtotal }};

    function formatRp(num) {
      return 'Rp ' + num.toLocaleString('id-ID');
    }

    function setFieldError(inputId, errorId) {
      const input = document.getElementById(inputId);
      const err = document.getElementById(errorId);
      if (input) {
        input.classList.remove('border-outline-subtle', 'focus:border-primary-orange', 'focus:ring-primary-orange');
        input.classList.add('border-status-dibatalkan', 'ring-1', 'ring-status-dibatalkan');
      }
      if (err) err.classList.remove('hidden');
    }

    function clearFieldError(inputId, errorId) {
      const input = document.getElementById(inputId);
      const err = document.getElementById(errorId);
      if (input) {
        input.classList.remove('border-status-dibatalkan', 'ring-1', 'ring-status-dibatalkan');
        input.classList.add('border-outline-subtle', 'focus:border-primary-orange', 'focus:ring-primary-orange');
      }
      if (err) err.classList.add('hidden');
    }

    function updateDeliveryMode() {
      const mode = document.querySelector('input[name="delivery"]:checked').value;
      const pickupCard = document.getElementById('delivery-pickup-card');
      const shipCard = document.getElementById('delivery-ship-card');
      const shippingDetails = document.getElementById('shipping-details-section');

      if (mode === 'pickup') {
        pickupCard.classList.add('border-2', 'border-primary-orange', 'bg-light-orange-tint');
        pickupCard.classList.remove('border', 'border-outline-subtle', 'bg-surface-card');
        shipCard.classList.remove('border-2', 'border-primary-orange', 'bg-light-orange-tint');
        shipCard.classList.add('border', 'border-outline-subtle', 'bg-surface-card');
        shippingDetails.classList.add('hidden');
        clearFieldError('input-address', 'error-address');
      } else {
        shipCard.classList.add('border-2', 'border-primary-orange', 'bg-light-orange-tint');
        shipCard.classList.remove('border', 'border-outline-subtle', 'bg-surface-card');
        pickupCard.classList.remove('border-2', 'border-primary-orange', 'bg-light-orange-tint');
        pickupCard.classList.add('border', 'border-outline-subtle', 'bg-surface-card');
        shippingDetails.classList.remove('hidden');
      }
      updatePaymentOptions();
      renderSummary();
    }

    function updateCourier() {
      document.querySelectorAll('[data-courier-card]').forEach(card => {
        const input = card.querySelector('input[name="courier"]');
        if (input.checked) {
          card.classList.add('border-2', 'border-primary-orange', 'bg-light-orange-tint');
          card.classList.remove('border', 'border-outline-subtle', 'bg-surface-card');
        } else {
          card.classList.remove('border-2', 'border-primary-orange', 'bg-light-orange-tint');
          card.classList.add('border', 'border-outline-subtle', 'bg-surface-card');
        }
      });
      updatePaymentOptions();
      renderSummary();
    }

    // Bayar di Toko hanya untuk ambil di toko, Bayar Saat Kurir Datang hanya untuk Kurir Toko.
    function updatePaymentOptions() {
      const mode = document.querySelector('input[name="delivery"]:checked').value;
      const pengiriman = mode === 'pickup' ? 'ambil_toko' : document.querySelector('input[name="courier"]:checked').value;

      document.querySelectorAll('[data-khusus]').forEach(card => {
        const input = card.querySelector('input[name="metode_pembayaran"]');
        const tersedia = card.dataset.khusus === pengiriman;
        card.classList.toggle('hidden', !tersedia);
        input.disabled = !tersedia;
        if (!tersedia && input.checked) {
          document.querySelector('input[name="metode_pembayaran"][value="QRIS"]').checked = true;
        }
      });
      updatePaymentCard();
    }

    function updatePaymentCard() {
      document.querySelectorAll('[data-payment-card]').forEach(card => {
        const input = card.querySelector('input[name="metode_pembayaran"]');
        if (input.checked) {
          card.classList.add('border-2', 'border-primary-orange', 'bg-light-orange-tint');
          card.classList.remove('border', 'border-outline-subtle', 'bg-surface-card');
        } else {
          card.classList.remove('border-2', 'border-primary-orange', 'bg-light-orange-tint');
          card.classList.add('border', 'border-outline-subtle', 'bg-surface-card');
        }
      });

      const bayarLangsung = document.querySelector('input[name="metode_pembayaran"]:checked').closest('[data-khusus]');
      document.getElementById('checkout-submit').textContent = bayarLangsung ? 'Buat Pesanan' : 'Bayar Sekarang';
    }

    function renderSummary() {
      const deliveryMode = document.querySelector('input[name="delivery"]:checked').value;
      const courierInput = document.querySelector('input[name="courier"]:checked');
      const shippingFee = deliveryMode === 'pickup' ? 0 : parseInt(courierInput.dataset.fee, 10);
      const shippingName = deliveryMode === 'pickup' ? 'Ambil di Toko' : courierInput.dataset.label;

      document.getElementById('checkout-shipping-label').textContent = deliveryMode === 'pickup'
        ? 'Ambil di Toko'
        : 'Ongkos Kirim (' + shippingName + ')';
      document.getElementById('checkout-shipping-fee').textContent = shippingFee === 0 ? 'Gratis' : formatRp(shippingFee);
      document.getElementById('checkout-total').textContent = formatRp(CHECKOUT_SUBTOTAL + shippingFee);
    }

    function validateCheckoutForm() {
      const waInput = document.getElementById('input-wa');
      const addrInput = document.getElementById('input-address');
      const deliveryMode = document.querySelector('input[name="delivery"]:checked').value;
      let firstInvalid = null;

      if (!waInput.value.trim()) {
        setFieldError('input-wa', 'error-wa');
        firstInvalid = waInput;
      } else {
        clearFieldError('input-wa', 'error-wa');
      }

      if (deliveryMode === 'ship') {
        if (!addrInput.value.trim()) {
          setFieldError('input-address', 'error-address');
          if (!firstInvalid) firstInvalid = addrInput;
        } else {
          clearFieldError('input-address', 'error-address');
        }
      }

      if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstInvalid.focus();
        return false;
      }

      return true;
    }

    document.addEventListener('DOMContentLoaded', () => {
      updateDeliveryMode();
      updateCourier();
    });
  </script>
</body>
</html>