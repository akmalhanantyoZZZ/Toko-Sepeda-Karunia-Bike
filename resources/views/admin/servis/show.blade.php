@extends('layouts.admin')

@php
  $activeMenu = 'servis';
  $tampilkanProfil = false;

  $noWa = preg_replace('/\D/', '', $service->no_wa);
  $waLink = 'https://wa.me/'.(str_starts_with($noWa, '0') ? '62'.substr($noWa, 1) : $noWa);
  $tanggalAntar = \Illuminate\Support\Carbon::parse($service->tanggal_booking)->translatedFormat('j M Y');

  $dibatalkan = $service->status_servis === 'dibatalkan';
  // Nomor tahap 0 berarti belum ada tahap yang dipilih, misalnya setelah servis dibatalkan.
  $tahapTersimpan = match ($service->status_servis) {
      'menunggu' => 1,
      'dikonfirmasi' => 2,
      'dikerjakan', 'diproses' => 3,
      'selesai_servis', 'sudah_diambil' => 4,
      default => 0,
  };
  $tahapAktif = (int) old('tahap_servis', $tahapTersimpan);
  $tahapan = [
      1 => ['label' => 'Antrean Masuk', 'badge' => 'Antrean Masuk', 'ikon' => 'inventory_2'],
      2 => ['label' => 'Cek Mekanik', 'badge' => 'Cek Mekanik', 'ikon' => 'search'],
      3 => ['label' => 'Dikerjakan', 'badge' => 'Sedang Dikerjakan', 'ikon' => 'build'],
      4 => ['label' => 'Siap Diambil', 'badge' => 'Siap Diambil', 'ikon' => 'check_circle'],
  ];

  $estimasi = rescue(
      fn () => ($tanggal = old('estimasi_selesai', $service->estimasi_selesai)) ? \Illuminate\Support\Carbon::parse($tanggal) : null,
      report: false,
  );
  $biayaServis = old('biaya_servis', $service->estimasi_biaya);
  $catatanMekanik = old('catatan_mekanik', $service->catatan_mekanik);
@endphp

@section('title', 'Kelola Servis '.$service->kode_servis)
@section('back-url', route('admin.servis.index'))
@section('header-title')
  Kelola Servis <span class="admin-topbar__code">{{ $service->kode_servis }}</span>
@endsection

@push('head')
  @include('partials.admin-tailwind')
  <link rel="stylesheet" href="{{ asset('css/admin-servis.css') }}">
@endpush

@section('header-actions')
  <a class="admin-button admin-button--outline" href="{{ $waLink }}" target="_blank" rel="noopener noreferrer">
    <span class="material-symbols-outlined" aria-hidden="true">chat</span>
    <span>Hubungi via WhatsApp</span>
  </a>
  <button class="admin-button admin-button--primary" type="submit" form="form-kelola-servis">Simpan Perubahan</button>
@endsection

@section('content')
  @include('partials.admin-errors')

  @if ($dibatalkan)
    <div class="admin-errors" role="status">Servis ini sudah dibatalkan. Pilih salah satu tahap lalu simpan untuk mengaktifkannya lagi.</div>
  @endif

  <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">
    <form id="form-kelola-servis" class="admin-card xl:col-span-7" method="POST" action="{{ route('admin.servis.update', $service) }}">
      @csrf
      @method('PUT')
      <input type="hidden" name="tahap_servis" id="tahap-servis-input" value="{{ $tahapAktif ?: '' }}">

      <dl class="admin-info grid grid-cols-1 gap-4 border-b border-line pb-4 sm:grid-cols-3">
        <div>
          <dt>Pelanggan</dt>
          <dd>{{ $service->nama_pelanggan }}</dd>
        </div>
        <div>
          <dt>Sepeda</dt>
          <dd>{{ $service->jenis_sepeda }}</dd>
        </div>
        <div>
          <dt>Tanggal Antar</dt>
          <dd>{{ $tanggalAntar }}</dd>
        </div>
        <div class="sm:col-span-3">
          <dt>Keluhan Awal</dt>
          <dd>{{ $service->keluhan }}</dd>
        </div>
      </dl>

      <div class="mt-5 space-y-5">
        <div>
          <p class="admin-label">Update Status Servis (4 Tahap)</p>
          <div class="grid grid-cols-1 gap-x-8 gap-y-2.5 sm:grid-cols-2">
            @foreach ($tahapan as $nomor => $tahap)
              <button
                type="button"
                data-step="{{ $nomor }}"
                aria-pressed="{{ $nomor === $tahapAktif ? 'true' : 'false' }}"
                @class(['step-btn servis-step', 'is-done' => $nomor < $tahapAktif, 'is-active' => $nomor === $tahapAktif])
              >{{ $nomor }}. {{ $tahap['label'] }}</button>
            @endforeach
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="admin-label" for="estimasi_selesai">Estimasi Selesai</label>
            <input class="admin-input" type="date" id="estimasi_selesai" name="estimasi_selesai" value="{{ $estimasi?->format('Y-m-d') }}">
          </div>
          <div>
            <label class="admin-label" for="biaya_servis">Biaya Servis (Rp)</label>
            <input class="admin-input" type="number" id="biaya_servis" name="biaya_servis" min="0" step="1" value="{{ $biayaServis }}" required>
          </div>
        </div>

        <div>
          <label class="admin-label" for="catatan_mekanik">Catatan Progres untuk Pelanggan</label>
          <textarea class="admin-input" id="catatan_mekanik" name="catatan_mekanik" rows="3" maxlength="1000">{{ $catatanMekanik }}</textarea>
        </div>

        @if (! $dibatalkan && $tahapTersimpan !== 4)
          <button
            class="admin-button admin-button--danger"
            type="submit"
            name="batalkan"
            value="1"
            onclick="return confirm('Batalkan servis {{ $service->kode_servis }}?');"
          >Batalkan Servis</button>
        @endif
      </div>
    </form>

    <section class="admin-card admin-card--peach xl:col-span-5">
      <div class="mb-4 flex items-center justify-between gap-3 text-xs font-semibold">
        <h2 class="uppercase text-primary">Pratinjau Cek Status Servis</h2>
        <span class="font-mono">{{ $service->kode_servis }}</span>
      </div>

      <div class="space-y-4 rounded-3xl border border-line bg-white p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h3 class="admin-card__subtitle">{{ $service->jenis_sepeda }} &mdash; {{ $service->nama_pelanggan }}</h3>
          <span id="preview-badge" class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $dibatalkan ? 'bg-red-100' : 'bg-kuning' }}">{{ $tahapan[$tahapAktif]['badge'] ?? 'Dibatalkan' }}</span>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
          @foreach ($tahapan as $nomor => $tahap)
            <div
              id="preview-step-{{ $nomor }}"
              data-ikon="{{ $tahap['ikon'] }}"
              data-badge="{{ $tahap['badge'] }}"
              @class(['servis-preview', 'is-done' => $nomor < $tahapAktif, 'is-active' => $nomor === $tahapAktif])
            >
              <span class="material-symbols-outlined" aria-hidden="true">{{ $nomor < $tahapAktif ? 'check_circle' : ($nomor === $tahapAktif ? $tahap['ikon'] : 'schedule') }}</span>
              {{ $tahap['label'] }}
            </div>
          @endforeach
        </div>

        <div class="rounded-2xl border border-line bg-warm p-3">
          <p class="text-xs font-semibold text-primary">Catatan Mekanik</p>
          <p id="preview-catatan" class="mt-1 whitespace-pre-line break-words text-sm">{{ $catatanMekanik ?: '-' }}</p>
        </div>

        <div class="flex items-center justify-between gap-3 border-t border-line pt-3 text-sm">
          <span id="preview-estimasi" class="text-muted">Estimasi: {{ $estimasi?->translatedFormat('j M Y') ?? '-' }}</span>
          <span id="preview-biaya" class="font-semibold text-primary">Rp {{ number_format((int) $biayaServis, 0, ',', '.') }}</span>
        </div>
      </div>
    </section>
  </div>
@endsection

@push('scripts')
  <script>
    const tombolTahap = document.querySelectorAll('.step-btn');

    tombolTahap.forEach(tombol => tombol.addEventListener('click', () => {
      const aktif = Number(tombol.dataset.step);
      document.getElementById('tahap-servis-input').value = aktif;

      tombolTahap.forEach(lain => {
        const nomor = Number(lain.dataset.step);
        const pratinjau = document.getElementById('preview-step-' + nomor);

        [lain, pratinjau].forEach(elemen => {
          elemen.classList.toggle('is-done', nomor < aktif);
          elemen.classList.toggle('is-active', nomor === aktif);
        });
        lain.setAttribute('aria-pressed', nomor === aktif);
        pratinjau.querySelector('.material-symbols-outlined').textContent =
          nomor < aktif ? 'check_circle' : (nomor === aktif ? pratinjau.dataset.ikon : 'schedule');
      });

      const badge = document.getElementById('preview-badge');
      badge.textContent = document.getElementById('preview-step-' + aktif).dataset.badge;
      badge.classList.replace('bg-red-100', 'bg-kuning');
    }));

    document.getElementById('biaya_servis').addEventListener('input', event => {
      document.getElementById('preview-biaya').textContent = 'Rp ' + (parseInt(event.target.value, 10) || 0).toLocaleString('id-ID');
    });

    document.getElementById('catatan_mekanik').addEventListener('input', event => {
      document.getElementById('preview-catatan').textContent = event.target.value.trim() || '-';
    });

    document.getElementById('estimasi_selesai').addEventListener('change', event => {
      const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
      const [tahun, bln, tgl] = event.target.value.split('-').map(Number);
      document.getElementById('preview-estimasi').textContent = 'Estimasi: ' + (tgl ? `${tgl} ${bulan[bln - 1]} ${tahun}` : '-');
    });
  </script>
@endpush
