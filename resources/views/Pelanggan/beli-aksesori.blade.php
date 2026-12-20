@extends('layouts.app')

@section('title', 'Beli Aksesori & Sparepart — Karunia Bike Purwokerto')

@section('content')
  @php
    $accessories = $accessories ?? collect();
    $brands = $brands ?? collect();
    $kategoriLabels = \App\Models\Product::KATEGORI_AKSESORI;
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
        <span class="inline-block px-3 py-1 mb-2 rounded-full bg-light-orange-tint text-primary-orange font-label text-label-sm">Perlengkapan Resmi &amp; Bergaransi</span>
        <h1 class="font-headline text-headline-lg text-charcoal">Katalog Aksesori Sepeda</h1>
        <p class="font-body text-body-lg text-text-secondary mt-1">Perlengkapan berkendara aman dan nyaman untuk pesepeda Purwokerto</p>
      </div>
      <div class="flex items-center gap-3">
        <label for="sort-acc" class="font-label text-label-md text-text-secondary">Urutkan:</label>
        <select id="sort-acc" class="rounded-md border border-border-orange-subtle bg-surface-card px-4 py-2 font-body text-body-md text-charcoal focus:border-primary-orange focus:ring-primary-orange">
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
      <!-- Filter Sidebar -->
      <aside id="filter-katalog" class="hidden lg:block lg:col-span-3 bg-surface-card rounded-xl border border-border-orange-subtle p-6 shadow-sm space-y-6">
        <div>
          <h2 class="font-title text-title-md text-charcoal mb-3">Kategori Aksesori</h2>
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
          <button type="button" onclick="applyAccFilters()" class="w-full py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
            Terapkan Filter
          </button>
          <button type="button" onclick="resetAccFilters()" class="w-full py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-surface-warm text-text-secondary hover:text-charcoal font-label text-label-sm transition-colors">
            Reset Filter
          </button>
        </div>
      </aside>

      <!-- Product Grid -->
      <section class="lg:col-span-9">
        <div class="flex items-center justify-between mb-4">
          <p id="filter-count" class="font-body text-body-md text-text-secondary">Menampilkan <span class="font-semibold text-charcoal">{{ $accessories->count() }}</span> produk</p>
        </div>

        <div id="acc-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch {{ $accessories->isEmpty() ? 'hidden' : '' }}">
          @foreach ($accessories as $index => $item)
            @php
              $imgPath = $item->primaryImage?->image_path ?? $item->gambar;
              $labelKat = $kategoriLabels[$item->kategori] ?? ucfirst($item->kategori);
            @endphp
            <article data-category="{{ $labelKat }}" data-brand="{{ $item->merek ?? '' }}" data-price="{{ $item->harga }}" data-order="{{ $index + 1 }}" class="acc-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
              @if ($imgPath)
                <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $item->nama_produk }}" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
              @else
                <div class="w-full h-48 rounded-lg bg-soft-orange-bg flex items-center justify-center text-primary-orange mb-4">
                  <span class="material-symbols-outlined text-5xl">sports_motorsports</span>
                </div>
              @endif
              <span class="font-label text-label-sm text-text-secondary">
                {{ $labelKat }} &bull; {{ $item->stok > 0 ? 'Ready Stock (' . $item->stok . ')' : 'Stok Habis' }}
              </span>
              <h3 class="font-title text-title-lg text-charcoal mt-1">{{ $item->nama_produk }}</h3>
              <p class="font-body text-body-md text-text-secondary mt-1 mb-4 line-clamp-2">{{ $item->deskripsi ?? 'Perlengkapan bersepeda berkualitas dari Karunia Bike Purwokerto.' }}</p>
              <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
              <a href="{{ route('produk.detail', $item) }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-base">shopping_bag</span>
                <span>Beli Sekarang</span>
              </a>
            </article>
          @endforeach
        </div>

        <!-- Empty State -->
        <div id="filter-empty" class="{{ $accessories->isEmpty() ? '' : 'hidden' }} bg-surface-card rounded-xl border border-border-orange-subtle p-10 text-center">
          <span class="material-symbols-outlined text-4xl text-primary-orange mb-2 block">search_off</span>
          <h3 class="font-title text-title-lg text-charcoal mb-1">Tidak ada aksesori yang ditemukan</h3>
          <p class="font-body text-body-md text-text-secondary mb-5">Coba ubah filter pencarian atau tambahkan produk aksesori di panel admin.</p>
          <button type="button" onclick="resetAccFilters()" class="px-6 py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
            Reset Filter
          </button>
        </div>

        @include('partials.halaman-katalog', ['kartu' => '#acc-grid .acc-card'])
      </section>
    </div>
  </div>

  <script>
    function applyAccFilters() {
      const selectedCats = Array.from(document.querySelectorAll('[data-filter-category]:checked')).map(el => el.value);
      const selectedBrands = Array.from(document.querySelectorAll('[data-filter-brand]:checked')).map(el => el.value);
      const minVal = parseInt(document.getElementById('filter-min-price').value, 10);
      const maxVal = parseInt(document.getElementById('filter-max-price').value, 10);
      const cards = Array.from(document.querySelectorAll('#acc-grid .acc-card'));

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

      document.getElementById('filter-count').innerHTML = 'Menampilkan <span class="font-semibold text-charcoal">' + visibleCount + '</span> produk';
      document.getElementById('filter-empty').classList.toggle('hidden', visibleCount > 0);
      document.getElementById('acc-grid').classList.toggle('hidden', visibleCount === 0);
      tampilkanHalaman(1);
    }

    function resetAccFilters() {
      document.querySelectorAll('[data-filter-category], [data-filter-brand]').forEach(el => { el.checked = false; });
      document.getElementById('filter-min-price').value = '';
      document.getElementById('filter-max-price').value = '';
      applyAccFilters();
    }

    document.getElementById('sort-acc').addEventListener('change', function () {
      const grid = document.getElementById('acc-grid');
      const cards = Array.from(grid.querySelectorAll('.acc-card'));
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