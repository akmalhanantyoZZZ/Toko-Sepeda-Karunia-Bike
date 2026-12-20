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
    $katalogLabel = $isAksesori ? 'Beli Aksesori' : 'Beli Sepeda';
    $daftarSpesifikasi = $product->daftarSpesifikasi();
    $topikWa = $isAksesori ? 'ukuran & warna' : 'stok & ukuran';
    $pesanWa = rawurlencode('Halo Karunia Bike, saya mau tanya ' . $topikWa . ' untuk ' . $product->nama_produk . '.');

    $gallery = $product->images->sortByDesc('is_primary')->pluck('image_path')->values();
    if ($gallery->isEmpty() && $product->gambar) {
        $gallery = collect([$product->gambar]);
    }
  @endphp

  <div class="max-w-7xl w-full mx-auto px-4 sm:px-10 py-10">
    <!-- Tombol Kembali & Breadcrumb -->
    <div class="mb-4">
      <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <nav class="flex flex-wrap items-center gap-2 mb-6 font-body text-body-md" aria-label="Breadcrumb">
      <a href="{{ route('beranda') }}" class="text-text-secondary hover:text-primary-orange transition-colors">Beranda</a>
      <span class="material-symbols-outlined text-sm text-text-secondary" aria-hidden="true">chevron_right</span>
      <a href="{{ $backUrl }}" class="text-text-secondary hover:text-primary-orange transition-colors">{{ $katalogLabel }}</a>
      <span class="material-symbols-outlined text-sm text-text-secondary" aria-hidden="true">chevron_right</span>
      <span class="font-semibold text-charcoal" aria-current="page">{{ $product->nama_produk }}</span>
    </nav>

    <!-- Notifikasi Berhasil Tambah Keranjang -->
    @if (session('success'))
      <div id="notif-keranjang" role="status" class="mb-6 lg:mb-0 lg:fixed lg:bottom-6 lg:right-6 lg:z-50 flex flex-wrap sm:flex-nowrap items-center gap-4 p-5 rounded-xl bg-surface-card border border-border-orange-subtle shadow-sm lg:shadow-xl">
        <span class="w-10 h-10 rounded-full bg-status-selesai/15 text-status-selesai flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-xl" aria-hidden="true">check_circle</span>
        </span>
        <div class="flex-1 min-w-0">
          <p class="font-title text-title-md text-charcoal">{{ session('success') }}</p>
          <p class="font-body text-body-md text-text-secondary">Lanjutkan belanja atau buka keranjang Anda.</p>
        </div>
        <a href="{{ route('keranjang.index') }}" class="order-last sm:order-none w-full sm:w-auto px-4 py-2 text-center rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-sm transition-colors shrink-0">
          Lihat Keranjang
        </a>
        <button type="button" onclick="document.getElementById('notif-keranjang').remove()" aria-label="Tutup notifikasi" class="text-text-secondary hover:text-charcoal flex items-center shrink-0">
          <span class="material-symbols-outlined text-xl" aria-hidden="true">close</span>
        </button>
      </div>
    @endif

    @if (session('error'))
      <div class="mb-6 p-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 flex items-center gap-3 text-status-dibatalkan">
        <span class="material-symbols-outlined text-2xl" aria-hidden="true">error</span>
        <p class="font-label text-label-md">{{ session('error') }}</p>
      </div>
    @endif

    <!-- Detail Utama Produk -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
      <!-- Kolom Kiri: Galeri Foto -->
      <div class="space-y-4">
        <div class="rounded-lg overflow-hidden border border-border-orange-subtle bg-surface-card shadow-sm">
          @if ($gallery->isNotEmpty())
            <img id="main-product-image" src="{{ asset('storage/' . $gallery->first()) }}" alt="{{ $product->nama_produk }}" class="w-full h-[420px] object-cover">
          @else
            <div class="w-full h-[420px] flex flex-col items-center justify-center text-primary-orange gap-2">
              <span class="material-symbols-outlined text-6xl" aria-hidden="true">{{ $isAksesori ? 'sports_motorsports' : 'pedal_bike' }}</span>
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
      <div class="bg-surface-card rounded-lg border border-border-orange-subtle shadow-sm p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
          <span class="px-3 py-1 rounded-full bg-light-orange-tint text-primary-30 font-label text-label-sm">
            @if ($isAksesori)
              {{ $labelKat }}{{ $product->merek ? ' • ' . $product->merek : '' }}
            @else
              {{ $labelKat }}{{ $product->stok > 0 ? ' - Ready Stock' : '' }}
            @endif
          </span>
          @if ($product->stok > 0)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-status-selesai/15 text-charcoal font-label text-label-sm">
              <span class="w-2 h-2 rounded-full bg-status-selesai"></span>
              {{ $isAksesori ? 'Tersedia (' . $product->stok . ' pcs)' : 'Stok Tersedia (' . $product->stok . ' unit)' }}
            </span>
          @else
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-status-dibatalkan/10 text-status-dibatalkan font-label text-label-sm">
              <span class="w-2 h-2 rounded-full bg-status-dibatalkan"></span>
              Stok Habis
            </span>
          @endif
        </div>

        <h1 class="font-headline text-headline-lg text-charcoal mb-2">{{ $product->nama_produk }}</h1>
        <p class="font-headline text-headline-md text-primary-orange tabular-nums">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
        <p class="font-body text-body-lg text-text-secondary mt-5">
          {!! nl2br(e($product->deskripsi ?? 'Produk resmi berkualitas dari Karunia Bike Purwokerto.')) !!}
        </p>

        <!-- Form Pembelian -->
        @if ($product->stok > 0)
          <form action="{{ route('keranjang.tambah', $product) }}" method="POST" class="mt-6 space-y-6">
            @csrf
            <div class="flex items-center gap-4">
              <label for="qty" class="font-label text-label-md text-charcoal">Jumlah:</label>
              <div class="inline-flex items-center rounded-md border border-border-orange-subtle bg-surface-warm">
                <button id="qty-kurang" type="button" onclick="ubahJumlah(-1)" aria-label="Kurangi jumlah" class="w-10 h-10 flex items-center justify-center text-charcoal hover:text-primary-orange disabled:opacity-40 disabled:pointer-events-none transition-colors">
                  <span class="material-symbols-outlined text-base" aria-hidden="true">remove</span>
                </button>
                <input id="qty" name="qty" type="text" inputmode="numeric" value="1" data-max="{{ $product->stok }}" autocomplete="off" class="w-12 h-10 p-0 border-0 bg-transparent text-center font-label text-label-lg text-charcoal focus:ring-1 focus:ring-primary-orange rounded">
                <button id="qty-tambah" type="button" onclick="ubahJumlah(1)" aria-label="Tambah jumlah" class="w-10 h-10 flex items-center justify-center text-charcoal hover:text-primary-orange disabled:opacity-40 disabled:pointer-events-none transition-colors">
                  <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                </button>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <button type="submit" name="aksi" value="beli" class="py-[15px] px-6 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg inline-flex items-center justify-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">shopping_bag</span>
                <span>Beli Sekarang</span>
              </button>
              <button type="submit" name="aksi" value="keranjang" class="py-3.5 px-4 rounded-full border border-primary-orange text-primary-orange hover:bg-soft-orange-bg font-label text-label-lg inline-flex items-center justify-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">add_shopping_cart</span>
                <span>Tambah ke Keranjang</span>
              </button>
            </div>
          </form>
        @else
          <div class="mt-6 p-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 text-status-dibatalkan font-label text-label-md">
            Maaf, stok unit ini sedang kosong. Silakan cek kembali beberapa saat lagi.
          </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 mt-5 pb-4 border-b border-border-orange-subtle">
          <a href="https://wa.me/{{ $toko->nomorWaLink() }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 font-label text-label-md text-charcoal hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-2xl text-primary-orange" aria-hidden="true">chat</span>
            <span>Tanya via WhatsApp mengenai {{ $topikWa }}</span>
          </a>
          @if ($product->is_sewa && $product->stok_sewa > 0)
            <a href="{{ route('sewa.index') }}" class="inline-flex items-center gap-2 font-label text-label-md text-primary-orange hover:underline">
              <span class="material-symbols-outlined text-xl" aria-hidden="true">calendar_month</span>
              <span>Sewa Rp {{ number_format($product->harga_sewa_per_hari, 0, ',', '.') }}/hari</span>
            </a>
          @endif
        </div>

        <!-- Spesifikasi -->
        @if ($daftarSpesifikasi !== [])
          <div class="pt-8">
            <h2 class="font-title text-title-md text-charcoal mb-3">{{ $isAksesori ? 'Spesifikasi Aksesori' : 'Spesifikasi Utama' }}</h2>
            <table class="w-full font-body text-body-md text-left">
              <tbody class="divide-y divide-outline-subtle">
                @foreach ($daftarSpesifikasi as $spesifikasi)
                  <tr>
                    @if ($spesifikasi['label'] !== null)
                      <th scope="row" class="w-40 py-2.5 pr-4 align-top font-medium text-text-secondary">{{ $spesifikasi['label'] }}</th>
                      <td class="py-2.5 text-charcoal">{{ $spesifikasi['nilai'] }}</td>
                    @else
                      <td colspan="2" class="py-2.5 text-charcoal">{{ $spesifikasi['nilai'] }}</td>
                    @endif
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <!-- Produk Serupa -->
    @if ($relatedProducts->isNotEmpty())
      <section class="mt-12">
        <h2 class="font-headline text-headline-md text-charcoal mb-5">Produk Serupa Lainnya</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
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
    const inputJumlah = document.getElementById('qty');

    function aturJumlah(nilai) {
      const maks = parseInt(inputJumlah.dataset.max, 10);
      const jumlah = Math.min(Math.max(parseInt(nilai, 10) || 1, 1), maks);
      inputJumlah.value = jumlah;
      document.getElementById('qty-kurang').disabled = jumlah <= 1;
      document.getElementById('qty-tambah').disabled = jumlah >= maks;
    }

    function ubahJumlah(selisih) {
      aturJumlah((parseInt(inputJumlah.value, 10) || 1) + selisih);
    }

    if (inputJumlah) {
      aturJumlah(inputJumlah.value);
      inputJumlah.addEventListener('change', () => aturJumlah(inputJumlah.value));
      inputJumlah.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
          event.preventDefault();
          aturJumlah(inputJumlah.value);
        }
      });
    }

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