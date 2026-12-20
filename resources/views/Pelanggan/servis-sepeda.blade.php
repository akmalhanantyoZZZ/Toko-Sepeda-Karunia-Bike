@extends('layouts.app')

@section('title', 'Servis Sepeda — Karunia Bike Purwokerto')

@section('content')
  <div class="max-w-7xl w-full mx-auto px-4 sm:px-10 py-10 space-y-10">
    <div class="mb-4">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <div>
      <h1 class="font-headline text-headline-lg text-charcoal">Booking Servis Sepeda</h1>
      <p class="font-body text-body-lg text-text-secondary mt-1">Kirim permintaan servis, dapatkan kode SV-XXXX, dan pantau progres pengerjaan bengkel secara real-time.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- Form Booking Servis -->
      <form action="{{ route('servis.store') }}" method="POST" class="lg:col-span-7 bg-surface-card rounded-xl border border-border-orange-subtle p-5 sm:p-8 shadow-sm space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Nama Lengkap</span>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', auth()->user()?->name) }}" maxlength="255" autocomplete="name" required class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
            @error('nama_pelanggan')
              <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
            @enderror
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">No. WhatsApp</span>
            <input type="tel" name="no_wa" value="{{ old('no_wa', auth()->user()?->no_wa) }}" maxlength="20" autocomplete="tel" placeholder="08xx-xxxx-xxxx" required class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
            @error('no_wa')
              <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
            @enderror
          </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Jenis Sepeda</span>
            <input type="text" name="jenis_sepeda" value="{{ old('jenis_sepeda') }}" maxlength="255" placeholder="Contoh: Polygon Xtrada 7" required class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
            @error('jenis_sepeda')
              <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
            @enderror
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Tanggal Antar</span>
            <input type="date" name="tanggal_booking" value="{{ old('tanggal_booking', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
            @error('tanggal_booking')
              <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
            @enderror
          </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Keluhan Sepeda</span>
          <textarea name="keluhan" rows="3" maxlength="2000" placeholder="Contoh: rem belakang berdecit dan operan gigi kurang presisi" required class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">{{ old('keluhan') }}</textarea>
          @error('keluhan')
            <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
          @enderror
        </label>

        <button type="submit" class="w-full py-3.5 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg transition-colors">
          Kirim Permintaan Servis
        </button>
        @csrf
      </form>

      <!-- Alur Servis + Kartu Berhasil -->
      <div class="lg:col-span-5 space-y-6">
        <aside class="bg-light-orange-tint rounded-xl border border-border-orange-subtle p-6 space-y-3">
          <h2 class="font-title text-title-md text-charcoal">Alur Servis Karunia Bike</h2>
          <p class="font-body text-body-md text-primary-30">1. Kirim form keluhan &amp; terima kode servis (SV-XXXXX).</p>
          <p class="font-body text-body-md text-primary-30">2. Antar sepeda ke toko &amp; pantau 4 tahap progres di Cek Status.</p>
          <p class="font-body text-body-md text-primary-30">3. Biaya servis dibayar langsung lewat WhatsApp atau di bengkel setelah selesai.</p>
        </aside>

        @if ($bookedService)
          @php
            $pesanWa = urlencode("Halo Karunia Bike, saya ingin konfirmasi booking servis dengan kode {$bookedService->kode_servis}.");
          @endphp
          <!-- Post-Submit Success Card -->
          <section role="status" class="bg-surface-card rounded-xl border-2 border-primary-orange p-6 shadow-sm text-center space-y-4">
            <span class="px-3 py-1 rounded-full bg-light-orange-tint font-mono text-label-md font-semibold text-charcoal inline-block">{{ $bookedService->kode_servis }}</span>
            <h2 class="font-title text-title-lg text-charcoal">Permintaan Servis Terkirim</h2>
            <p class="font-body text-body-md text-text-secondary">Simpan kode ini untuk memantau progres servis</p>
            <div class="grid grid-cols-2 gap-3 pt-2">
              <a href="{{ route('cek-status', ['kode' => $bookedService->kode_servis]) }}" class="py-3 px-4 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-sm transition-colors">Cek Status Servis</a>
              <a href="https://wa.me/{{ $toko->nomorWaLink() }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="py-3 px-4 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-sm inline-flex items-center justify-center gap-1.5 transition-colors">
                <svg class="w-4 h-4 fill-current text-surface-card" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Z"></path></svg>
                <span>Konfirmasi via WA</span>
              </a>
            </div>
          </section>
        @endif
      </div>
    </div>
  </div>
@endsection
