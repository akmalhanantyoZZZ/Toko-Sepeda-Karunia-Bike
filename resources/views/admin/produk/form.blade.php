<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ !empty($product) ? 'Edit Produk' : 'Tambah Produk' }} - Karunia Bike Purwokerto</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #FFF8EE;
            --bg-surface: #FFFFFF;
            --bg-sidebar: #FFFFFF;
            --bg-warm-subtle: #FFF4E6;
            --border-warm: #EADBC8;
            --accent-terracotta: #C84B11;
            --accent-terracotta-hover: #A83D0C;
            --accent-tint: #FFEDD5;
            --text-primary: #1E293B;
            --text-muted: #64748B;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-primary);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .admin-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-warm);
            border-radius: 16px;
        }

        .nav-item-active {
            background-color: var(--accent-terracotta);
            color: #FFFFFF;
        }

        .nav-item-idle {
            color: #334155;
        }

        .nav-item-idle:hover {
            background-color: var(--bg-warm-subtle);
            color: var(--text-primary);
        }
    </style>
</head>
<body class="antialiased">
    @php
        $isDashboardActive = request()->routeIs('admin.dashboard');
        $isProdukActive = request()->routeIs('admin.produk.*');
        $isPesananBeliActive = request()->routeIs('admin.pesanan-beli.*');
        $isPesananSewaActive = request()->routeIs('admin.pesanan-sewa.*');

        $isEditMode = !empty($product);
        $namaVal = old('nama_produk', $product->nama_produk ?? '');
        $kategoriVal = old('kategori', $product->kategori ?? 'road_bike');
        $merekVal = old('merek', $product->merek ?? '');
        $deskripsiVal = old('deskripsi', $product->deskripsi ?? '');
        $spesifikasiVal = old('spesifikasi', $product->spesifikasi ?? '');
        $hargaVal = old('harga', $product->harga ?? '');
        $stokVal = old('stok', $product->stok ?? '');
        $beratVal = old('berat_gram', $product->berat_gram ?? 1000);
        $isActiveVal = (string) old('is_active', isset($product) ? ((int) ($product->is_active ?? 1)) : 1);
        $isSewaVal = (bool) old('is_sewa', $product->is_sewa ?? false);
        $hargaSewaVal = old('harga_sewa_per_hari', $product->harga_sewa_per_hari ?? '');
        $stokSewaVal = old('stok_sewa', $product->stok_sewa ?? '');

        $existingImages = collect($product->images ?? []);
        $formAction = $isEditMode
            ? route('admin.produk.update', ['produk' => $product->id])
            : route('admin.produk.store');
    @endphp

    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-[var(--bg-sidebar)] border-r border-[var(--border-warm)] flex flex-col justify-between">
            <div>
                <div class="px-5 py-5 border-b border-[var(--border-warm)] flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[var(--accent-tint)] text-[var(--accent-terracotta)] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">pedal_bike</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[var(--text-primary)] leading-tight truncate">Karunia Bike</p>
                        <p class="text-xs font-semibold text-[var(--accent-terracotta)] leading-tight mt-0.5">Admin Panel</p>
                    </div>
                </div>

                <div class="px-3.5 py-5 space-y-6">
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold tracking-wider uppercase text-[var(--text-muted)]">OPERASIONAL</p>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isDashboardActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">grid_view</span>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isProdukActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">pedal_bike</span>
                                <span>Produk</span>
                            </a>

                            <a href="{{ route('admin.pesanan-beli.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isPesananBeliActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                                <span>Pesanan Beli</span>
                            </a>

                            <a href="{{ route('admin.pesanan-sewa.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isPesananSewaActive ? 'nav-item-active shadow-xs' : 'nav-item-idle' }}">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>Pesanan Sewa</span>
                            </a>

                            <a href="{{ route('admin.servis.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors nav-item-idle">
                                <span class="material-symbols-outlined text-[20px]">build</span>
                                <span>Servis</span>
                            </a>

                            <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors nav-item-idle">
                                <span class="material-symbols-outlined text-[20px]">payments</span>
                                <span>Pembayaran</span>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold tracking-wider uppercase text-[var(--text-muted)]">SISTEM</p>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors nav-item-idle">
                                <span class="material-symbols-outlined text-[20px]">settings</span>
                                <span>Pengaturan</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="p-3.5 border-t border-[var(--border-warm)]">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#334155] hover:bg-red-50 hover:text-red-600 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <form id="produkForm" action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="w-full max-w-[1900px] flex-1 px-8 py-8 pb-12 space-y-6">
                @csrf
                @if ($isEditMode)
                    @method('PUT')
                @endif

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <a href="{{ route('admin.produk.index') }}" aria-label="Kembali ke Manajemen Produk" class="w-9 h-9 rounded-full bg-[var(--bg-warm-subtle)] border border-[var(--border-warm)] hover:border-[var(--accent-terracotta)] text-[var(--accent-terracotta)] flex items-center justify-center transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        </a>
                        <h1 class="text-xl font-extrabold tracking-tight text-[var(--text-primary)]">
                            {{ $isEditMode ? 'Edit Produk' : 'Tambah Produk' }}
                        </h1>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('admin.produk.index') }}" class="px-5 py-2 rounded-full bg-white border border-[var(--border-warm)] hover:bg-[var(--bg-warm-subtle)] text-xs font-bold text-[var(--text-primary)] transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 rounded-full bg-[var(--accent-terracotta)] hover:bg-[var(--accent-terracotta-hover)] text-white text-xs font-bold shadow-xs transition-colors">
                            Simpan
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="w-full p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                        <p class="font-bold">Periksa kembali isian form:</p>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="admin-card w-full p-7 space-y-5">
                    <div>
                        <h2 class="text-sm font-bold text-[var(--text-primary)]">Foto Produk (Multi-Upload)</h2>
                        <p class="text-[11px] text-[var(--text-muted)] mt-0.5">Format JPG, PNG, atau WEBP maksimal 2 MB per foto. Foto pertama menjadi gambar utama.</p>

                        <div id="fotoPreviewContainer" class="mt-3.5 flex flex-wrap items-center gap-3.5">
                            @foreach ($existingImages as $img)
                                <div class="w-40 h-24 rounded-xl overflow-hidden border border-[var(--border-warm)] bg-[var(--bg-warm-subtle)] shrink-0">
                                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="Foto Produk" class="w-full h-full object-cover">
                                </div>
                            @endforeach

                            <label for="imagesInput" class="w-40 h-24 rounded-xl border border-dashed border-[var(--border-warm)] hover:border-[var(--accent-terracotta)] bg-[var(--bg-warm-subtle)]/50 flex flex-col items-center justify-center gap-1 cursor-pointer transition-colors shrink-0">
                                <span class="material-symbols-outlined text-[20px] text-[var(--text-muted)]">add_photo_alternate</span>
                                <span class="text-[11px] font-semibold text-[var(--text-muted)]">Pilih Foto</span>
                            </label>
                            <input id="imagesInput" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="hidden">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="nama_produk" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">
                                Nama Produk <span class="text-[var(--accent-terracotta)]">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama_produk"
                                name="nama_produk"
                                value="{{ $namaVal }}"
                                placeholder="Contoh: Polygon Xtrada 7 2026"
                                required
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                        </div>

                        <div>
                            <label for="kategori" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">
                                Kategori <span class="text-[var(--accent-terracotta)]">*</span>
                            </label>
                            <select
                                id="kategori"
                                name="kategori"
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs font-medium text-[var(--text-primary)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                                <option value="mtb" {{ $kategoriVal === 'mtb' ? 'selected' : '' }}>MTB</option>
                                <option value="road_bike" {{ $kategoriVal === 'road_bike' ? 'selected' : '' }}>Road Bike</option>
                                <option value="folding_bike" {{ $kategoriVal === 'folding_bike' ? 'selected' : '' }}>Folding Bike</option>
                                <option value="sepeda_tidak_utuh" {{ $kategoriVal === 'sepeda_tidak_utuh' ? 'selected' : '' }}>Sepeda Tidak Utuh</option>
                                <option value="aksesoris" {{ $kategoriVal === 'aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                                <option value="sparepart" {{ $kategoriVal === 'sparepart' ? 'selected' : '' }}>Sparepart</option>
                                <option value="helm" {{ $kategoriVal === 'helm' ? 'selected' : '' }}>Helm</option>
                                <option value="lampu" {{ $kategoriVal === 'lampu' ? 'selected' : '' }}>Lampu</option>
                            </select>
                        </div>

                        <div>
                            <label for="merek" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">Merek</label>
                            <input
                                type="text"
                                id="merek"
                                name="merek"
                                value="{{ $merekVal }}"
                                placeholder="Contoh: Polygon"
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">Deskripsi</label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="5"
                            placeholder="Deskripsi lengkap produk..."
                            class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                        >{{ $deskripsiVal }}</textarea>
                    </div>

                    <div>
                        <label for="spesifikasi" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">Spesifikasi</label>
                        <textarea
                            id="spesifikasi"
                            name="spesifikasi"
                            rows="4"
                            placeholder="Satu baris satu spesifikasi, contoh:&#10;Frame: ALX XC Sport Alloy&#10;Rem: Shimano MT201 Hydraulic"
                            class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                        >{{ $spesifikasiVal }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 pt-1">
                        <div>
                            <label for="harga" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">
                                Harga Jual (Rp) <span class="text-[var(--accent-terracotta)]">*</span>
                            </label>
                            <input
                                type="number"
                                id="harga"
                                name="harga"
                                value="{{ $hargaVal }}"
                                min="0"
                                step="1"
                                required
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] tabular-nums focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                        </div>

                        <div>
                            <label for="stok" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">
                                Stok Jual <span class="text-[var(--accent-terracotta)]">*</span>
                            </label>
                            <input
                                type="number"
                                id="stok"
                                name="stok"
                                value="{{ $stokVal }}"
                                min="0"
                                step="1"
                                required
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] tabular-nums focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                        </div>

                        <div>
                            <label for="berat_gram" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">Berat (gram)</label>
                            <input
                                type="number"
                                id="berat_gram"
                                name="berat_gram"
                                value="{{ $beratVal }}"
                                min="0"
                                step="1"
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] tabular-nums focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                        </div>

                        <div>
                            <label for="is_active" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">Status Katalog</label>
                            <select
                                id="is_active"
                                name="is_active"
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs font-medium text-[var(--text-primary)] focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                                <option value="1" {{ $isActiveVal === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ $isActiveVal === '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl bg-[var(--bg-warm-subtle)]/80 border border-[var(--border-warm)] w-full p-7 pb-12 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-[var(--text-primary)]">Pengaturan Unit Sewa Sepeda</h2>
                            <p class="text-[11px] text-[var(--text-muted)] mt-0.5">Aktifkan opsi di samping jika sepeda ini juga tersedia untuk disewakan.</p>
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-[var(--text-primary)] cursor-pointer">
                            <input type="hidden" name="is_sewa" value="0">
                            <input
                                type="checkbox"
                                name="is_sewa"
                                value="1"
                                {{ $isSewaVal ? 'checked' : '' }}
                                class="rounded border-[var(--border-warm)] text-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                            <span>Tersedia untuk Disewa</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="harga_sewa_per_hari" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">Harga Sewa per Hari (Rp)</label>
                            <input
                                type="number"
                                id="harga_sewa_per_hari"
                                name="harga_sewa_per_hari"
                                value="{{ $hargaSewaVal }}"
                                min="0"
                                step="1"
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] tabular-nums focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                        </div>

                        <div>
                            <label for="stok_sewa" class="block text-xs font-bold text-[var(--text-primary)] mb-1.5">Jumlah Unit Sewa</label>
                            <input
                                type="number"
                                id="stok_sewa"
                                name="stok_sewa"
                                value="{{ $stokSewaVal }}"
                                min="0"
                                step="1"
                                class="w-full rounded-xl border-[var(--border-warm)] bg-white text-xs text-[var(--text-primary)] tabular-nums focus:border-[var(--accent-terracotta)] focus:ring-[var(--accent-terracotta)]"
                            >
                        </div>
                    </div>
                </section>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imagesInput = document.getElementById('imagesInput');
            const container = document.getElementById('fotoPreviewContainer');

            if (imagesInput && container) {
                imagesInput.addEventListener('change', function () {
                    container.querySelectorAll('.dynamic-foto-preview').forEach(function (el) {
                        el.remove();
                    });

                    const pickLabel = container.querySelector('label[for="imagesInput"]');
                    Array.from(this.files || []).forEach(function (file) {
                        if (!file.type.startsWith('image/')) return;
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const box = document.createElement('div');
                            box.className = 'dynamic-foto-preview w-40 h-24 rounded-xl overflow-hidden border border-[var(--border-warm)] bg-[var(--bg-warm-subtle)] shrink-0';

                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = file.name;
                            img.className = 'w-full h-full object-cover';

                            box.appendChild(img);
                            if (pickLabel) {
                                container.insertBefore(box, pickLabel);
                            } else {
                                container.appendChild(box);
                            }
                        };
                        reader.readAsDataURL(file);
                    });
                });
            }
        });
    </script>
</body>
</html>