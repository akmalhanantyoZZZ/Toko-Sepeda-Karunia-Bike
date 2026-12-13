<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $product ? 'Edit Produk' : 'Tambah Produk' }} — Karunia Bike Purwokerto</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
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
            'status-selesai': '#16A34A',
            'status-dibatalkan': '#DC2626',
            'primary-30': '#783200',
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
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.15px', fontWeight: '700' }],
            'title-lg': ['20px', { lineHeight: '28px', fontWeight: '700' }],
            'title-md': ['18px', { lineHeight: '26px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', fontWeight: '400' }],
            'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
<body class="bg-surface-warm text-charcoal font-body min-h-screen flex">
  <aside class="w-64 shrink-0 bg-surface-card text-charcoal border-r border-border-orange-subtle min-h-screen flex flex-col justify-between p-5">
    <div>
      <div class="flex items-center gap-3 pb-5 mb-5 border-b border-border-orange-subtle">
        <div class="w-10 h-10 rounded-full bg-light-orange-tint flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-primary-orange text-xl">pedal_bike</span>
        </div>
        <div>
          <span class="font-title text-title-md text-charcoal block leading-tight">Karunia Bike</span>
          <span class="font-label text-label-sm text-primary-orange block">Admin Panel</span>
        </div>
      </div>
      <p class="px-3 mb-2 font-label text-label-sm text-text-secondary uppercase tracking-wider">Operasional</p>
      <nav class="space-y-1" aria-label="Menu Admin">
        <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">dashboard</span><span>Dashboard</span></a>
        <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-primary-orange text-surface-card font-label text-label-md shadow-sm"><span class="material-symbols-outlined text-xl">pedal_bike</span><span>Produk</span></a>
        <a href="{{ url('/admin/pesanan-beli') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">shopping_bag</span><span>Pesanan Beli</span></a>
        <a href="{{ url('/admin/pesanan-sewa') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">calendar_month</span><span>Pesanan Sewa</span></a>
        <a href="{{ url('/admin/servis') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">build</span><span>Servis</span></a>
        <a href="{{ url('/admin/pembayaran') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">payments</span><span>Pembayaran</span></a>
      </nav>
      <p class="px-3 mt-6 mb-2 font-label text-label-sm text-text-secondary uppercase tracking-wider">Sistem</p>
      <nav class="space-y-1" aria-label="Menu Sistem Admin">
        <a href="{{ url('/admin/pengaturan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">settings</span><span>Pengaturan</span></a>
      </nav>
    </div>
    <div class="pt-4 border-t border-border-orange-subtle">
      <a href="{{ url('/logout') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-status-dibatalkan hover:bg-status-dibatalkan/10 font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">logout</span><span>Keluar</span></a>
    </div>
  </aside>

  <form
    action="{{ $product ? route('admin.produk.update', $product->id) : route('admin.produk.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="flex-1 flex flex-col"
  >
    @csrf
    @if ($product)
      @method('PUT')
    @endif

    <header class="bg-surface-card border-b border-border-orange-subtle h-20 px-8 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <a href="{{ route('admin.produk.index') }}" class="w-9 h-9 rounded-full border border-border-orange-subtle bg-surface-warm hover:bg-soft-orange-bg flex items-center justify-center text-charcoal hover:text-primary-orange transition-colors">
          <span class="material-symbols-outlined text-lg">arrow_back</span>
        </a>
        <h1 class="font-headline text-headline-md text-charcoal">{{ $product ? 'Edit Produk' : 'Tambah Produk' }}</h1>
      </div>
      <div class="flex items-center gap-3">
        <a href="{{ route('admin.produk.index') }}" class="px-5 py-2.5 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg font-label text-label-md text-charcoal transition-colors">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md shadow-sm transition-colors">Simpan</button>
      </div>
    </header>

    <main class="flex-1 p-8 max-w-5xl space-y-6">
      @if ($errors->any())
        <div class="px-5 py-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 text-status-dibatalkan text-body-md">
          <p class="font-label text-label-md mb-1">Periksa kembali isian berikut:</p>
          <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <section class="bg-surface-card rounded-xl border border-border-orange-subtle p-6 shadow-sm space-y-5">
        <div>
          <h2 class="font-title text-title-lg text-charcoal">Foto Produk (Multi-Upload)</h2>
          <p class="text-body-md text-text-secondary">Format JPG, PNG, atau WEBP maksimal 2 MB per foto. Foto pertama menjadi gambar utama.</p>
        </div>

        <div class="grid grid-cols-4 gap-4" id="photo-grid">
          @if ($product && $product->images->isNotEmpty())
            @foreach ($product->images as $img)
              <div class="relative group existing-photo-card" id="existing-photo-{{ $img->id }}">
                <img src="{{ asset('storage/' . $img->image_path) }}" alt="Foto produk" class="w-full h-28 object-cover rounded-lg border-2 {{ $img->is_primary ? 'border-primary-orange' : 'border-border-orange-subtle' }}">
                <label class="absolute top-2 right-2 px-2 py-1 rounded-md bg-status-dibatalkan text-white font-label text-[11px] cursor-pointer shadow-sm">
                  <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="hidden" onchange="toggleDeletePhoto(this, 'existing-photo-{{ $img->id }}')">
                  <span>Hapus</span>
                </label>
              </div>
            @endforeach
          @endif

          <label id="upload-trigger" class="h-28 rounded-lg border-2 border-dashed border-border-orange-subtle bg-surface-warm/60 flex flex-col items-center justify-center text-text-secondary hover:border-primary-orange hover:text-primary-orange cursor-pointer transition-colors">
            <span class="material-symbols-outlined">add_photo_alternate</span>
            <span class="font-label text-label-sm mt-1">Pilih Foto</span>
            <input type="file" name="images[]" id="images-input" accept="image/jpeg,image/png,image/webp" multiple class="hidden" onchange="previewSelectedImages(this)">
          </label>
        </div>

        @php
          $selectedKategori = old('kategori', $product->kategori ?? 'mtb');
        @endphp

        <div class="grid grid-cols-3 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Nama Produk <span class="text-status-dibatalkan">*</span></span>
            <input type="text" name="nama_produk" required value="{{ old('nama_produk', $product->nama_produk ?? '') }}" placeholder="Contoh: Polygon Xtrada 7 2026" class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Kategori <span class="text-status-dibatalkan">*</span></span>
            <select name="kategori" id="kategori-select" onchange="toggleRentalSection()" class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
              <optgroup label="Sepeda">
                <option value="mtb" {{ $selectedKategori === 'mtb' ? 'selected' : '' }}>MTB</option>
                <option value="road_bike" {{ $selectedKategori === 'road_bike' ? 'selected' : '' }}>Road Bike</option>
                <option value="folding_bike" {{ $selectedKategori === 'folding_bike' ? 'selected' : '' }}>Sepeda Lipat</option>
                <option value="sepeda_tidak_utuh" {{ $selectedKategori === 'sepeda_tidak_utuh' ? 'selected' : '' }}>Sepeda Tidak Utuh</option>
              </optgroup>
              <optgroup label="Aksesori & Sparepart">
                <option value="sparepart" {{ $selectedKategori === 'sparepart' ? 'selected' : '' }}>Sparepart</option>
                <option value="aksesoris" {{ $selectedKategori === 'aksesoris' ? 'selected' : '' }}>Aksesori</option>
                <option value="helm" {{ $selectedKategori === 'helm' ? 'selected' : '' }}>Helm</option>
                <option value="lampu" {{ $selectedKategori === 'lampu' ? 'selected' : '' }}>Lampu</option>
              </optgroup>
            </select>
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Merek</span>
            <input type="text" name="merek" value="{{ old('merek', $product->merek ?? '') }}" placeholder="Contoh: Polygon / Pacific" class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
          </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Deskripsi</span>
          <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat produk..." class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Spesifikasi</span>
          <textarea name="spesifikasi" rows="2" placeholder="Frame, groupset, ukuran ban, dsb..." class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">{{ old('spesifikasi', $product->spesifikasi ?? '') }}</textarea>
        </label>

        <div class="grid grid-cols-4 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Harga Jual (Rp) <span class="text-status-dibatalkan">*</span></span>
            <input type="number" name="harga" min="0" required value="{{ old('harga', $product->harga ?? 0) }}" class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 tabular-nums focus:border-primary-orange focus:ring-primary-orange">
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Stok Jual <span class="text-status-dibatalkan">*</span></span>
            <input type="number" name="stok" min="0" required value="{{ old('stok', $product->stok ?? 0) }}" class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 tabular-nums focus:border-primary-orange focus:ring-primary-orange">
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Berat (gram)</span>
            <input type="number" name="berat_gram" min="0" value="{{ old('berat_gram', $product->berat_gram ?? 1000) }}" class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 tabular-nums focus:border-primary-orange focus:ring-primary-orange">
          </label>

          @php
            $isActive = (string) old('is_active', isset($product) ? (int) $product->is_active : 1);
          @endphp
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Status Katalog</span>
            <select name="is_active" class="rounded-md border border-border-orange-subtle bg-surface-warm/40 px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
              <option value="1" {{ $isActive === '1' ? 'selected' : '' }}>Aktif</option>
              <option value="0" {{ $isActive === '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
          </label>
        </div>
      </section>

      <section id="rental-section" class="bg-soft-orange-bg rounded-xl border border-border-orange-subtle p-6 space-y-4">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="font-title text-title-lg text-charcoal">Pengaturan Unit Sewa Sepeda</h2>
            <p class="text-body-md text-text-secondary">Aktifkan opsi di samping jika sepeda ini juga tersedia untuk disewakan.</p>
          </div>
          <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_sewa" value="1" {{ old('is_sewa', $product->is_sewa ?? false) ? 'checked' : '' }} class="w-5 h-5 rounded text-primary-orange border-border-orange-subtle focus:ring-primary-orange">
            <span class="font-label text-label-md text-charcoal">Tersedia untuk Disewa</span>
          </label>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-charcoal">Harga Sewa per Hari (Rp)</span>
            <input type="number" name="harga_sewa_per_hari" min="0" value="{{ old('harga_sewa_per_hari', $product->harga_sewa_per_hari ?? 0) }}" class="rounded-md border border-border-orange-subtle bg-surface-card px-4 py-2.5 tabular-nums focus:border-primary-orange focus:ring-primary-orange">
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-charcoal">Jumlah Unit Sewa</span>
            <input type="number" name="stok_sewa" min="0" value="{{ old('stok_sewa', $product->stok_sewa ?? 0) }}" class="rounded-md border border-border-orange-subtle bg-surface-card px-4 py-2.5 tabular-nums focus:border-primary-orange focus:ring-primary-orange">
          </label>
        </div>
      </section>
    </main>
  </form>

  <script>
    const kategoriSepeda = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh'];

    function toggleRentalSection() {
      const kat = document.getElementById('kategori-select').value;
      const rentalSection = document.getElementById('rental-section');
      rentalSection.classList.toggle('hidden', !kategoriSepeda.includes(kat));
    }

    function toggleDeletePhoto(checkbox, cardId) {
      const card = document.getElementById(cardId);
      const badge = checkbox.nextElementSibling;
      card.classList.toggle('opacity-40', checkbox.checked);
      badge.textContent = checkbox.checked ? 'Batal Hapus' : 'Hapus';
    }

    function previewSelectedImages(input) {
      document.querySelectorAll('.new-photo-preview').forEach(el => el.remove());
      const grid = document.getElementById('photo-grid');
      const trigger = document.getElementById('upload-trigger');

      Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
          const wrapper = document.createElement('div');
          wrapper.className = 'new-photo-preview relative';
          wrapper.innerHTML = `
            <img src="${e.target.result}" alt="Preview" class="w-full h-28 object-cover rounded-lg border border-primary-orange">
            <span class="absolute bottom-1.5 left-1.5 px-2 py-0.5 rounded bg-charcoal/75 text-white text-[10px] font-label">Baru</span>
          `;
          grid.insertBefore(wrapper, trigger);
        };
        reader.readAsDataURL(file);
      });
    }

    document.addEventListener('DOMContentLoaded', toggleRentalSection);
  </script>
</body>
</html>