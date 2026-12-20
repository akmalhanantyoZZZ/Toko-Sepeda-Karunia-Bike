@extends('layouts.admin')

@php
  $activeMenu = 'produk';
  $kategoriSepeda = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh'];
  $productsCollection = collect($products ?? []);
  $sepedaList = $productsCollection->filter(fn ($p) => in_array(strtolower((string) ($p->kategori ?? '')), $kategoriSepeda, true))->values();
  $aksesoriList = $productsCollection->filter(fn ($p) => !in_array(strtolower((string) ($p->kategori ?? '')), $kategoriSepeda, true))->values();
  $sepedaTotal = $sepedaCount ?? ($sepedaList->count() > 0 ? $sepedaList->count() : 0);
  $aksesoriTotal = $aksesoriCount ?? ($aksesoriList->count() > 0 ? $aksesoriList->count() : 0);
@endphp

@section('title', 'Admin Produk')
@section('header-title', 'Manajemen Produk')

@section('header-actions')
  <a class="admin-button admin-button--primary" href="{{ route('admin.produk.create') }}">
    <img src="{{ asset('images/admin-produk/add.svg') }}" alt="">
    <span>Tambah Produk</span>
  </a>
@endsection

@section('content')
  @if (session('success'))
    <div id="admin-alert-success" class="admin-alert admin-alert--success" role="status" style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;margin-bottom:14px;border-radius:12px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13px;font-weight:700;">
      <span>{{ session('success') }}</span>
      <button type="button" onclick="document.getElementById('admin-alert-success')?.remove()" aria-label="Tutup notifikasi" style="background:none;border:none;color:#065f46;font-weight:800;font-size:16px;line-height:1;cursor:pointer;padding:0 4px;">
        &times;
      </button>
    </div>
  @endif

  @if (session('error'))
    <div class="admin-alert admin-alert--error" role="alert" style="padding:12px 16px;margin-bottom:14px;border-radius:12px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:13px;font-weight:700;">
      {{ session('error') }}
    </div>
  @endif

  <div class="admin-back-row">
    <a class="admin-button admin-back-button" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
      <span>Kembali</span>
    </a>
  </div>

  <section class="admin-products-toolbar" aria-label="Daftar produk">
    <div class="admin-tabs" role="tablist" aria-label="Kategori produk">
      <button class="admin-tab is-active" id="tab-sepeda" type="button" role="tab" aria-selected="true" data-product-tab="sepeda">
        Sepeda ({{ $sepedaTotal }})
      </button>
      <button class="admin-tab" id="tab-aksesori" type="button" role="tab" aria-selected="false" data-product-tab="aksesori">
        Aksesori ({{ $aksesoriTotal }})
      </button>
    </div>

    <div class="admin-product-filters">
      <label class="admin-visually-hidden" for="produk-search">Cari nama produk</label>
      <input class="admin-search" id="produk-search" type="search" placeholder="Cari nama produk...">
      <label class="admin-visually-hidden" for="produk-kategori">Pilih kategori</label>
      <span class="admin-category-wrap">
        <select class="admin-category" id="produk-kategori">
          <option value="">Semua Kategori</option>
          <option value="mtb">MTB</option>
          <option value="road_bike">Road Bike</option>
          <option value="folding_bike">Folding Bike</option>
          <option value="sepeda_tidak_utuh">Sepeda Tidak Utuh</option>
          <option value="aksesoris">Aksesoris</option>
          <option value="sparepart">Sparepart</option>
          <option value="helm">Helm</option>
          <option value="lampu">Lampu</option>
        </select>
        <img src="{{ asset('images/admin-produk/chevron-down.svg') }}" alt="">
      </span>
    </div>
  </section>

  <div class="admin-table-wrap">
    <table class="admin-products-table">
      <caption class="admin-visually-hidden">Daftar produk Karunia Bike</caption>
      <thead>
        <tr>
          <th scope="col">Produk</th>
          <th scope="col">Kategori</th>
          <th scope="col">Harga</th>
          <th scope="col">Stok</th>
          <th scope="col">Status Aktif</th>
          <th scope="col" class="admin-product-actions">Aksi</th>
        </tr>
      </thead>
      <tbody id="produk-table-body">
        @forelse ($productsCollection as $item)
          @php
            $katSlug = strtolower((string) ($item->kategori ?? 'mtb'));
            $tipeTab = in_array($katSlug, $kategoriSepeda, true) ? 'sepeda' : 'aksesori';
            $labelKategori = match ($katSlug) {
                'mtb' => 'MTB',
                'road_bike' => 'Road Bike',
                'folding_bike' => 'Folding Bike',
                'sepeda_tidak_utuh' => 'Sepeda Tidak Utuh',
                'aksesoris' => 'Aksesoris',
                'sparepart' => 'Sparepart',
                'helm' => 'Helm',
                'lampu' => 'Lampu',
                default => strtoupper((string) ($item->kategori ?? 'MTB')),
            };

            $imgPath = $item->primaryImage->image_path ?? $item->gambar ?? null;
            $imgSrc = $imgPath
                ? (str_starts_with($imgPath, 'http') || str_starts_with($imgPath, 'images/') ? asset($imgPath) : asset('storage/' . $imgPath))
                : asset('images/admin-produk/polygon-xtrada.png');

            $isAktif = (bool) ($item->is_active ?? true);
          @endphp
          <tr
            data-product-row
            data-tab-group="{{ $tipeTab }}"
            data-kategori="{{ $katSlug }}"
            data-nama="{{ strtolower((string) ($item->nama_produk ?? '')) }}"
          >
            <td class="admin-product-name">
              <img class="admin-product-image" src="{{ $imgSrc }}" alt="{{ $item->nama_produk }}">
              <span>{{ $item->nama_produk }}</span>
            </td>
            <td>{{ $labelKategori }}</td>
            <td class="admin-product-price">Rp {{ number_format((int) ($item->harga ?? 0), 0, ',', '.') }}</td>
            <td>{{ (int) ($item->stok ?? 0) }}</td>
            <td>
              <button
                class="admin-product-toggle"
                type="button"
                aria-label="Status aktif {{ $item->nama_produk }}"
                aria-pressed="{{ $isAktif ? 'true' : 'false' }}"
                data-product-toggle
                data-toggle-url="{{ route('admin.produk.toggle', ['produk' => $item->id]) }}"
              >
                <span class="admin-product-toggle__knob"></span>
              </button>
            </td>
            <td class="admin-product-actions">
              <div style="display:inline-flex;align-items:center;gap:14px;justify-content:flex-end;">
                <a
                  href="{{ route('admin.produk.edit', ['produk' => $item->id]) }}"
                  style="display:inline-flex;align-items:center;padding:5px 12px;border-radius:999px;background:#fff4e6;border:1px solid #eadbc8;color:#c84b11;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;"
                >
                  Edit
                </a>
                <form
                  action="{{ route('admin.produk.destroy', ['produk' => $item->id]) }}"
                  method="POST"
                  style="display:inline-flex;margin:0;"
                  onsubmit="return confirm('Hapus produk {{ addslashes($item->nama_produk) }}?');"
                >
                  @csrf
                  @method('DELETE')
                  <button
                    type="submit"
                    class="admin-product-delete"
                    style="display:inline-flex;align-items:center;padding:5px 12px;border-radius:999px;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;"
                  >
                    Hapus
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align:center;padding:28px 16px;color:#64748b;font-size:13px;">
              Belum ada data produk pada kategori ini.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const tabs = document.querySelectorAll('[data-product-tab]');
      const rows = document.querySelectorAll('[data-product-row]');
      const searchInput = document.getElementById('produk-search');
      const kategoriSelect = document.getElementById('produk-kategori');
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

      let activeTab = 'sepeda';

      function filterRows() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const selectedKategori = (kategoriSelect?.value || '').trim().toLowerCase();

        rows.forEach((row) => {
          const rowTab = row.getAttribute('data-tab-group') || 'sepeda';
          const rowKategori = (row.getAttribute('data-kategori') || '').toLowerCase();
          const rowNama = (row.getAttribute('data-nama') || '').toLowerCase();

          const matchTab = rowTab === activeTab;
          const matchSearch = keyword === '' || rowNama.includes(keyword);
          const matchKategori = selectedKategori === '' || rowKategori === selectedKategori;

          row.style.display = (matchTab && matchSearch && matchKategori) ? '' : 'none';
        });
      }

      tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
          activeTab = tab.getAttribute('data-product-tab') || 'sepeda';
          tabs.forEach((item) => {
            const isActive = item === tab;
            item.classList.toggle('is-active', isActive);
            item.setAttribute('aria-selected', String(isActive));
          });
          filterRows();
        });
      });

      searchInput?.addEventListener('input', filterRows);
      kategoriSelect?.addEventListener('change', filterRows);

      document.querySelectorAll('[data-product-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', async () => {
          const currentState = toggle.getAttribute('aria-pressed') === 'true';
          const nextState = !currentState;
          toggle.setAttribute('aria-pressed', String(nextState));

          const toggleUrl = toggle.getAttribute('data-toggle-url');
          if (toggleUrl && csrfToken) {
            try {
              const res = await fetch(toggleUrl, {
                method: 'POST',
                headers: {
                  'X-CSRF-TOKEN': csrfToken,
                  'Accept': 'application/json',
                },
              });
              if (res.ok) {
                const data = await res.json();
                if (typeof data.is_active === 'boolean') {
                  toggle.setAttribute('aria-pressed', String(data.is_active));
                }
              } else {
                toggle.setAttribute('aria-pressed', String(currentState));
              }
            } catch (_) {
              toggle.setAttribute('aria-pressed', String(currentState));
            }
          }
        });
      });

      filterRows();
    });
  </script>
@endpush