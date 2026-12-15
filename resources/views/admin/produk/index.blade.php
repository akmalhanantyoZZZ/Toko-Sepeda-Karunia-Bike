@extends('layouts.admin')

@php
  $activeMenu = 'produk';
@endphp

@section('title', 'Admin Produk')
@section('header-title', 'Manajemen Produk')

@section('header-actions')
  <a class="admin-button admin-button--primary" href="#tambah-produk">
    <img src="{{ asset('images/admin-produk/add.svg') }}" alt="">
    <span>Tambah Produk</span>
  </a>
@endsection

@section('content')
  <div class="admin-back-row">
    <a class="admin-button admin-back-button" href="{{ url('/admin-produk-preview') }}">
      <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
      <span>Kembali</span>
    </a>
  </div>

  <section class="admin-products-toolbar" aria-label="Daftar produk">
    <div class="admin-tabs" role="tablist" aria-label="Kategori produk">
      <button class="admin-tab is-active" id="tab-sepeda" type="button" role="tab" aria-selected="true" data-product-tab>
        Sepeda (12)
      </button>
      <button class="admin-tab" id="tab-aksesori" type="button" role="tab" aria-selected="false" data-product-tab>
        Aksesori (24)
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
          <option value="road-bike">Road Bike</option>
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
      <tbody>
        <tr>
          <td class="admin-product-name">
            <img class="admin-product-image" src="{{ asset('images/admin-produk/polygon-xtrada.png') }}" alt="Polygon Xtrada 7 2026">
            <span>Polygon Xtrada 7 2026</span>
          </td>
          <td>MTB</td>
          <td class="admin-product-price">Rp 6.850.000</td>
          <td>5</td>
          <td>
            <button class="admin-product-toggle" type="button" aria-label="Status aktif Polygon Xtrada 7 2026" aria-pressed="true" data-product-toggle>
              <span class="admin-product-toggle__knob"></span>
            </button>
          </td>
          <td class="admin-product-actions">
            <a href="#edit-xtrada">Edit</a>
            <a class="admin-product-delete" href="#hapus-xtrada">Hapus</a>
          </td>
        </tr>
        <tr>
          <td class="admin-product-name">
            <img class="admin-product-image" src="{{ asset('images/admin-produk/polygon-strattos.png') }}" alt="Polygon Strattos S5 Disc">
            <span>Polygon Strattos S5 Disc</span>
          </td>
          <td>Road Bike</td>
          <td class="admin-product-price">Rp 14.200.000</td>
          <td>2</td>
          <td>
            <button class="admin-product-toggle" type="button" aria-label="Status aktif Polygon Strattos S5 Disc" aria-pressed="true" data-product-toggle>
              <span class="admin-product-toggle__knob"></span>
            </button>
          </td>
          <td class="admin-product-actions">
            <a href="#edit-strattos">Edit</a>
            <a class="admin-product-delete" href="#hapus-strattos">Hapus</a>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection

@push('scripts')
  <script>
    document.querySelectorAll('[data-product-tab]').forEach((tab) => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('[data-product-tab]').forEach((item) => {
          const isActive = item === tab;
          item.classList.toggle('is-active', isActive);
          item.setAttribute('aria-selected', String(isActive));
        });
      });
    });

    document.querySelectorAll('[data-product-toggle]').forEach((toggle) => {
      toggle.addEventListener('click', () => {
        const isActive = toggle.getAttribute('aria-pressed') === 'true';
        toggle.setAttribute('aria-pressed', String(!isActive));
      });
    });
  </script>
@endpush
