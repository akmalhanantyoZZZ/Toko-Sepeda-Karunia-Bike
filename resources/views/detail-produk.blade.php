@extends('layouts.app')

@section('title', $product->nama_produk . ' — Karunia Bike Purwokerto')

@section('content')
  @php
    $kategoriLabels = [
      'mtb' => 'MTB',
      'road_bike' => 'Road Bike',
      'folding_bike' => 'Sepeda Lipat',
      'sepeda_tidak_utuh' => 'Sepeda Tidak Utuh',
      'aksesoris' => 'Aksesoris',
      'helm' => 'Helm',
      'lampu' => 'Lampu',
      'sparepart' => 'Sparepart',
    ];

    $labelKat = $kategoriLabels[$product->kategori] ?? ucfirst($product->kategori);
    $backUrl = $isAksesori ? url('/aksesori') : url('/beli-sepeda');
    $backLabel = $isAksesori ? 'Kembali ke Katalog Aksesori' : 'Kembali ke Katalog Sepeda';

    $gallery = $product->images->sortByDesc('is_primary')->pluck('image_path')->values();
    if ($gallery->isEmpty() && $product->gambar) {
        $gallery = collect([$product->gambar]);
    }
  @endphp

  <div class="max-w-7xl w-full mx-auto px-10 py-10">
    <!-- Tombol Kembali -->
    <div class="mb-6">
      <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>{{ $backLabel }}</span>
      </a>
    </div>

    <!-- Notifikasi Berhasil Tambah Keranjang -->
    @if (session('success'))
      <div class="mb-6 p-4 rounded-xl bg-status-selesai/10 border border-status-selesai/30 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 text-charcoal">
          <span class="material-symbols-outlined text-status-selesai text-2xl">check_circle</span>
          <p class="font-label text-label-md">{{ session('success') }}</p>
        </div>
        <a href="{{ url('/keranjang') }}" class="px-4 py-2 rounded-full bg-status-selesai text-surface-card font-label text-label-sm hover:opacity-90 transition-opacity shrink-0">
          Lihat Keranjang
        </a>
      </div>
    @endif

    <!-- Detail Utama Produk -->
    <div class="bg-surface-card rounded-xl border border-border-orange-subtle shadow-sm p-8 grid grid-cols-12 gap-10 items-start">
      <!-- Kolom Kiri: Galeri Foto -->
      <div class="col-span-6 space-y-4">
        <div class="rounded-xl overflow-hidden border border-border-orange-subtle bg-surface-warm">
          @if ($gallery->isNotEmpty())
            <img id="main-product-image" src="{{ asset('storage/' . $gallery->first()) }}" alt="{{ $product->nama_produk }}" class="w-full h-[420px] object-cover">
          @else
            <div class="w-full h-[420px] flex flex-col items-center justify-center text-primary-orange gap-2">
              <span class="material-symbols-outlined text-6xl">{{ $isAksesori ? 'sports_motorsports' : 'pedal_bike' }}</span>
              <span class="font-label text-label-sm text-text-secondary">Foto produk belum tersedia</span>
            </div>
          @endif
        </div>

        @if ($gallery->count() > 1)
          <div class="grid grid-cols-5 gap-3">
            @foreach ($gallery as $idx => $path)
              <button type="button" onclick="changeMainImage('{{ asset('storage/' . $path) }}', this)" class="thumb-btn rounded-lg overflow-hidden border-2 {{ $idx === 0 ? 'border-primary-orange' : 'border-border-orange-subtle' }} bg-surface-warm h-20 focus:outline-none">
                <img src="{{ asset('storage/' . $path) }}" alt="Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
              </button>
            @endforeach
          </div>
        @endif
      </div>

      <!-- Kolom Kanan: Informasi & Aksi Beli -->
      <div class="col-span-6 flex flex-col">
        <div class="flex flex-wrap items-center gap-2 mb-3">
          <span class="px-3 py-1 rounded-full bg-soft-orange-bg border border-border-orange-subtle text-primary-orange font-label text-label-sm">
            {{ $labelKat }}
          </span>
          @if ($product->stok > 0)
            <span class="px-3 py-1 rounded-full bg-status-selesai/10 text-status-selesai font-label text-label-sm">
              Stok Tersedia: {{ $product->stok }} unit
            </span>
          @else
            <span class="px-3 py-1 rounded-full bg-status-dibatalkan/10 text-status-dibatalkan font-label text-label-sm">
              Stok Habis
            </span>
          @endif
          @if ($product->is_sewa)
            <span class="px-3 py-1 rounded-full bg-amber-highlight text-primary-30 font-label text-label-sm">
              Bisa Disewa (Rp {{ number_format($product->harga_sewa_per_hari, 0, ',', '.') }}/hari)
            </span>
          @endif
        </div>

        <h1 class="font-headline text-headline-lg text-charcoal mb-2">{{ $product->nama_produk }}</h1>

        <div class="flex items-center gap-4 text-body-md text-text-secondary mb-5">
          @if ($product->merek)
            <span>Merek: <strong class="text-charcoal">{{ $product->merek }}</strong></span>
            <span>&bull;</span>
          @endif
          <span>Berat: <strong class="text-charcoal">{{ number_format($product->berat_gram, 0, ',', '.') }} gram</strong></span>
        </div>

        <div class="p-5 rounded-xl bg-surface-warm border border-border-orange-subtle mb-6">
          <span class="font-label text-label-sm text-text-secondary block mb-1">Harga Satuan</span>
          <p class="font-display text-display-lg-mobile text-primary-orange tabular-nums">
            Rp {{ number_format($product->harga, 0, ',', '.') }}
          </p>
        </div>

        <!-- Form Tambah ke Keranjang -->
        @if ($product->stok > 0)
          <form action="{{ route('keranjang.tambah', $product) }}" method="POST" class="space-y-4 mb-6">
            @csrf
            <div class="flex items-center gap-4">
              <label for="qty" class="font-label text-label-md text-charcoal">Jumlah Beli:</label>
              <input id="qty" name="qty" type="number" value="1" min="1" max="{{ $product->stok }}" class="w-24 rounded-md border border-border-orange-subtle bg-surface-warm px-3 py-2 font-label text-label-md text-charcoal focus:border-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-text-secondary">Maks. {{ $product->stok }} unit</span>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-1">
              <button type="submit" class="flex-1 py-3.5 px-6 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
                <span class="material-symbols-outlined text-xl">add_shopping_cart</span>
                <span>Tambah ke Keranjang</span>
              </button>

              @if ($product->is_sewa && $product->stok_sewa > 0)
                <a href="{{ url('/sewa-sepeda') }}" class="py-3.5 px-6 rounded-full border border-primary-orange text-primary-orange hover:bg-soft-orange-bg font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                  <span class="material-symbols-outlined text-xl">calendar_month</span>
                  <span>Sewa Unit Ini</span>
                </a>
              @endif
            </div>
          </form>
        @else
          <div class="p-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 text-status-dibatalkan font-label text-label-md mb-6">
            Maaf, stok unit ini sedang kosong. Silakan cek kembali beberapa saat lagi.
          </div>
        @endif

        <!-- Deskripsi & Spesifikasi -->
        <div class="border-t border-border-orange-subtle pt-6 space-y-5">
          <div>
            <h2 class="font-title text-title-md text-charcoal mb-2">Deskripsi Produk</h2>
            <p class="font-body text-body-md text-text-secondary leading-relaxed">
              {!! nl2br(e($product->deskripsi ?? 'Produk resmi berkualitas dari Karunia Bike Purwokerto.')) !!}
            </p>
          </div>

          @if ($product->spesifikasi)
            <div class="pt-4 border-t border-border-orange-subtle">
              <h2 class="font-title text-title-md text-charcoal mb-2">Spesifikasi Teknis</h2>
              <div class="p-4 rounded-lg bg-surface-warm border border-border-orange-subtle font-body text-body-md text-charcoal leading-relaxed">
                {!! nl2br(e($product->spesifikasi)) !!}
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Produk Serupa -->
    @if ($relatedProducts->isNotEmpty())
      <section class="mt-12">
        <h2 class="font-headline text-headline-md text-charcoal mb-5">Produk Serupa Lainnya</h2>
        <div class="grid grid-cols-3 gap-6 items-stretch">
          @foreach ($relatedProducts as $item)
            @php
              $relImg = $item->primaryImage?->image_path ?? $item->gambar;
              $relKat = $kategoriLabels[$item->kategori] ?? ucfirst($item->kategori);
            @endphp
            <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
              @if ($relImg)
                <img src="{{ asset('storage/' . $relImg) }}" alt="{{ $item->nama_produk }}" class="w-full h-44 object-cover rounded-lg bg-surface-warm mb-4">
              @else
                <div class="w-full h-44 rounded-lg bg-soft-orange-bg flex items-center justify-center text-primary-orange mb-4">
                  <span class="material-symbols-outlined text-4xl">{{ $isAksesori ? 'sports_motorsports' : 'pedal_bike' }}</span>
                </div>
              @endif
              <span class="font-label text-label-sm text-primary-orange">{{ $relKat }}</span>
              <h3 class="font-title text-title-md text-charcoal mt-1">{{ $item->nama_produk }}</h3>
              <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto pt-3 mb-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
              <a href="{{ route('produk.detail', $item) }}" class="w-full py-2.5 px-4 rounded-full border border-primary-orange text-primary-orange hover:bg-primary-orange hover:text-surface-card font-label text-label-md text-center transition-colors">
                Lihat Detail
              </a>
            </article>
          @endforeach
        </div>
      </section>
    @endif
  </div>

  <script>
    function changeMainImage(src, btn) {
      const mainImg = document.getElementById('main-product-image');
      if (mainImg) mainImg.src = src;
      document.querySelectorAll('.thumb-btn').forEach(el => {
        el.classList.remove('border-primary-orange');
        el.classList.add('border-border-orange-subtle');
      });
      btn.classList.remove('border-border-orange-subtle');
      btn.classList.add('border-primary-orange');
    }
  </script>
@endsection