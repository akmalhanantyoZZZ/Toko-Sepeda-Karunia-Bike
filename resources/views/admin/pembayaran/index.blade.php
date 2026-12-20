@extends('layouts.admin')

@php
  $activeMenu = 'pembayaran';
  $kartu = [
      ['status' => 'lunas', 'label' => 'Total Masuk', 'ikon' => 'total-masuk.svg'],
      ['status' => 'menunggu', 'label' => 'Menunggu Pembayaran', 'ikon' => 'menunggu.svg'],
      ['status' => 'kedaluwarsa', 'label' => 'Gagal / Kedaluwarsa', 'ikon' => 'gagal.svg'],
  ];
@endphp

@section('title', 'Admin Pembayaran')
@section('header-title', 'Transaksi Pembayaran')

@push('head')
  <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-pembayaran.css') }}">
@endpush

@section('header-actions')
  <a class="admin-button payment-export" href="{{ route('admin.pembayaran.export-csv') }}">
    <img src="{{ asset('images/admin-pembayaran/export.svg') }}" alt="">
    <span>Export CSV</span>
  </a>
@endsection

@section('content')
  @error('status_pembayaran')
    <p class="payment-alert payment-alert--error" role="alert">Status pembayaran tidak dikenal.</p>
  @enderror

  <div class="admin-back-row">
    <a class="admin-button admin-back-button" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
      <span>Kembali</span>
    </a>
  </div>

  <section class="payment-summary" aria-label="Ringkasan pembayaran">
    @foreach ($kartu as $item)
      <article class="payment-card payment-card--{{ $item['status'] }}">
        <div>
          <h2 class="payment-card__label">{{ $item['label'] }}</h2>
          <p class="payment-card__total">Rp {{ number_format($ringkasan[$item['status']], 0, ',', '.') }}</p>
        </div>
        <span class="payment-card__icon">
          <img src="{{ asset('images/admin-pembayaran/' . $item['ikon']) }}" alt="">
        </span>
      </article>
    @endforeach
  </section>

  <div class="admin-table-wrap">
    <table class="admin-products-table payment-table">
      <caption class="admin-visually-hidden">Daftar transaksi pembayaran Karunia Bike</caption>
      <thead>
        <tr>
          <th scope="col">Order ID</th>
          <th scope="col">Layanan</th>
          <th scope="col">Pelanggan</th>
          <th scope="col">Metode</th>
          <th scope="col">Jumlah</th>
          <th scope="col">Status</th>
          <th scope="col">Waktu</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($transaksi as $item)
          <tr>
            <td class="payment-code">{{ $item->kode }}</td>
            <td>{{ $item->layanan }}</td>
            <td>{{ $item->pelanggan }}</td>
            <td>{{ $item->metode_pembayaran ?? '-' }}</td>
            <td class="admin-product-price">Rp {{ number_format((int) $item->jumlah, 0, ',', '.') }}</td>
            <td>
              <span class="payment-status payment-status--{{ $item->status_pembayaran === 'dibatalkan' ? 'kedaluwarsa' : $item->status_pembayaran }}">{{ $labelStatus[$item->status_pembayaran] }}</span>
            </td>
            <td class="payment-time">{{ $item->waktu }}</td>
            <td>
              @if ($item->status_pembayaran === 'dibatalkan')
                <span class="payment-time">Transaksi batal</span>
              @else
                <form class="payment-actions" action="{{ route('admin.pembayaran.update-status', ['kode' => $item->kode]) }}" method="POST">
                  @csrf
                  @method('PUT')
                  @if ($item->status_pembayaran === 'menunggu')
                    <button
                      class="payment-action payment-action--confirm"
                      type="submit"
                      name="status_pembayaran"
                      value="lunas"
                      aria-label="Tandai {{ $item->kode }} lunas"
                      onclick="return confirm('Uang untuk {{ $item->kode }} sudah diterima?');"
                    >Tandai Lunas</button>
                    @if ($item->layanan !== 'Servis Sepeda')
                      <button
                        class="payment-action"
                        type="submit"
                        name="status_pembayaran"
                        value="kedaluwarsa"
                        aria-label="Tandai {{ $item->kode }} kedaluwarsa"
                        onclick="return confirm('Tandai pembayaran {{ $item->kode }} kedaluwarsa?');"
                      >Kedaluwarsa</button>
                    @endif
                  @else
                    <button
                      class="payment-action"
                      type="submit"
                      name="status_pembayaran"
                      value="menunggu"
                      aria-label="Urungkan status {{ $item->kode }}"
                      onclick="return confirm('Kembalikan {{ $item->kode }} ke Menunggu Pembayaran?');"
                    >Urungkan</button>
                  @endif
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td class="payment-empty" colspan="8">Belum ada transaksi pembayaran.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if ($transaksi->hasPages())
    <nav class="payment-pages" aria-label="Halaman transaksi">
      @if ($transaksi->previousPageUrl())
        <a class="admin-button" href="{{ $transaksi->previousPageUrl() }}">Sebelumnya</a>
      @endif
      <span>Halaman {{ $transaksi->currentPage() }} dari {{ $transaksi->lastPage() }}</span>
      @if ($transaksi->nextPageUrl())
        <a class="admin-button" href="{{ $transaksi->nextPageUrl() }}">Berikutnya</a>
      @endif
    </nav>
  @endif
@endsection
