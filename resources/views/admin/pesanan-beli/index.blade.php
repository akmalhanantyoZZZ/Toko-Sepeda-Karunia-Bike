@extends('layouts.admin')

@php
  $activeMenu = 'pesanan-beli';
  $warnaStatus = [
      'selesai' => 'lunas',
      'dibatalkan' => 'kedaluwarsa',
  ];
@endphp

@section('title', 'Admin Pesanan Beli')
@section('header-title', 'Pesanan Beli')

@push('head')
  <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-pembayaran.css') }}">
@endpush

@section('content')
  <div class="admin-back-row">
    <a class="admin-button admin-back-button" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
      <span>Kembali</span>
    </a>
  </div>

  <form class="admin-product-filters" action="{{ route('admin.pesanan-beli.index') }}" method="GET" role="search">
    <label class="admin-visually-hidden" for="cari-pesanan">Cari kode atau nama pelanggan</label>
    <input class="admin-search" id="cari-pesanan" type="search" name="q" value="{{ $search }}" placeholder="Cari kode atau pelanggan...">
    <label class="admin-visually-hidden" for="tanggal-pesanan">Pilih tanggal pesanan</label>
    <input class="admin-search" id="tanggal-pesanan" style="width:170px" type="date" name="tanggal" value="{{ $tanggalFilter }}" onchange="this.form.submit()">
    <label class="admin-visually-hidden" for="status-pesanan">Pilih status</label>
    <span class="admin-category-wrap">
      <select class="admin-category" id="status-pesanan" style="width:220px" name="status" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        @foreach ($labelStatus as $status => $label)
          <option value="{{ $status }}" @selected($statusFilter === $status)>{{ $label }}</option>
        @endforeach
      </select>
      <img src="{{ asset('images/admin-produk/chevron-down.svg') }}" alt="">
    </span>
  </form>

  <div class="admin-table-wrap">
    <table class="admin-products-table payment-table">
      <caption class="admin-visually-hidden">Daftar pesanan beli Karunia Bike</caption>
      <thead>
        <tr>
          <th scope="col">Kode</th>
          <th scope="col">Pelanggan</th>
          <th scope="col">No. WA</th>
          <th scope="col">Barang</th>
          <th scope="col">Total</th>
          <th scope="col">Status</th>
          <th scope="col">Tanggal</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($pesanan as $item)
          <tr>
            <td class="payment-code">{{ $item->kode_order }}</td>
            <td style="white-space:normal">{{ $item->user->name }}</td>
            <td>{{ $item->no_wa }}</td>
            <td style="min-width:140px;white-space:normal">{{ $item->items->map(fn ($barang) => $barang->product->nama_produk.' (x'.$barang->qty.')')->implode(', ') ?: '-' }}</td>
            <td class="admin-product-price">
              <div>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</div>
              <span class="payment-status payment-status--{{ $item->status_pembayaran }}">{{ ['lunas' => 'Lunas', 'menunggu' => 'Belum Bayar', 'kedaluwarsa' => 'Kedaluwarsa'][$item->status_pembayaran] }}</span>
            </td>
            <td>
              <span class="payment-status payment-status--{{ $warnaStatus[$item->status_pesanan] ?? 'menunggu' }}">{{ $labelStatus[$item->status_pesanan] }}</span>
            </td>
            <td class="payment-time">{{ $item->created_at->locale('id')->translatedFormat('j M Y') }}<br>{{ $item->created_at->format('H:i') }}</td>
            <td>
              <a class="payment-action payment-action--confirm" style="text-decoration:none" href="{{ route('admin.pesanan-beli.show', ['kode' => $item->kode_order]) }}" aria-label="Kelola {{ $item->kode_order }}">Kelola</a>
            </td>
          </tr>
        @empty
          <tr>
            <td class="payment-empty" colspan="8">{{ $search !== '' || $statusFilter !== '' || $tanggalFilter !== '' ? 'Tidak ada pesanan beli yang cocok.' : 'Belum ada pesanan beli.' }}</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if ($pesanan->hasPages())
    <nav class="payment-pages" aria-label="Halaman pesanan beli">
      @if ($pesanan->previousPageUrl())
        <a class="admin-button" href="{{ $pesanan->previousPageUrl() }}">Sebelumnya</a>
      @endif
      <span>Halaman {{ $pesanan->currentPage() }} dari {{ $pesanan->lastPage() }}</span>
      @if ($pesanan->nextPageUrl())
        <a class="admin-button" href="{{ $pesanan->nextPageUrl() }}">Berikutnya</a>
      @endif
    </nav>
  @endif
@endsection
