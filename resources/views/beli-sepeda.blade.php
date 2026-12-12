@extends('layouts.app')

@section('title', 'Beli Sepeda — Karunia Bike Purwokerto')

@section('content')
  <div class="max-w-7xl w-full mx-auto px-10 py-10">
    <div class="mb-4">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <div class="flex items-end justify-between mb-8">
      <div>
        <h1 class="font-headline text-headline-lg text-charcoal">Katalog Sepeda</h1>
        <p class="font-body text-body-lg text-text-secondary mt-1">Klik &#34;Beli Sekarang&#34; untuk langsung memilih metode pembayaran di website kami.</p>
      </div>
      <div class="flex items-center gap-3">
        <label for="sort-bike" class="font-label text-label-md text-text-secondary">Urutkan:</label>
        <select id="sort-bike" class="rounded-md border border-border-orange-subtle bg-surface-card px-4 py-2 font-body text-body-md text-charcoal focus:border-primary-orange focus:ring-primary-orange">
          <option>Terbaru</option>
          <option>Harga Terendah</option>
          <option>Harga Tertinggi</option>
          <option>Terlaris</option>
        </select>
      </div>
    </div>

    <div class="grid grid-cols-12 gap-8 items-start">
      <!-- Filter Sidebar -->
      <aside class="col-span-3 bg-surface-card rounded-xl border border-border-orange-subtle p-6 shadow-sm space-y-6">
        <div>
          <h2 class="font-title text-title-md text-charcoal mb-3">Kategori</h2>
          <div class="space-y-2.5">
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="MTB" data-filter-category class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">MTB</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="Road Bike" data-filter-category class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">Road Bike</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="Sepeda Lipat" data-filter-category class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">Sepeda Lipat</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="Sepeda Anak" data-filter-category class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">Sepeda Anak</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="Listrik" data-filter-category class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">Listrik</span>
            </label>
          </div>
        </div>

        <div class="pt-5 border-t border-border-orange-subtle">
          <h2 class="font-title text-title-md text-charcoal mb-3">Rentang Harga</h2>
          <div class="grid grid-cols-2 gap-2">
            <input id="filter-min-price" type="number" min="0" placeholder="Min (Rp)" class="w-full rounded-md border border-border-orange-subtle bg-surface-warm px-3 py-2 text-body-md focus:border-primary-orange focus:ring-primary-orange">
            <input id="filter-max-price" type="number" min="0" placeholder="Maks (Rp)" class="w-full rounded-md border border-border-orange-subtle bg-surface-warm px-3 py-2 text-body-md focus:border-primary-orange focus:ring-primary-orange">
          </div>
        </div>

        <div class="pt-5 border-t border-border-orange-subtle">
          <h2 class="font-title text-title-md text-charcoal mb-3">Merek</h2>
          <div class="space-y-2.5">
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="Polygon" data-filter-brand class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">Polygon</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="United" data-filter-brand class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">United</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="Pacific" data-filter-brand class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">Pacific</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="checkbox" value="Thrill" data-filter-brand class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange">
              <span class="font-body text-body-md text-charcoal">Thrill</span>
            </label>
          </div>
        </div>

        <div class="space-y-2">
          <button type="button" onclick="applyBikeFilters()" class="w-full py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
            Terapkan Filter
          </button>
          <button type="button" onclick="resetBikeFilters()" class="w-full py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-surface-warm text-text-secondary hover:text-charcoal font-label text-label-sm transition-colors">
            Reset Filter
          </button>
        </div>
      </aside>

      <!-- Product Grid -->
      <section class="col-span-9">
        <div class="flex items-center justify-between mb-4">
          <p id="filter-count" class="font-body text-body-md text-text-secondary">Menampilkan <span class="font-semibold text-charcoal">6</span> sepeda</p>
        </div>

        <div id="bike-grid" class="grid grid-cols-3 gap-6 items-stretch">
          <article data-category="MTB" data-brand="Polygon" data-price="8450000" data-order="1" data-popular="2" class="bike-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDTZSdsgpf0Arc-U-R6jFYBvIyPrZoINFI_jIT2IWoaVKLasAKyY1qia6mDGk4GQysKsuwU834kQV68thCzS5kebAJB1e0rlxJai8AEfKlP7q7QzFE8arVWFgiwdMMxRtUCJQz9ZvDdmvtIdWzaFdp81ibGcNdFFNgGe1qUJxTODUMGoitx6KS64p8q19e-phPDoonW2swCCdiDFtxu74X5sC9QNUb6795haEEyvUhJFKinpBe5SktGMA" alt="Polygon Xtrada 7" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
            <span class="font-label text-label-sm text-text-secondary">MTB • Ready Stock</span>
            <h3 class="font-title text-title-lg text-charcoal mt-1">Polygon Xtrada 7</h3>
            <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Frame ALX Alloy, Shimano Deore 1x12 Speed, Fork Suntour XCR 120mm.</p>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 8.450.000</p>
            <a href="{{ url('/detail-sepeda') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
              <span class="material-symbols-outlined text-base">shopping_bag</span>
              <span>Beli Sekarang</span>
            </a>
          </article>

          <article data-category="Road Bike" data-brand="United" data-price="14200000" data-order="2" data-popular="4" class="bike-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDdKs_Xeqpi5Ib1jIVF-f2QxkpKGzWctRKXIe4BDk_qKH0OqIGecc8ly2jXNJMEDenl4Aa1WNkt4XOI45T9Od0CwOzuOSW8zVv0-j4ZOIau1tiRD3UcozmvNIE6AW-WeTNm3UXro8MkLutXI-TvobgpTJf0y4MuMMiQWac7kXrhqUnz8RhBF_oHqDjgHtYyIG-0lWj-9dipw31TQC7FvJvjbRR609JP_YLnyAAPEfXUfmrGA5Dqfgpmg-sE" alt="United Stratos S3" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
            <span class="font-label text-label-sm text-text-secondary">Road Bike • Ready Stock</span>
            <h3 class="font-title text-title-lg text-charcoal mt-1">United Stratos S3</h3>
            <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Frame Carbon Aero, Shimano 105 2x11 Speed, Rem Cakram Hidrolik.</p>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 14.200.000</p>
            <a href="{{ url('/detail-sepeda') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
              <span class="material-symbols-outlined text-base">shopping_bag</span>
              <span>Beli Sekarang</span>
            </a>
          </article>

          <article data-category="Sepeda Lipat" data-brand="Pacific" data-price="4650000" data-order="3" data-popular="1" class="bike-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrA9HnRg5xhrVdb1pnjR5FwznFvaxawueBPGo_FeA3ui9dFbW9PZrhdibgC408KYiJvVNhghX9yjZRQOBSUiQhcJtF1OSNKKuRFPY-00nsYETbSiqiI23L0S5tiX-6F97JiuRhpALdHpMj6NWw33HE5DpKssYUDBfVqqSaWAX44uXWuOp1drGiB6SRkAnXf2mUo-NaNzQmRp5pVIzhHXMpCq9RLaYokEVtvlmUu4gXNB8jt5UqOMnkadL4Fa-hg" alt="Pacific Noris Pro 20" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
            <span class="font-label text-label-sm text-text-secondary">Sepeda Lipat • Ready Stock</span>
            <h3 class="font-title text-title-lg text-charcoal mt-1">Pacific Noris Pro 20&#34;</h3>
            <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Alloy 6061 Folding Frame, Shimano Sora 9 Speed, Ringkas untuk Komuter.</p>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 4.650.000</p>
            <a href="{{ url('/detail-sepeda') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
              <span class="material-symbols-outlined text-base">shopping_bag</span>
              <span>Beli Sekarang</span>
            </a>
          </article>

          <article data-category="Listrik" data-brand="Polygon" data-price="15900000" data-order="4" data-popular="5" class="bike-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCg_7UEcL9NBy3lA9BL8UMF5T_vSPpgtfw7FJygn6Fdp0xhsLCzSzkttVmUVeMD6bxmoIhezCgXzCRD5Cp4qpYuG0c3jDCw5MRZPiQlVdU150ITsnab-XgyyNWWcAKFvHOvtds4ionDNDbhI0jwgMQ2nn0_K5uOVbGxoof7kZU8lN3D_AOmaJZoMpfLAnmQUErLmVO9KP_ZCfWfzBWR-u1V5ox8yGRrB5PrZDnqkOyWiAqLanGA" alt="Polygon Kalosi Lanes Evo" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
            <span class="font-label text-label-sm text-text-secondary">Listrik • Ready Stock</span>
            <h3 class="font-title text-title-lg text-charcoal mt-1">Polygon Kalosi Lanes Evo</h3>
            <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Motor Bafang 250W, baterai 36V 14Ah jarak tempuh hingga 80 km.</p>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 15.900.000</p>
            <a href="{{ url('/detail-sepeda') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
              <span class="material-symbols-outlined text-base">shopping_bag</span>
              <span>Beli Sekarang</span>
            </a>
          </article>

          <article data-category="Sepeda Anak" data-brand="Pacific" data-price="1650000" data-order="5" data-popular="3" class="bike-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCwH4Y2NWMgGWu_s0ZNPtg6XdCItKNHjr7xPfMSF2xjMuUGCoViy2xXLE0H_gQN74e4ewtRF5DmhPoVsPuOnpyRwWIzYMQTECmZlZIQNOqFIcx9HLV6fB4ohYV6_j4y6-VRcAiHjmiG3NhCMNBos0fYXJVbl6LijQoGopaPfZXiRifR0AFzRzRd4E8s34vf5JBB5PJANzHqpl1peWUwY6hteJcwc2eZwGfKrL6CRhk68-u0Ijm3Zbm1g6Q" alt="Pacific Crosser 18 Inch" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
            <span class="font-label text-label-sm text-text-secondary">Sepeda Anak • Ready Stock</span>
            <h3 class="font-title text-title-lg text-charcoal mt-1">Pacific Crosser 18 Inch</h3>
            <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Frame Hi-Ten Steel kokoh, roda bantu lepas-pasang, rem V-Brake.</p>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 1.650.000</p>
            <a href="{{ url('/detail-sepeda') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
              <span class="material-symbols-outlined text-base">shopping_bag</span>
              <span>Beli Sekarang</span>
            </a>
          </article>

          <article data-category="MTB" data-brand="Thrill" data-price="4350000" data-order="6" data-popular="6" class="bike-card bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 shadow-sm flex flex-col transition-colors">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDTZSdsgpf0Arc-U-R6jFYBvIyPrZoINFI_jIT2IWoaVKLasAKyY1qia6mDGk4GQysKsuwU834kQV68thCzS5kebAJB1e0rlxJai8AEfKlP7q7QzFE8arVWFgiwdMMxRtUCJQz9ZvDdmvtIdWzaFdp81ibGcNdFFNgGe1qUJxTODUMGoitx6KS64p8q19e-phPDoonW2swCCdiDFtxu74X5sC9QNUb6795haEEyvUhJFKinpBe5SktGMA" alt="Thrill Cleave 2.0" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
            <span class="font-label text-label-sm text-text-secondary">MTB • Ready Stock</span>
            <h3 class="font-title text-title-lg text-charcoal mt-1">Thrill Cleave 2.0 27.5&#34;</h3>
            <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Frame Alloy 6061, Shimano Tourney 3x8 Speed, suspensi 100mm.</p>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 4.350.000</p>
            <a href="{{ url('/detail-sepeda') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
              <span class="material-symbols-outlined text-base">shopping_bag</span>
              <span>Beli Sekarang</span>
            </a>
          </article>
        </div>

        <!-- Empty Filter State -->
        <div id="filter-empty" class="hidden bg-surface-card rounded-xl border border-border-orange-subtle p-10 text-center">
          <span class="material-symbols-outlined text-4xl text-primary-orange mb-2 block">search_off</span>
          <h3 class="font-title text-title-lg text-charcoal mb-1">Tidak ada sepeda yang cocok</h3>
          <p class="font-body text-body-md text-text-secondary mb-5">Coba ubah kategori, rentang harga, atau merek yang dipilih.</p>
          <button type="button" onclick="resetBikeFilters()" class="px-6 py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
            Reset Filter
          </button>
        </div>

        <!-- Pagination -->
        <nav class="mt-10 flex items-center justify-center gap-2" aria-label="Navigasi halaman">
          <button type="button" class="w-10 h-10 rounded-full border border-border-orange-subtle bg-surface-card text-text-secondary hover:border-primary-orange flex items-center justify-center">
            <span class="material-symbols-outlined">chevron_left</span>
          </button>
          <button type="button" class="w-10 h-10 rounded-full bg-primary-orange text-surface-card font-label text-label-md">1</button>
          <button type="button" class="w-10 h-10 rounded-full border border-border-orange-subtle bg-surface-card text-charcoal hover:border-primary-orange font-label text-label-md">2</button>
          <button type="button" class="w-10 h-10 rounded-full border border-border-orange-subtle bg-surface-card text-charcoal hover:border-primary-orange font-label text-label-md">3</button>
          <button type="button" class="w-10 h-10 rounded-full border border-border-orange-subtle bg-surface-card text-charcoal hover:border-primary-orange flex items-center justify-center">
            <span class="material-symbols-outlined">chevron_right</span>
          </button>
        </nav>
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
        card.classList.toggle('hidden', !visible);
        if (visible) visibleCount++;
      });

      document.getElementById('filter-count').innerHTML = 'Menampilkan <span class="font-semibold text-charcoal">' + visibleCount + '</span> sepeda';
      document.getElementById('filter-empty').classList.toggle('hidden', visibleCount > 0);
      document.getElementById('bike-grid').classList.toggle('hidden', visibleCount === 0);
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
        if (mode === 'Terlaris') return parseInt(a.dataset.popular, 10) - parseInt(b.dataset.popular, 10);
        return parseInt(a.dataset.order, 10) - parseInt(b.dataset.order, 10);
      });
      cards.forEach(card => grid.appendChild(card));
    });
  </script>
@endsection
