@extends('layouts.app')

@section('title', 'Beli Sepeda — Karunia Bike Purwokerto')

@section('content')
  @php
    $bikes = $bikes ?? collect();
    $brands = $brands ?? collect();
    $kategoriLabels = \App\Models\Product::KATEGORI_SEPEDA;
  @endphp

  <div class="max-w-7xl w-full mx-auto px-4 sm:px-10 py-10">
    <div class="mb-4">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
      <div>
        <h1 class="font-headline text-headline-lg text-charcoal">Katalog Sepeda</h1>
        <p class="font-body text-body-lg text-text-secondary mt-1">Klik &ldquo;Beli Sekarang&rdquo; untuk melihat spesifikasi lengkap dan memilih metode pembayaran.</p>
      </div>
      <div class="flex items-center gap-3">
        <label for="sort-bike" class="font-label text-label-md text-text-secondary">Urutkan:</label>
        <select id="sort-bike" class="rounded-md border border-border-orange-subtle bg-surface-card px-4 py-2 font-body text-body-md text-charcoal focus:border-primary-orange focus:ring-primary-orange">
          <option>Terbaru</option>
          <option>Harga Terendah</option>
          <option>Harga Tertinggi</option>
        </select>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-8 items-start">
      <button type="button" onclick="const filter = document.getElementById('filter-katalog'); filter.classList.toggle('hidden'); this.setAttribute('aria-expanded', !filter.classList.contains('hidden'))" aria-controls="filter-katalog" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center gap-2 py-2.5 rounded-full border border-border-orange-subtle bg-surface-card text-charcoal font-label text-label-md">
        <span class="material-symbols-outlined text-base" aria-hidden="true">tune</span>
        <span>Filter Produk</span>
      </button>
      <!-- BAGIAN YANG DIUBAH: Filter Sidebar Dinamis -->
      <aside id="filter-katalog" class="hidden lg:block lg:col-span-3 bg-surface-card rounded-xl border border-border-orange-subtle p-6 shadow-sm space-y-6">
        <div>
          <h2 class="font-title text-title-md text-charcoal mb-3">Kategori</h2>
          <div class="space-y-2.5">
            @foreach ($kategoriLabels as $label)
              <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" value="{{ $label }}" data-filter-category class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
                <span class="font-body text-body-md text-charcoal">{{ $label }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <div class="pt-5 border-t border-border-orange-subtle">
          <h2 class="font-title text-title-md text-charcoal mb-3">Rentang Harga</h2>
          <div class="grid grid-cols-2 gap-2">
            <input id="filter-min-price" type="number" min="0" placeholder="Min (Rp)" class="w-full rounded-md border border-border-orange-subtle bg-surface-warm px-3 py-2 text-body-md focus:border-primary-orange focus:ring-primary-orange">
            <input id="filter-max-price" type="number" min="0" placeholder="Maks (Rp)" class="w-full rounded-md border border-border-orange-subtle bg-surface-warm px-3 py-2 text-body-md focus:border-primary-orange focus:ring-primary-orange">
          </div>
        </div>

        @if ($brands->isNotEmpty())
          <div class="pt-5 border-t border-border-orange-subtle">
            <h2 class="font-title text-title-md text-charcoal mb-3">Merek</h2>
            <div class="space-y-2.5">
              @foreach ($brands as $brand)
                <label class="flex items-center gap-2.5 cursor-pointer">
                  <input type="checkbox" value="{{ $brand }}" data-filter-brand class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
                  <span class="font-body text-body-md text-charcoal">{{ $brand }}</span>
                </label>
              @endforeach
            </div>
          </div>
        @endif

        <div class="space-y-2">
          <button type="button" onclick="applyBikeFilters()" class="w-full py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
            Terapkan Filter
          </button>
          <button type="button" onclick="resetBikeFilters()" class="w-full py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-surface-warm text-text-secondary hover:text-charcoal font-label text-label-sm transition-colors">
            Reset Filter
          </button>
        </div>
      </aside>

      <!-- BAGIAN YANG DIUBAH: Product Grid Dinamis dari Database -->
      <section class="lg:col-span-9">
        <div class="flex items-center justify-between mb-4">
          <p id="filter-count" class="font-body text-body-md text-text-secondary">Menampilkan <span class="font-semibold text-charcoal">{{ $bikes->count() }}</span> sepeda</p>
        </div>

        <div id="bike-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch {{ $bikes->isEmpty() ? 'hidden' : '' }}">
          @foreach ($bikes as $index => $bike)
            @php
              $imgPath = $bike->primaryImage?->image_path ?? $bike->gambar;
              $labelKat = $kategoriLabels[$bike->kategori] ?? ucfirst($bike->kategori);
            @endphp
            <article data-category="{{ $labelKat }}" data-brand="{{ $bike->merek ?? '' }}" data-price="{{ $bike->harga }}" data-order="{{ $index + 1 }}" class="bike-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
              @if ($imgPath)
                <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $bike->nama_produk }}" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
              @else
                <div class="w-full h-48 rounded-lg bg-soft-orange-bg flex items-center justify-center text-primary-orange mb-4">
                  <span class="material-symbols-outlined text-5xl">pedal_bike</span>
                </div>
              @endif
              <span class="font-label text-label-sm text-text-secondary">
                {{ $labelKat }} • {{ $bike->stok > 0 ? 'Ready Stock (' . $bike->stok . ')' : 'Stok Habis' }}
              </span>
              <h3 class="font-title text-title-lg text-charcoal mt-1">{{ $bike->nama_produk }}</h3>
              <p class="font-body text-body-md text-text-secondary mt-1 mb-4 line-clamp-2">{{ $bike->deskripsi ?? 'Unit sepeda siap gowes dari Karunia Bike Purwokerto.' }}</p>
              <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp {{ number_format($bike->harga, 0, ',', '.') }}</p>
              <a href="{{ route('produk.detail', $bike) }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-base">shopping_bag</span>
                <span>Beli Sekarang</span>
              </a>
            </article>
          @endforeach
        </div>

        <!-- Empty Filter / Data State -->
        <div id="filter-empty" class="{{ $bikes->isEmpty() ? '' : 'hidden' }} bg-surface-card rounded-xl border border-border-orange-subtle p-10 text-center">
          <span class="material-symbols-outlined text-4xl text-primary-orange mb-2 block">search_off</span>
          <h3 class="font-title text-title-lg text-charcoal mb-1">Tidak ada sepeda yang ditemukan</h3>
          <p class="font-body text-body-md text-text-secondary mb-5">Coba ubah filter pencarian atau tambahkan produk sepeda di panel admin.</p>
          <button type="button" onclick="resetBikeFilters()" class="px-6 py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
            Reset Filter
          </button>
        </div>

        @include('partials.halaman-katalog', ['kartu' => '#bike-grid .bike-card'])
      </section>
    </div>
  </div>

  <script>
    function applyBikeFilters() {
      const selectedCats = Array.from(document.querySelectorAll('[data-filter-category]:checked')).map(el => el.value);
      const selectedBrands = Array.from(document.querySelectorAll('[data-filter-brand]:checked')).map(el => el.value);
      const minVal = parseInt(document.getElementById('filter-min-price').value, 10);
      const maxVal = parseInt(document.getElementById('filter-max-price').value, 10);
      const cards = Array.from(document.querySelectorAll('#bike-grid .bike-card'));

      let visibleCount = 0;
      cards.forEach(card => {
        const cat = card.dataset.category;
        const brand = card.dataset.brand;
        const price = parseInt(card.dataset.price, 10);

        const matchCat = selectedCats.length === 0 || selectedCats.includes(cat);
        const matchBrand = selectedBrands.length === 0 || selectedBrands.includes(brand);
        const matchMin = isNaN(minVal) || price >= minVal;
        const matchMax = isNaN(maxVal) || price <= maxVal;

        const visible = matchCat && matchBrand && matchMin && matchMax;
        card.toggleAttribute('data-tersaring', !visible);
        if (visible) visibleCount++;
      });

      document.getElementById('filter-count').innerHTML = 'Menampilkan <span class="font-semibold text-charcoal">' + visibleCount + '</span> sepeda';
      document.getElementById('filter-empty').classList.toggle('hidden', visibleCount > 0);
      document.getElementById('bike-grid').classList.toggle('hidden', visibleCount === 0);
      tampilkanHalaman(1);
    }

    function resetBikeFilters() {
      document.querySelectorAll('[data-filter-category], [data-filter-brand]').forEach(el => { el.checked = false; });
      document.getElementById('filter-min-price').value = '';
      document.getElementById('filter-max-price').value = '';
      applyBikeFilters();
    }

    document.getElementById('sort-bike').addEventListener('change', function () {
      const grid = document.getElementById('bike-grid');
      const cards = Array.from(grid.querySelectorAll('.bike-card'));
      const mode = this.value;
      cards.sort((a, b) => {
        if (mode === 'Harga Terendah') return parseInt(a.dataset.price, 10) - parseInt(b.dataset.price, 10);
        if (mode === 'Harga Tertinggi') return parseInt(b.dataset.price, 10) - parseInt(a.dataset.price, 10);
        return parseInt(a.dataset.order, 10) - parseInt(b.dataset.order, 10);
      });
      cards.forEach(card => grid.appendChild(card));
      tampilkanHalaman(1);
    });
  </script>
@endsection