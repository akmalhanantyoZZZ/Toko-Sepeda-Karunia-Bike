@extends('layouts.admin')

@php
  $activeMenu = 'produk';
  $tampilkanProfil = false;
  $isEditMode = ! empty($product);
  $fotoDihapus = array_map('intval', (array) old('delete_images', []));
  $isActiveVal = (string) old('is_active', (int) ($product->is_active ?? 1));
  $isSewaVal = (bool) old('is_sewa', $product->is_sewa ?? false);
  $formAction = $isEditMode
      ? route('admin.produk.update', ['produk' => $product->id])
      : route('admin.produk.store');
@endphp

@section('title', $isEditMode ? 'Edit Produk' : 'Tambah Produk')
@section('header-title', $isEditMode ? 'Edit Produk' : 'Tambah Produk')
@section('back-url', route('admin.produk.index'))

@push('head')
  @include('partials.admin-tailwind')
@endpush

@section('header-actions')
  <a class="admin-button" href="{{ route('admin.produk.index') }}">Batal</a>
  <button class="admin-button admin-button--primary" type="submit" form="produkForm">Simpan</button>
@endsection

@section('content')
  <form id="produkForm" action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="flex w-full max-w-[960px] flex-col gap-6">
    @csrf
    @if ($isEditMode)
      @method('PUT')
    @endif

    @include('partials.admin-errors')

    <section class="admin-card space-y-5">
      <div>
        <h2 class="admin-card__title">Foto Produk (Multi-Upload)</h2>
        <p class="mt-1 text-sm text-muted">JPG, PNG, atau WEBP paling besar 2 MB per foto. Foto pertama menjadi gambar utama.</p>

        <div id="fotoPreviewContainer" class="mt-4 flex flex-wrap gap-4">
          @foreach ($product?->images?->sortByDesc('is_primary') ?? [] as $img)
            <div class="relative h-28 w-full sm:w-[215px]">
              <input class="peer sr-only" type="checkbox" id="hapus-foto-{{ $img->id }}" name="delete_images[]" value="{{ $img->id }}" aria-label="Hapus foto {{ $loop->iteration }}" @checked(in_array($img->id, $fotoDihapus, true))>
              <img src="{{ asset('storage/'.$img->image_path) }}" alt="Foto produk {{ $loop->iteration }}" class="h-full w-full rounded-2xl border-2 bg-soft object-cover peer-checked:opacity-30 {{ $img->is_primary ? 'border-primary' : 'border-line' }}">
              <span class="pointer-events-none absolute inset-0 hidden items-center justify-center text-sm font-semibold text-red-700 peer-checked:flex">Dihapus saat disimpan</span>
              <label for="hapus-foto-{{ $img->id }}" title="Hapus atau batal hapus foto" class="absolute right-2 top-2 grid h-8 w-8 cursor-pointer place-items-center rounded-full border border-line bg-white text-red-600 shadow hover:bg-red-50 peer-focus-visible:ring-2 peer-focus-visible:ring-primary">
                <span class="material-symbols-outlined !text-[18px]" aria-hidden="true">delete</span>
              </label>
            </div>
          @endforeach

          <label for="imagesInput" class="flex h-28 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl border-2 border-dashed border-line bg-[#FFFCF8] text-muted transition-colors focus-within:border-primary hover:border-primary sm:w-[215px]">
            <span class="material-symbols-outlined" aria-hidden="true">add_photo_alternate</span>
            <span class="text-xs font-semibold">Tambah Foto</span>
            <input id="imagesInput" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="sr-only">
          </label>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
          <label class="admin-label" for="nama_produk">Nama Produk <span class="text-primary">*</span></label>
          <input class="admin-input" id="nama_produk" name="nama_produk" type="text" maxlength="255" value="{{ old('nama_produk', $product->nama_produk ?? '') }}" placeholder="Contoh: Polygon Xtrada 7 2026" required>
        </div>
        <div>
          <label class="admin-label" for="kategori">Kategori <span class="text-primary">*</span></label>
          <select class="admin-input" id="kategori" name="kategori">
            @foreach (\App\Models\Product::KATEGORI_SEPEDA + \App\Models\Product::KATEGORI_AKSESORI as $slug => $label)
              <option value="{{ $slug }}" @selected(old('kategori', $product->kategori ?? 'road_bike') === $slug)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="admin-label" for="merek">Merek</label>
          <input class="admin-input" id="merek" name="merek" type="text" maxlength="100" value="{{ old('merek', $product->merek ?? '') }}" placeholder="Contoh: Polygon">
        </div>
      </div>

      <div>
        <label class="admin-label" for="deskripsi">Deskripsi</label>
        <textarea class="admin-input" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi lengkap produk...">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
      </div>

      <div>
        <label class="admin-label" for="spesifikasi">Spesifikasi</label>
        <textarea class="admin-input" id="spesifikasi" name="spesifikasi" rows="4" placeholder="Satu baris satu spesifikasi, contoh:&#10;Frame: ALX XC Sport Alloy&#10;Rem: Shimano MT201 Hydraulic">{{ old('spesifikasi', $product->spesifikasi ?? '') }}</textarea>
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
          <label class="admin-label" for="harga">Harga Jual (Rp) <span class="text-primary">*</span></label>
          <input class="admin-input" id="harga" name="harga" type="number" min="0" step="1" value="{{ old('harga', $product->harga ?? '') }}" required>
        </div>
        <div>
          <label class="admin-label" for="stok">Stok <span class="text-primary">*</span></label>
          <input class="admin-input" id="stok" name="stok" type="number" min="0" step="1" value="{{ old('stok', $product->stok ?? '') }}" required>
        </div>
        <div>
          <label class="admin-label" for="berat_gram">Berat (gram)</label>
          <input class="admin-input" id="berat_gram" name="berat_gram" type="number" min="0" step="1" value="{{ old('berat_gram', $product->berat_gram ?? 1000) }}">
        </div>
        <div>
          <label class="admin-label" for="is_active">Status</label>
          <select class="admin-input" id="is_active" name="is_active">
            <option value="1" @selected($isActiveVal === '1')>Aktif</option>
            <option value="0" @selected($isActiveVal === '0')>Nonaktif</option>
          </select>
        </div>
      </div>
    </section>

    <section class="admin-card admin-card--peach space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="admin-card__title">Pengaturan Unit Sewa Sepeda</h2>
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold">
          <input type="hidden" name="is_sewa" value="0">
          <input type="checkbox" name="is_sewa" value="1" @checked($isSewaVal) class="rounded border-line text-primary focus:ring-primary">
          <span>Tersedia untuk Disewa</span>
        </label>
      </div>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
          <label class="admin-label" for="harga_sewa_per_hari">Harga Sewa per Hari (Rp)</label>
          <input class="admin-input" id="harga_sewa_per_hari" name="harga_sewa_per_hari" type="number" min="0" step="1" value="{{ old('harga_sewa_per_hari', $product->harga_sewa_per_hari ?? '') }}">
        </div>
        <div>
          <label class="admin-label" for="stok_sewa">Jumlah Unit Sewa</label>
          <input class="admin-input" id="stok_sewa" name="stok_sewa" type="number" min="0" step="1" value="{{ old('stok_sewa', $product->stok_sewa ?? '') }}">
        </div>
      </div>
    </section>
  </form>
@endsection

@push('scripts')
  <script>
    const imagesInput = document.getElementById('imagesInput');
    const kotakTambahFoto = imagesInput.closest('label');

    imagesInput.addEventListener('change', () => {
      document.querySelectorAll('.dynamic-foto-preview').forEach(foto => foto.remove());

      Array.from(imagesInput.files).filter(file => file.type.startsWith('image/')).forEach(file => {
        const foto = document.createElement('img');
        foto.src = URL.createObjectURL(file);
        foto.alt = file.name;
        foto.className = 'dynamic-foto-preview h-28 w-full rounded-2xl border-2 border-line bg-soft object-cover sm:w-[215px]';
        kotakTambahFoto.before(foto);
      });
    });
  </script>
@endpush
