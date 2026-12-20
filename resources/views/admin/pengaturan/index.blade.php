@extends('layouts.admin')

@php
  $activeMenu = 'pengaturan';
  $tampilkanProfil = false;

  $namaToko = old('nama_toko', $pengaturan->nama_toko);
  $noWaAdmin = old('no_wa_admin', $pengaturan->no_wa_admin);
  $alamatLengkap = old('alamat_lengkap', $pengaturan->alamat_lengkap);
  $jamBuka = old('jam_buka', $pengaturan->jam_buka);
  $emails = array_filter((array) old('emails', $pengaturan->emails)) ?: [''];
@endphp

@section('title', 'Pengaturan Toko & Sistem')
@section('header-title', 'Pengaturan Toko & Sistem')

@push('head')
  @include('partials.admin-tailwind')
@endpush

@section('header-actions')
  <button class="admin-button admin-button--primary" type="submit" form="form-pengaturan">Simpan Pengaturan</button>
@endsection

@section('content')
  <div class="admin-back-row">
    <a class="admin-button admin-back-button" href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
      <span>Kembali</span>
    </a>
  </div>

  <div class="max-w-[960px]">
    <div class="mb-6 border-b border-line">
      <span class="-mb-px inline-block border-b-2 border-primary pb-3 text-lg font-semibold text-primary">Profil Toko</span>
    </div>

    @include('partials.admin-errors')

    <form id="form-pengaturan" class="flex flex-col gap-6" method="POST" action="{{ route('admin.pengaturan.update') }}">
      @csrf
      @method('PUT')

      <section class="admin-card">
        <h2 class="admin-card__title">Profil Toko</h2>
        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="admin-label" for="nama_toko">Nama Toko</label>
            <input class="admin-input" type="text" id="nama_toko" name="nama_toko" value="{{ $namaToko }}" required>
          </div>
          <div>
            <label class="admin-label" for="no_wa_admin">Nomor WhatsApp Admin</label>
            <input class="admin-input" type="text" id="no_wa_admin" name="no_wa_admin" value="{{ $noWaAdmin }}" required>
          </div>
          <div class="sm:col-span-2">
            <label class="admin-label" for="alamat_lengkap">Alamat Lengkap</label>
            <input class="admin-input" type="text" id="alamat_lengkap" name="alamat_lengkap" value="{{ $alamatLengkap }}" required>
          </div>
          <div class="sm:col-span-2">
            <label class="admin-label" for="jam_buka">Jam Buka</label>
            <input class="admin-input" type="text" id="jam_buka" name="jam_buka" value="{{ $jamBuka }}" required>
          </div>
        </div>
      </section>

      <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="admin-card">
          <div class="flex items-center justify-between gap-3">
            <h2 class="admin-card__subtitle">Konfirmasi WhatsApp Otomatis</h2>
            <span class="shrink-0 rounded-full bg-peach px-3 py-1 text-xs font-semibold text-primary">Aktif</span>
          </div>
          <p class="mt-3 text-sm text-muted">Semua pesanan beli dan sewa diarahkan ke WhatsApp admin untuk konfirmasi stok dan kesepakatan pembayaran.</p>
        </section>

        <section class="admin-card">
          <div class="flex items-center justify-between gap-3">
            <h2 class="admin-card__subtitle">Email Admin Terdaftar</h2>
            <button type="button" id="btn-tambah-email" class="shrink-0 text-xs font-semibold text-primary hover:underline">+ Tambah Email</button>
          </div>

          <div id="daftar-email-admin" class="mt-3 space-y-2">
            @foreach ($emails as $emailItem)
              <div class="email-row flex items-center gap-3 rounded-2xl border border-line bg-warm px-3 py-2">
                <input type="email" name="emails[]" value="{{ $emailItem }}" aria-label="Email admin" class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm text-ink focus:ring-0">
                <button type="button" class="btn-hapus-email shrink-0 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
              </div>
            @endforeach
          </div>

          <div id="box-email-baru" class="mt-3 hidden items-center gap-2">
            <input class="admin-input min-w-0 flex-1" type="email" id="input-email-baru" name="email_baru" placeholder="contoh: admin2@karuniabike.id" aria-label="Email admin baru">
            <button type="button" id="btn-konfirmasi-email" class="admin-button admin-button--primary shrink-0">Tambahkan</button>
          </div>
        </section>
      </div>
    </form>
  </div>
@endsection

@push('scripts')
  <script>
    const daftarEmail = document.getElementById('daftar-email-admin');
    const boxEmailBaru = document.getElementById('box-email-baru');
    const inputEmailBaru = document.getElementById('input-email-baru');

    function tampilkanEmailBaru(tampil) {
      boxEmailBaru.classList.toggle('hidden', !tampil);
      boxEmailBaru.classList.toggle('flex', tampil);
      inputEmailBaru.value = '';
      if (tampil) {
        inputEmailBaru.focus();
      }
    }

    function tambahkanEmail() {
      inputEmailBaru.value = inputEmailBaru.value.trim();
      if (!inputEmailBaru.value || !inputEmailBaru.reportValidity()) {
        return;
      }

      const baris = daftarEmail.querySelector('.email-row').cloneNode(true);
      baris.querySelector('input').value = inputEmailBaru.value;
      daftarEmail.appendChild(baris);
      tampilkanEmailBaru(false);
    }

    document.getElementById('btn-tambah-email').addEventListener('click', () => {
      tampilkanEmailBaru(boxEmailBaru.classList.contains('hidden'));
    });
    document.getElementById('btn-konfirmasi-email').addEventListener('click', tambahkanEmail);
    inputEmailBaru.addEventListener('keydown', event => {
      if (event.key === 'Enter') {
        event.preventDefault();
        tambahkanEmail();
      }
    });

    daftarEmail.addEventListener('click', event => {
      if (!event.target.closest('.btn-hapus-email')) {
        return;
      }
      if (daftarEmail.querySelectorAll('.email-row').length === 1) {
        alert('Minimal harus ada satu email admin.');
        return;
      }
      event.target.closest('.email-row').remove();
    });
  </script>
@endpush
