@extends('layouts.admin')

@php
  $activeMenu = 'pesanan-beli';
  $tampilkanProfil = false;
@endphp

@section('title', 'Detail Pesanan '.$pesanan['kode'])
@section('back-url', route('admin.pesanan-beli.index'))
@section('header-title')
  Detail Pesanan <span class="admin-topbar__code">{{ $pesanan['kode'] }}</span>
@endsection

@push('head')
  @include('partials.admin-tailwind')
@endpush

@section('header-actions')
  <a class="admin-button admin-button--primary" href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">
    <span class="material-symbols-outlined" aria-hidden="true">chat</span>
    <span>Hubungi via WhatsApp</span>
  </a>
@endsection

@section('content')
  @include('partials.admin-errors')

  <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
    <div class="space-y-6 lg:col-span-7">
      <section class="admin-card">
        <h2 class="admin-card__title">Info Pelanggan &amp; Pengiriman</h2>
        <dl class="admin-info mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <dt>Nama</dt>
            <dd>{{ $pesanan['nama_pelanggan'] }}</dd>
          </div>
          <div>
            <dt>No. WhatsApp</dt>
            <dd>{{ $pesanan['no_whatsapp'] }}</dd>
          </div>
          <div class="sm:col-span-2">
            <dt>Alamat Pengiriman</dt>
            <dd>{{ $pesanan['alamat_pengiriman'] }}</dd>
          </div>
          <div>
            <dt>Metode Pembayaran</dt>
            <dd>{{ $pesanan['metode_pembayaran'] }}</dd>
          </div>
          <div>
            <dt>Status Pembayaran</dt>
            <dd>{{ $pesanan['status_pembayaran'] }}</dd>
          </div>
          <div class="sm:col-span-2">
            <dt>Catatan Pelanggan</dt>
            <dd class="whitespace-pre-line break-words">{{ $pesanan['catatan'] }}</dd>
          </div>
        </dl>
      </section>

      <section class="admin-card">
        <h2 class="admin-card__title">Item Pesanan</h2>
        <div class="mt-4 space-y-3 text-sm">
          @foreach ($pesanan['items'] as $item)
            <div class="flex items-center justify-between gap-4">
              <span>{{ $item['nama'] }}</span>
              <span class="whitespace-nowrap font-semibold tabular-nums">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
            </div>
          @endforeach
          <div class="flex items-center justify-between gap-4 text-muted">
            <span>{{ $pesanan['label_ongkir'] }}</span>
            <span class="whitespace-nowrap tabular-nums">Rp {{ number_format($pesanan['ongkir'], 0, ',', '.') }}</span>
          </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-t border-line pt-4">
          <span class="text-lg font-semibold">Total (Konfirmasi via WhatsApp)</span>
          <span class="whitespace-nowrap text-2xl font-bold tabular-nums text-primary">Rp {{ number_format($pesanan['total'], 0, ',', '.') }}</span>
        </div>
      </section>
    </div>

    <section class="admin-card lg:col-span-5">
      <h2 class="admin-card__title">Update Status Pesanan</h2>
      <form action="{{ route('admin.pesanan-beli.update-status', ['kode' => $pesanan['kode']]) }}" method="POST" class="mt-4 space-y-5">
        @csrf
        @method('PUT')

        <div>
          <label class="admin-label" for="status_pesanan">Status Pesanan</label>
          <select class="admin-input" id="status_pesanan" name="status_pesanan">
            @foreach ($opsiStatus as $statusOpt)
              <option value="{{ $statusOpt }}" @selected(old('status_pesanan', $pesanan['status_pesanan']) === $statusOpt)>{{ $statusOpt }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="admin-label" for="nomor_resi">Nomor Resi / Kurir Toko</label>
          <input class="admin-input font-mono" type="text" id="nomor_resi" name="nomor_resi" maxlength="120" value="{{ old('nomor_resi', $pesanan['nomor_resi']) }}" placeholder="Contoh: KURIR-PWT-012">
        </div>

        <button class="admin-button admin-button--primary admin-button--block" type="submit">Simpan Perubahan Status</button>
      </form>
    </section>
  </div>
@endsection
