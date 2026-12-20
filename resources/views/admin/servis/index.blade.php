@extends('layouts.admin')

@php
  $activeMenu = 'servis';
  $tampilkanProfil = false;
  $opsiStatus = [
      'antrean' => 'Antrean Masuk',
      'cek' => 'Cek Mekanik',
      'dikerjakan' => 'Dikerjakan',
      'selesai' => 'Selesai',
      'dibatalkan' => 'Dibatalkan',
  ];
@endphp

@section('title', 'Antrean Servis Bengkel')
@section('header-title', 'Antrean Servis Bengkel')

@push('head')
  <link rel="stylesheet" href="{{ asset('css/admin-pembayaran.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-servis.css') }}">
@endpush

@section('header-actions')
  <form class="admin-product-filters" action="{{ route('admin.servis.index') }}" method="GET" role="search">
    <label class="admin-visually-hidden" for="cari-servis">Cari kode servis, pelanggan, atau sepeda</label>
    <input class="admin-search" id="cari-servis" type="search" name="q" value="{{ $search }}" placeholder="Cari kode SV-xxxx...">
    <label class="admin-visually-hidden" for="status-servis">Pilih status</label>
    <span class="admin-category-wrap">
      <select class="admin-category" id="status-servis" style="width:170px" name="status" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        @foreach ($opsiStatus as $status => $label)
          <option value="{{ $status }}" @selected($statusFilter === $status)>{{ $label }}</option>
        @endforeach
      </select>
      <img src="{{ asset('images/admin-produk/chevron-down.svg') }}" alt="">
    </span>
  </form>
@endsection

@section('content')
  <div class="admin-back-row">
    <a class="admin-button admin-back-button" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
      <span>Kembali</span>
    </a>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-products-table payment-table servis-table">
      <caption class="admin-visually-hidden">Daftar antrean servis bengkel</caption>
      <thead>
        <tr>
          <th scope="col">Kode</th>
          <th scope="col">Pelanggan</th>
          <th scope="col">Jenis Sepeda</th>
          <th scope="col">Keluhan Ringkas</th>
          <th scope="col">Tanggal Antar</th>
          <th scope="col">Status</th>
          <th scope="col">Estimasi</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            <td class="payment-code">{{ $item->kode }}</td>
            <td class="servis-table__teks">{{ $item->pelanggan }}</td>
            <td class="servis-table__teks">{{ $item->sepeda }}</td>
            <td class="servis-table__teks">{{ Str::limit($item->keluhan, 80) }}</td>
            <td>{{ $item->tanggal_antar }}</td>
            <td><span class="payment-status servis-status--{{ $item->status_key }}">{{ $item->status_label }}</span></td>
            <td>{{ $item->estimasi }}</td>
            <td><a class="servis-kelola" href="{{ $item->detail_url }}" aria-label="Kelola {{ $item->kode }}">Kelola</a></td>
          </tr>
        @empty
          <tr>
            <td class="payment-empty" colspan="8">Belum ada data antrean servis yang sesuai.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
