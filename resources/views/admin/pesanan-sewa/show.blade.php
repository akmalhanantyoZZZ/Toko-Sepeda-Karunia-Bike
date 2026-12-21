@extends('layouts.admin')

@php
  $activeMenu = 'pesanan-sewa';
  $tampilkanProfil = false;
  // Selama masih menunggu, langkah berikutnya adalah mengonfirmasi pesanan.
  $langkahAwal = $sewa['status_sewa'] === 'Menunggu Konfirmasi' ? 'Dikonfirmasi' : $sewa['status_sewa'];
  $selectedStep = old('status_sewa', $langkahAwal);
  [$latarStatus, $titikStatus] = match ($sewa['status_sewa']) {
      'Selesai' => ['bg-emerald-50', 'bg-emerald-500'],
      'Dibatalkan' => ['bg-red-50', 'bg-red-500'],
      default => ['bg-kuning', 'bg-amber-500'],
  };
@endphp

@section('title', 'Detail Sewa '.$sewa['kode'])
@section('back-url', route('admin.pesanan-sewa.index'))
@section('header-title')
  Detail Sewa <span class="admin-topbar__code">{{ $sewa['kode'] }}</span>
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

  <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
    <section class="admin-card">
      <h2 class="admin-card__title">Informasi Penyewa &amp; Unit</h2>
      <dl class="admin-info mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <dt>Pelanggan</dt>
          <dd>{{ $sewa['pelanggan'] }}</dd>
        </div>
        <div>
          <dt>No. WhatsApp</dt>
          <dd>{{ $sewa['no_whatsapp'] }}</dd>
        </div>
        <div>
          <dt>Sepeda</dt>
          <dd>{{ $sewa['sepeda'] }}</dd>
        </div>
        <div>
          <dt>Jadwal Sewa</dt>
          <dd>{{ $sewa['jadwal_sewa'] }}</dd>
        </div>
        <div>
          <dt>Metode Pembayaran</dt>
          <dd>{{ $sewa['metode_pembayaran'] }}</dd>
        </div>
        <div>
          <dt>Status Pembayaran</dt>
          <dd>{{ $sewa['status_pembayaran'] }}</dd>
        </div>
        <div>
          <dt>Total</dt>
          <dd><span class="text-lg font-semibold tabular-nums text-primary">Rp {{ number_format($sewa['total'], 0, ',', '.') }}</span></dd>
        </div>
        <div>
          <dt>Status Saat Ini</dt>
          <dd>
            <span class="mt-0.5 inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs leading-4 {{ $latarStatus }}">
              <span class="h-2 w-2 rounded-full {{ $titikStatus }}"></span>
              {{ $sewa['status_sewa'] }}
            </span>
          </dd>
        </div>
      </dl>
    </section>

    <section class="admin-card">
      <h2 class="admin-card__title">Aksi Langkah Sewa</h2>
      <form action="{{ route('admin.pesanan-sewa.update-status', ['kode' => $sewa['kode']]) }}" method="POST" class="mt-4 space-y-5">
        @csrf
        @method('PUT')
        <input type="hidden" id="status_sewa_input" name="status_sewa" value="{{ $selectedStep }}">

        <div class="space-y-2.5">
          @foreach ($langkahAksi as $step)
            <button
              type="button"
              data-step-key="{{ $step['key'] }}"
              class="sewa-step-btn admin-step {{ $selectedStep === $step['key'] ? 'is-active' : '' }}"
              aria-pressed="{{ $selectedStep === $step['key'] ? 'true' : 'false' }}"
            >
              <span>{{ $step['label'] }}</span>
              <span class="material-symbols-outlined" aria-hidden="true">{{ $step['icon'] }}</span>
            </button>
          @endforeach
        </div>

        <div>
          <label class="admin-label" for="catatan_admin">Catatan Admin</label>
          <textarea class="admin-input" id="catatan_admin" name="catatan_admin" rows="3" maxlength="1000" placeholder="Contoh: KTP asli dititipkan, helm dan gembok diserahkan.">{{ old('catatan_admin', $sewa['catatan_admin']) }}</textarea>
        </div>

        <div class="space-y-3">
          <button class="admin-button admin-button--primary admin-button--block" type="submit">Simpan Status Sewa</button>
          @unless (in_array($sewa['status_sewa'], ['Selesai', 'Dibatalkan'], true))
            <button
              class="admin-button admin-button--danger admin-button--block"
              type="submit"
              name="status_sewa"
              value="Dibatalkan"
              onclick="return confirm('Batalkan sewa {{ $sewa['kode'] }}? Unit sepedanya akan tersedia lagi untuk disewa.');"
            >Batalkan Sewa</button>
          @endunless
        </div>
      </form>
    </section>
  </div>
@endsection

@push('scripts')
  <script>
    const statusSewaInput = document.getElementById('status_sewa_input');
    const tombolLangkah = document.querySelectorAll('.sewa-step-btn');

    tombolLangkah.forEach(tombol => tombol.addEventListener('click', () => {
      statusSewaInput.value = tombol.dataset.stepKey;
      tombolLangkah.forEach(lain => {
        lain.classList.toggle('is-active', lain === tombol);
        lain.setAttribute('aria-pressed', lain === tombol);
      });
    }));
  </script>
@endpush
