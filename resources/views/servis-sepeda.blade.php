@extends('layouts.app')

@section('title', 'Servis Sepeda — Karunia Bike Purwokerto')

@section('content')
  <div class="max-w-7xl w-full mx-auto px-10 py-10 space-y-10">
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

    <div class="grid grid-cols-12 gap-8 items-start">
      <!-- Form Booking Servis -->
      <section class="col-span-7 bg-surface-card rounded-xl border border-border-orange-subtle p-8 shadow-sm space-y-5">
        <div class="grid grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Nama Lengkap</span>
            <input id="service-name" type="text" value="Alin" class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">No. WhatsApp</span>
            <input id="service-phone" type="tel" value="0812-3456-7890" class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
          </label>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Jenis Sepeda</span>
            <input id="service-bike" type="text" value="Polygon Xtrada 7" class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md">Tanggal Antar</span>
            <input id="service-date" type="date" value="2026-12-08" class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">
          </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Keluhan Sepeda</span>
          <textarea id="service-complaint" rows="3" class="rounded-md border border-outline-subtle px-4 py-2.5 focus:border-primary-orange focus:ring-primary-orange">Rem cakram belakang berdecit saat mengerem dan operan gigi belakang kurang presisi di tanjakan.</textarea>
        </label>

        <button type="button" onclick="submitServiceBooking()" class="w-full py-3.5 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg transition-colors">
          Kirim Permintaan Servis
        </button>
      </section>

      <!-- Side Card + Post-Submit Success Card -->
      <div class="col-span-5 space-y-6">
        <aside class="bg-light-orange-tint rounded-xl border border-border-orange-subtle p-6 space-y-3">
          <h2 class="font-title text-title-md text-charcoal">Alur Servis Karunia Bike</h2>
          <p class="font-body text-body-md text-primary-30">1. Kirim form keluhan &amp; terima kode servis (SV-0007).</p>
          <p class="font-body text-body-md text-primary-30">2. Antar sepeda ke toko &amp; pantau 4 tahap progres di Cek Status.</p>
          <p class="font-body text-body-md text-primary-30">3. Biaya servis dibayar langsung lewat WhatsApp atau di bengkel setelah selesai.</p>
        </aside>

        <!-- Post-Submit Success Card -->
        <section id="service-success-card" class="bg-surface-card rounded-xl border-2 border-primary-orange p-6 shadow-sm text-center space-y-4 transition-all">
          <span id="service-code-badge" class="px-3 py-1 rounded-full bg-light-orange-tint font-mono text-label-md font-semibold text-charcoal inline-block">SV-0007</span>
          <h2 id="service-success-title" class="font-title text-title-lg text-charcoal">Permintaan Servis Terkirim</h2>
          <p id="service-success-desc" class="font-body text-body-md text-text-secondary">Simpan kode ini untuk memantau progres servis</p>
          <div class="grid grid-cols-2 gap-3 pt-2">
            <a href="{{ url('/cek-status') }}" class="py-3 px-4 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-sm transition-colors">Cek Status Servis</a>
            <a id="service-wa-link" href="https://wa.me/6281227004455" target="_blank" rel="noopener noreferrer" class="py-3 px-4 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-sm inline-flex items-center justify-center gap-1.5 transition-colors">
              <svg class="w-4 h-4 fill-current text-surface-card" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Z"></path></svg>
              <span>Konfirmasi via WA</span>
            </a>
          </div>
        </section>
      </div>
    </div>
  </div>

  <script>
    const OWNER_WA_NUMBER = '6281227004455';

    function buildServiceWaUrl(code) {
      const name = document.getElementById('service-name').value.trim() || '-';
      const phone = document.getElementById('service-phone').value.trim() || '-';
      const bike = document.getElementById('service-bike').value.trim() || '-';
      const date = document.getElementById('service-date').value || '-';
      const complaint = document.getElementById('service-complaint').value.trim() || '-';

      const message =
        `Halo Karunia Bike Purwokerto, saya ingin konfirmasi booking servis sepeda:\n` +
        `• Kode Servis: ${code}\n` +
        `• Nama: ${name}\n` +
        `• No. WA: ${phone}\n` +
        `• Jenis Sepeda: ${bike}\n` +
        `• Tanggal Antar: ${date}\n` +
        `• Keluhan: ${complaint}`;

      return `https://wa.me/${OWNER_WA_NUMBER}?text=${encodeURIComponent(message)}`;
    }

    function submitServiceBooking() {
      const name = document.getElementById('service-name').value.trim();
      const phone = document.getElementById('service-phone').value.trim();
      const bike = document.getElementById('service-bike').value.trim();
      const complaint = document.getElementById('service-complaint').value.trim();

      if (!name || !phone || !bike || !complaint) {
        alert('Mohon lengkapi Nama, No. WhatsApp, Jenis Sepeda, dan Keluhan terlebih dahulu.');
        return;
      }

      const randomNum = String(Math.floor(1000 + Math.random() * 9000));
      const newCode = 'SV-' + randomNum;

      document.getElementById('service-code-badge').textContent = newCode;
      document.getElementById('service-success-desc').textContent =
        `Booking atas nama ${name} (${bike}) berhasil dicatat. Simpan kode ${newCode} untuk memantau progres servis.`;
      document.getElementById('service-wa-link').href = buildServiceWaUrl(newCode);

      const card = document.getElementById('service-success-card');
      card.classList.add('ring-4', 'ring-light-orange-tint');
      card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      setTimeout(() => card.classList.remove('ring-4', 'ring-light-orange-tint'), 1200);
    }

    document.addEventListener('DOMContentLoaded', function () {
      const initialCode = document.getElementById('service-code-badge').textContent.trim();
      document.getElementById('service-wa-link').href = buildServiceWaUrl(initialCode);
    });
  </script>
@endsection