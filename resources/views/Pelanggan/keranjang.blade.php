@extends('layouts.app')

@section('title', 'Keranjang Belanja — Karunia Bike Purwokerto')

@section('content')
  @php
    $totalItem = collect($cart)->sum('qty');
    $kategoriLabels = [
      'mtb' => 'Sepeda MTB',
      'road_bike' => 'Road Bike',
      'folding_bike' => 'Sepeda Lipat',
      'sepeda_anak' => 'Sepeda Anak',
      'sepeda_listrik' => 'Sepeda Listrik',
      'sepeda_tidak_utuh' => 'Sepeda Tidak Utuh',
      'aksesoris' => 'Aksesori',
      'helm' => 'Aksesori • Helm',
      'lampu' => 'Aksesori • Lampu',
      'gembok' => 'Aksesori • Gembok',
      'pompa' => 'Aksesori • Pompa',
      'sarung_tangan' => 'Aksesori • Sarung Tangan',
      'botol_minum' => 'Aksesori • Botol Minum',
      'sparepart' => 'Sparepart',
    ];
  @endphp

  <div class="max-w-7xl w-full mx-auto px-4 sm:px-10 py-10">
    <div class="mb-4">
      <a href="{{ url('/beli-sepeda') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <h1 class="font-headline text-headline-lg text-charcoal mb-8">Keranjang Belanja ({{ $totalItem }} Item)</h1>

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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <section class="lg:col-span-8 space-y-4">
        @forelse ($cart as $id => $item)
          @php
            $prod = $products[$id] ?? null;
            $hargaSatuan = $prod->harga ?? $item['harga'];
            $stokTersedia = $prod->stok ?? 99;
            $imgPath = $prod?->primaryImage?->image_path ?? $prod?->gambar ?? ($item['gambar'] ?? null);
            $keterangan = collect([$kategoriLabels[$prod?->kategori] ?? null, $prod?->merek])->filter()->implode(' • ');
          @endphp
          <article class="bg-surface-card rounded-lg border border-outline-subtle p-4 sm:p-6 shadow-sm flex flex-wrap sm:flex-nowrap items-center gap-4 sm:gap-6">
            @if ($imgPath)
              <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $item['nama_produk'] }}" class="w-28 h-24 rounded-md object-cover bg-surface-warm shrink-0">
            @else
              <div class="w-28 h-24 rounded-md bg-soft-orange-bg text-primary-orange flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-3xl" aria-hidden="true">pedal_bike</span>
              </div>
            @endif

            <div class="flex-1 min-w-0">
              @if ($keterangan !== '')
                <p class="font-label text-label-sm text-text-secondary">{{ $keterangan }}</p>
              @endif
              <h2 class="font-title text-title-lg text-charcoal">
                <a href="{{ route('produk.detail', $id) }}" class="hover:text-primary-orange transition-colors">{{ $item['nama_produk'] }}</a>
              </h2>
              <p class="font-title text-title-md text-light-primary tabular-nums mt-1">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</p>
            </div>

            <div class="flex items-center justify-between sm:justify-end gap-4 sm:gap-6 w-full sm:w-auto">
              <form action="{{ route('keranjang.update', $id) }}" method="POST" class="inline-flex items-center rounded-md border border-outline-subtle bg-surface-warm">
                @csrf
                @method('PATCH')
                <button type="submit" name="qty" value="{{ $item['qty'] - 1 }}" aria-label="{{ $item['qty'] > 1 ? 'Kurangi jumlah' : 'Hapus' }} {{ $item['nama_produk'] }}" class="w-9 h-9 flex items-center justify-center text-charcoal hover:text-primary-orange transition-colors">
                  <span class="material-symbols-outlined text-base" aria-hidden="true">remove</span>
                </button>
                <span class="w-10 text-center font-label text-label-md text-charcoal tabular-nums">{{ $item['qty'] }}</span>
                <button type="submit" name="qty" value="{{ $item['qty'] + 1 }}" aria-label="Tambah jumlah {{ $item['nama_produk'] }}" @disabled($item['qty'] >= $stokTersedia) @if ($item['qty'] >= $stokTersedia) title="Sudah mencapai stok yang tersedia" @endif class="w-9 h-9 flex items-center justify-center text-charcoal hover:text-primary-orange disabled:opacity-40 disabled:hover:text-charcoal transition-colors">
                  <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                </button>
              </form>

              <form action="{{ route('keranjang.hapus', $id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" title="Hapus" aria-label="Hapus {{ $item['nama_produk'] }} dari keranjang" class="w-10 h-10 rounded-md flex items-center justify-center text-text-secondary hover:text-status-dibatalkan hover:bg-status-dibatalkan/10 transition-colors">
                  <span class="material-symbols-outlined text-2xl" aria-hidden="true">delete</span>
                </button>
              </form>
            </div>
          </article>
        @empty
          <div class="bg-surface-card rounded-lg border border-outline-subtle p-12 text-center shadow-sm">
            <div class="w-16 h-16 rounded-full bg-light-orange-tint text-primary-orange flex items-center justify-center mx-auto mb-4">
              <span class="material-symbols-outlined text-3xl" aria-hidden="true">shopping_cart</span>
            </div>
            <h2 class="font-title text-title-lg text-charcoal mb-2">Keranjang belanja masih kosong</h2>
            <p class="font-body text-body-md text-text-secondary mb-6 max-w-md mx-auto">Yuk pilih sepeda atau aksesori favoritmu terlebih dahulu.</p>
            <div class="flex flex-wrap items-center justify-center gap-3">
              <a href="{{ url('/beli-sepeda') }}" class="px-6 py-3 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md transition-colors">
                Jelajahi Sepeda
              </a>
              <a href="{{ url('/aksesori') }}" class="px-6 py-3 rounded-full border border-border-orange-subtle bg-surface-card hover:border-primary-orange text-charcoal font-label text-label-md transition-colors">
                Lihat Aksesori
              </a>
            </div>
          </div>
        @endforelse
      </section>

      <aside class="lg:col-span-4 bg-surface-card rounded-lg border border-outline-subtle p-6 shadow-sm lg:sticky lg:top-28 space-y-4">
        <h2 class="font-title text-title-lg text-charcoal">Ringkasan Belanja</h2>

        <div class="space-y-3 font-body text-body-md text-text-secondary border-b border-outline-subtle pb-4">
          <div class="flex justify-between gap-4">
            <span>Total Harga ({{ $totalItem }} barang)</span>
            <span class="font-semibold text-charcoal tabular-nums">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
          </div>
          @if ($totalItem > 0)
            <div class="flex justify-between gap-4">
              <span>Estimasi Berat</span>
              <span class="font-semibold text-charcoal">{{ number_format($totalBeratGram / 1000, 1, ',', '.') }} kg</span>
            </div>
          @endif
          <div class="flex justify-between gap-4">
            <span>Estimasi Ongkir</span>
            @if ($totalItem > 0)
              <span class="font-semibold text-status-selesai">Dihitung di Checkout</span>
            @else
              <span class="font-semibold text-charcoal">-</span>
            @endif
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-x-4 pb-2">
          <span class="font-title text-title-md text-charcoal">Total Sementara</span>
          <span class="font-headline text-headline-md text-light-primary tabular-nums">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>

        @if ($totalItem > 0)
          <a href="{{ route('checkout.index') }}" class="block w-full py-3.5 px-6 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg text-center transition-colors">
            Lanjut ke Checkout
          </a>
        @else
          <button type="button" disabled class="block w-full py-3.5 px-6 rounded-md bg-outline-subtle text-charcoal font-label text-label-lg text-center cursor-not-allowed">
            Lanjut ke Checkout
          </button>
        @endif
      </aside>
    </div>
  </div>
@endsection