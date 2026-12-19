@extends('layouts.app')

@section('title', 'Keranjang Belanja — Karunia Bike Purwokerto')

@section('content')
  <div class="max-w-7xl w-full mx-auto px-10 py-10">
    <div class="mb-6">
      <a href="{{ url('/beli-sepeda') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Lanjut Belanja</span>
      </a>
    </div>

    <div class="mb-8">
      <h1 class="font-headline text-headline-lg text-charcoal">Keranjang Belanja</h1>
      <p class="font-body text-body-lg text-text-secondary mt-1">Atur jumlah unit pilihanmu sebelum melanjutkan ke halaman checkout.</p>
    </div>

    @if (session('success'))
      <div class="mb-6 p-4 rounded-xl bg-status-selesai/10 border border-status-selesai/30 flex items-center gap-3 text-charcoal">
        <span class="material-symbols-outlined text-status-selesai text-2xl">check_circle</span>
        <p class="font-label text-label-md">{{ session('success') }}</p>
      </div>
    @endif

    @if (session('error'))
      <div class="mb-6 p-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 flex items-center gap-3 text-status-dibatalkan">
        <span class="material-symbols-outlined text-2xl">error</span>
        <p class="font-label text-label-md">{{ session('error') }}</p>
      </div>
    @endif

    @if (empty($cart))
      <div class="bg-surface-card rounded-xl border border-border-orange-subtle p-12 text-center shadow-sm">
        <div class="w-16 h-16 rounded-full bg-soft-orange-bg text-primary-orange flex items-center justify-center mx-auto mb-4">
          <span class="material-symbols-outlined text-4xl">shopping_cart</span>
        </div>
        <h2 class="font-title text-title-lg text-charcoal mb-1">Keranjang belanjamu masih kosong</h2>
        <p class="font-body text-body-md text-text-secondary mb-6 max-w-md mx-auto">Pilih sepeda atau aksesori resmi di katalog kami untuk mulai berbelanja.</p>
        <div class="flex items-center justify-center gap-3">
          <a href="{{ url('/beli-sepeda') }}" class="px-6 py-3 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
            Jelajahi Sepeda
          </a>
          <a href="{{ url('/aksesori') }}" class="px-6 py-3 rounded-full border border-border-orange-subtle bg-surface-warm hover:border-primary-orange text-charcoal font-label text-label-md transition-colors">
            Lihat Aksesori
          </a>
        </div>
      </div>
    @else
      <div class="grid grid-cols-12 gap-8 items-start">
        <section class="col-span-8 space-y-4">
          @foreach ($cart as $id => $item)
            @php
              $prod = $products[$id] ?? null;
              $hargaSatuan = $prod->harga ?? $item['harga'];
              $stokTersedia = $prod->stok ?? 99;
              $imgPath = $prod?->primaryImage?->image_path ?? $prod?->gambar ?? ($item['gambar'] ?? null);
            @endphp
            <article class="bg-surface-card rounded-xl border border-border-orange-subtle p-5 shadow-sm flex items-center gap-5">
              @if ($imgPath)
                <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $item['nama_produk'] }}" class="w-24 h-24 rounded-lg object-cover bg-surface-warm shrink-0 border border-border-orange-subtle">
              @else
                <div class="w-24 h-24 rounded-lg bg-soft-orange-bg text-primary-orange flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-3xl">pedal_bike</span>
                </div>
              @endif

              <div class="flex-1 min-w-0">
                <h3 class="font-title text-title-md text-charcoal truncate">{{ $item['nama_produk'] }}</h3>
                <p class="font-body text-body-md text-primary-orange font-semibold tabular-nums mt-0.5">
                  Rp {{ number_format($hargaSatuan, 0, ',', '.') }} <span class="text-text-secondary font-normal">/ unit</span>
                </p>

                <div class="flex flex-wrap items-center gap-3 mt-3">
                  <form action="{{ route('keranjang.update', $id) }}" method="POST" class="inline-flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <label for="qty-{{ $id }}" class="font-label text-label-sm text-text-secondary">Qty:</label>
                    <input id="qty-{{ $id }}" type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $stokTersedia }}" class="w-20 rounded-md border border-border-orange-subtle bg-surface-warm px-2.5 py-1.5 font-label text-label-sm text-charcoal focus:border-primary-orange focus:ring-primary-orange">
                    <button type="submit" class="px-3 py-1.5 rounded-md border border-border-orange-subtle bg-surface-warm hover:border-primary-orange text-charcoal font-label text-label-sm transition-colors">
                      Ubah
                    </button>
                  </form>

                  <form action="{{ route('keranjang.hapus', $id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-status-dibatalkan hover:bg-status-dibatalkan/10 font-label text-label-sm transition-colors">
                      <span class="material-symbols-outlined text-base">delete</span>
                      <span>Hapus</span>
                    </button>
                  </form>
                </div>
              </div>

              <div class="text-right shrink-0">
                <span class="font-label text-label-sm text-text-secondary block">Subtotal</span>
                <span class="font-title text-title-md text-charcoal tabular-nums">
                  Rp {{ number_format($hargaSatuan * $item['qty'], 0, ',', '.') }}
                </span>
              </div>
            </article>
          @endforeach
        </section>

        <aside class="col-span-4 bg-surface-card rounded-xl border border-border-orange-subtle p-6 shadow-sm sticky top-28 space-y-5">
          <h2 class="font-title text-title-lg text-charcoal">Ringkasan Belanja</h2>

          <div class="space-y-2.5 text-body-md border-t border-b border-border-orange-subtle py-4">
            <div class="flex justify-between text-text-secondary">
              <span>Total Barang</span>
              <span class="font-semibold text-charcoal">{{ collect($cart)->sum('qty') }} unit</span>
            </div>
            <div class="flex justify-between text-text-secondary">
              <span>Estimasi Berat</span>
              <span class="font-semibold text-charcoal">{{ number_format($totalBeratGram / 1000, 1, ',', '.') }} kg</span>
            </div>
            <div class="flex justify-between items-center pt-2">
              <span class="font-title text-title-md text-charcoal">Subtotal</span>
              <span class="font-headline text-headline-md text-primary-orange tabular-nums">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
          </div>

          <a href="{{ route('checkout.index') }}" class="w-full py-3.5 px-6 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
            <span>Lanjut ke Checkout</span>
            <span class="material-symbols-outlined text-lg">arrow_forward</span>
          </a>
        </aside>
      </div>
    @endif
  </div>
@endsection