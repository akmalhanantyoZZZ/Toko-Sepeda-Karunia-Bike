@extends('layouts.app')

@section('title', 'Sewa Sepeda Harian — Karunia Bike Purwokerto')

@section('content')
  <div class="max-w-7xl w-full mx-auto px-10 py-10">
    <div class="mb-4">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <div class="mb-8">
      <h1 class="font-headline text-headline-lg text-charcoal">Sewa Sepeda Harian</h1>
      <p class="font-body text-body-lg text-text-secondary mt-1">Pilih unit sepeda yang tersedia, tentukan durasi hari sewa, lalu konfirmasi pesanan via WhatsApp.</p>
    </div>

    <div class="grid grid-cols-12 gap-8 items-start">
      <!-- Left ~60% (7 cols): Rental Bike Grid -->
      <section id="rental-bike-grid" class="col-span-7 grid grid-cols-2 gap-5 items-stretch">
        <!-- Selected Card -->
        <article
          data-bike-name="Polygon Xtrada 7"
          data-bike-price="50000"
          data-bike-img="https://lh3.googleusercontent.com/aida/ALJJyrB0bQ2UGisrVawf7Rz_cdFh-9Dlz97lmy1vX0jry7hv7ZK61knO7S6GPECRjPCnsF25x9hRpAM69Y2WMdw9B4MY7E8-b17uWASLbX5gHqT9VuUdqMl7ElZORbPdIdwO1gAT5npPl36g4Q4YuYrnSuosdoVrvl1PV7kO6GaiTYsIGxgsAzSdoH6L7aByjPNgdI1PD1q7tTCxTBTg7EX6Tdi1LlLVg_hIBuaFnK9YkxnVcodF6vfqEakIB6g"
          class="rental-card bg-surface-card rounded-lg border-2 border-primary-orange shadow-sm overflow-hidden flex flex-col relative transition-colors">
          <span class="selected-badge absolute top-3 right-3 w-7 h-7 rounded-full bg-primary-orange text-surface-card flex items-center justify-center shadow">
            <span class="material-symbols-outlined text-base">check</span>
          </span>
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrB0bQ2UGisrVawf7Rz_cdFh-9Dlz97lmy1vX0jry7hv7ZK61knO7S6GPECRjPCnsF25x9hRpAM69Y2WMdw9B4MY7E8-b17uWASLbX5gHqT9VuUdqMl7ElZORbPdIdwO1gAT5npPl36g4Q4YuYrnSuosdoVrvl1PV7kO6GaiTYsIGxgsAzSdoH6L7aByjPNgdI1PD1q7tTCxTBTg7EX6Tdi1LlLVg_hIBuaFnK9YkxnVcodF6vfqEakIB6g" alt="Polygon Xtrada 7" class="w-full h-44 object-cover bg-surface-warm">
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center justify-between mb-1.5">
              <span class="font-label text-label-sm text-text-secondary">MTB</span>
              <span class="px-2.5 py-0.5 rounded-full bg-light-orange-tint text-primary-30 font-label text-label-sm">Tersedia</span>
            </div>
            <h2 class="font-title text-title-md text-charcoal">Polygon Xtrada 7</h2>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-1 mb-4">Rp 50.000 <span class="font-body text-body-md text-text-secondary">/ hari</span></p>
            <button type="button" onclick="selectRentalBike(this)" class="select-bike-btn mt-auto w-full py-2.5 rounded-md bg-light-orange-tint border border-primary-orange text-primary-orange font-label text-label-md transition-colors">Dipilih</button>
          </div>
        </article>

        <!-- Available Card -->
        <article
          data-bike-name="United Trifold 8S"
          data-bike-price="45000"
          data-bike-img="https://lh3.googleusercontent.com/aida/ALJJyrA0Ho82m5omULM1YnP17ckgudBCzU0kqgdrD273p95TjkkYyAcYuGjmLu6VW1nJ1Y5qgB7sOIygeCyBTM2FG0PA0CFgg0qlTGkKWFAdDfZCAwRXlofujkKO6X1Fl7CXsuRMrUu3m9m0gTKHs0OF8hJ6WZxOFkg9Mf-71ma84SyBZKmnG7Z3GAfqOMfJpSq4xxcnoOH43jezx04_i-PpMnCOpTbzREL9EcTDwqVFUdQZye558sAuemrwr_qg8vXK"
          class="rental-card bg-surface-card rounded-lg border border-border-orange-subtle hover:border-primary-orange shadow-sm overflow-hidden flex flex-col relative transition-colors">
          <span class="selected-badge hidden absolute top-3 right-3 w-7 h-7 rounded-full bg-primary-orange text-surface-card flex items-center justify-center shadow">
            <span class="material-symbols-outlined text-base">check</span>
          </span>
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrA0Ho82m5omULM1YnP17ckgudBCzU0kqgdrD273p95TjkkYyAcYuGjmLu6VW1nJ1Y5qgB7sOIygeCyBTM2FG0PA0CFgg0qlTGkKWFAdDfZCAwRXlofujkKO6X1Fl7CXsuRMrUu3m9m0gTKHs0OF8hJ6WZxOFkg9Mf-71ma84SyBZKmnG7Z3GAfqOMfJpSq4xxcnoOH43jezx04_i-PpMnCOpTbzREL9EcTDwqVFUdQZye558sAuemrwr_qg8vXK" alt="United Trifold 8S" class="w-full h-44 object-cover bg-surface-warm">
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center justify-between mb-1.5">
              <span class="font-label text-label-sm text-text-secondary">Sepeda Lipat</span>
              <span class="px-2.5 py-0.5 rounded-full bg-light-orange-tint text-primary-30 font-label text-label-sm">Tersedia</span>
            </div>
            <h2 class="font-title text-title-md text-charcoal">United Trifold 8S</h2>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-1 mb-4">Rp 45.000 <span class="font-body text-body-md text-text-secondary">/ hari</span></p>
            <button type="button" onclick="selectRentalBike(this)" class="select-bike-btn mt-auto w-full py-2.5 rounded-md border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-md transition-colors">Pilih Sepeda</button>
          </div>
        </article>

        <!-- Rented Card -->
        <article class="bg-surface-card rounded-lg border border-outline-subtle shadow-sm overflow-hidden flex flex-col opacity-75">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrA9dBtAM3bySxHdyT6nFwXDaLXF6G7Dmy5cZ5JlyNk2tmHCjYi0s2TXH6jdMB6B6IVyjIiXbnPsbPkAJMryuJfXfE9vNOtHAO_Hr8ahaEWGQ2daFPIEeF34u84c08sPukkvqZlgENeTfgPlQ7yhIK8_LJGPZibHNwv7SDViWbW5es-NHske5jiLSBsJ9I7Qd90cnKqo8HzXNMg0id53o4qLxX5WcpaRhxKWhl95_QvE82YdNba1CwKV-85ZdNo" alt="Polygon Strattos S5" class="w-full h-44 object-cover bg-surface-warm">
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center justify-between mb-1.5">
              <span class="font-label text-label-sm text-text-secondary">Road Bike</span>
              <span class="px-2.5 py-0.5 rounded-full bg-outline-subtle text-charcoal font-label text-label-sm">Sedang Disewa</span>
            </div>
            <h2 class="font-title text-title-md text-charcoal">Polygon Strattos S5</h2>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-1 mb-4">Rp 95.000 <span class="font-body text-body-md text-text-secondary">/ hari</span></p>
            <button type="button" disabled class="mt-auto w-full py-2.5 rounded-md bg-outline-subtle text-text-secondary font-label text-label-md cursor-not-allowed">Sedang Disewa</button>
          </div>
        </article>

        <!-- Available Card -->
        <article
          data-bike-name="Polygon Kalosi Lanes E-Bike"
          data-bike-price="110000"
          data-bike-img="https://lh3.googleusercontent.com/aida/ALJJyrAjUj9_Fi6oSfwMeAcAqrH3ERQkB8AUBQvH8Fbu57CFYoP1JMn2is6YTEVtmgRkMGh0c7LhjIczkHMmJXx8Re4ihBX8hzRLr9PlLkNr8IXIuhgkfl2Qi3eHAm9zVCC_sbeDrHnDH_1VIjWrSv7vyk9540T5rALr1w-Gqvjq4rrGhLuPqWINs8v0V27TJljDbcUdDYBRGsffxdlD2FzD0ihzOF1p37E-Fb8gFmEzl4pPRaUWM3oii9zu39SzIQ"
          class="rental-card bg-surface-card rounded-lg border border-border-orange-subtle hover:border-primary-orange shadow-sm overflow-hidden flex flex-col relative transition-colors">
          <span class="selected-badge hidden absolute top-3 right-3 w-7 h-7 rounded-full bg-primary-orange text-surface-card flex items-center justify-center shadow">
            <span class="material-symbols-outlined text-base">check</span>
          </span>
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrAjUj9_Fi6oSfwMeAcAqrH3ERQkB8AUBQvH8Fbu57CFYoP1JMn2is6YTEVtmgRkMGh0c7LhjIczkHMmJXx8Re4ihBX8hzRLr9PlLkNr8IXIuhgkfl2Qi3eHAm9zVCC_sbeDrHnDH_1VIjWrSv7vyk9540T5rALr1w-Gqvjq4rrGhLuPqWINs8v0V27TJljDbcUdDYBRGsffxdlD2FzD0ihzOF1p37E-Fb8gFmEzl4pPRaUWM3oii9zu39SzIQ" alt="Polygon Kalosi Lanes E-Bike" class="w-full h-44 object-cover bg-surface-warm">
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center justify-between mb-1.5">
              <span class="font-label text-label-sm text-text-secondary">Listrik</span>
              <span class="px-2.5 py-0.5 rounded-full bg-light-orange-tint text-primary-30 font-label text-label-sm">Tersedia</span>
            </div>
            <h2 class="font-title text-title-md text-charcoal">Polygon Kalosi Lanes E-Bike</h2>
            <p class="font-title text-title-lg text-primary-orange tabular-nums mt-1 mb-4">Rp 110.000 <span class="font-body text-body-md text-text-secondary">/ hari</span></p>
            <button type="button" onclick="selectRentalBike(this)" class="select-bike-btn mt-auto w-full py-2.5 rounded-md border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-md transition-colors">Pilih Sepeda</button>
          </div>
        </article>
      </section>

      <!-- Right ~40% (5 cols): Sticky Form Sewa Sepeda -->
      <aside class="col-span-5 bg-surface-card rounded-xl border border-border-orange-subtle p-7 shadow-sm sticky top-28 space-y-5">
        <h2 class="font-title text-title-lg text-charcoal">Form Sewa Sepeda</h2>

        <!-- Mini Selected Bike Summary -->
        <div class="flex items-center gap-3 p-3 rounded-md bg-surface-warm border border-border-orange-subtle">
          <img id="selected-bike-img" src="https://lh3.googleusercontent.com/aida/ALJJyrB0bQ2UGisrVawf7Rz_cdFh-9Dlz97lmy1vX0jry7hv7ZK61knO7S6GPECRjPCnsF25x9hRpAM69Y2WMdw9B4MY7E8-b17uWASLbX5gHqT9VuUdqMl7ElZORbPdIdwO1gAT5npPl36g4Q4YuYrnSuosdoVrvl1PV7kO6GaiTYsIGxgsAzSdoH6L7aByjPNgdI1PD1q7tTCxTBTg7EX6Tdi1LlLVg_hIBuaFnK9YkxnVcodF6vfqEakIB6g" alt="Polygon Xtrada 7" class="w-16 h-12 rounded object-cover">
          <div>
            <span class="font-label text-label-sm text-text-secondary block">Sepeda dipilih</span>
            <span id="selected-bike-name" class="font-title text-title-md text-charcoal">Polygon Xtrada 7</span>
          </div>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-charcoal">Nama Lengkap</span>
          <input type="text" value="Alin" class="rounded-md border border-outline-subtle px-4 py-2.5 text-body-md focus:border-primary-orange focus:ring-primary-orange">
        </label>

        <div class="grid grid-cols-2 gap-3">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-charcoal">Nomor WhatsApp</span>
            <input type="tel" value="0812-3456-7890" class="rounded-md border border-outline-subtle px-4 py-2.5 text-body-md focus:border-primary-orange focus:ring-primary-orange">
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-charcoal">Tanggal Mulai Sewa</span>
            <input id="rental-start-date" type="date" value="2026-12-05" onchange="updateRentalSummary()" class="rounded-md border border-outline-subtle px-3 py-2.5 text-body-md focus:border-primary-orange focus:ring-primary-orange">
          </label>
        </div>

        <!-- Durasi Sewa Chips + Stepper -->
        <div>
          <span class="font-label text-label-md text-charcoal block mb-2">Durasi Sewa</span>
          <div id="duration-chips" class="flex flex-wrap items-center gap-2 mb-3">
            <button type="button" data-days="1" onclick="setRentalDays(1)" class="duration-chip px-3 py-1.5 rounded-full border border-border-orange-subtle text-charcoal font-label text-label-sm transition-colors">1 hari</button>
            <button type="button" data-days="2" onclick="setRentalDays(2)" class="duration-chip px-3 py-1.5 rounded-full border border-border-orange-subtle text-charcoal font-label text-label-sm transition-colors">2 hari</button>
            <button type="button" data-days="3" onclick="setRentalDays(3)" class="duration-chip px-3 py-1.5 rounded-full bg-primary-orange text-surface-card font-label text-label-sm transition-colors">3 hari</button>
            <button type="button" data-days="5" onclick="setRentalDays(5)" class="duration-chip px-3 py-1.5 rounded-full border border-border-orange-subtle text-charcoal font-label text-label-sm transition-colors">5 hari</button>
            <button type="button" data-days="7" onclick="setRentalDays(7)" class="duration-chip px-3 py-1.5 rounded-full border border-border-orange-subtle text-charcoal font-label text-label-sm transition-colors">7 hari</button>
          </div>
          <div class="inline-flex items-center justify-between w-40 rounded-md border border-outline-subtle bg-surface-warm h-10 px-2">
            <button type="button" onclick="changeRentalDays(-1)" aria-label="Kurangi hari" class="w-8 h-8 rounded hover:bg-light-orange-tint flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-base">remove</span></button>
            <span id="rental-days-display" class="font-title text-title-md text-charcoal tabular-nums">3</span>
            <button type="button" onclick="changeRentalDays(1)" aria-label="Tambah hari" class="w-8 h-8 rounded hover:bg-light-orange-tint flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-base">add</span></button>
          </div>
        </div>

        <!-- Summary Box -->
        <div class="bg-light-orange-tint rounded-lg border border-border-orange-subtle p-4 space-y-2 text-body-md">
          <div class="flex justify-between"><span class="text-primary-30">Harga per hari</span><span id="summary-daily-price" class="font-semibold text-charcoal tabular-nums">Rp 50.000</span></div>
          <div class="flex justify-between"><span class="text-primary-30">Durasi</span><span id="summary-duration" class="font-semibold text-charcoal tabular-nums">3 hari</span></div>
          <div class="flex justify-between"><span class="text-primary-30">Tanggal selesai</span><span id="summary-end-date" class="font-semibold text-charcoal">8 Des 2026</span></div>
          <div class="flex justify-between items-center pt-2 border-t border-border-orange-subtle">
            <span class="font-title text-title-md text-charcoal">Total</span>
            <span id="summary-total-price" class="font-headline text-headline-md text-primary-orange tabular-nums">Rp 150.000</span>
          </div>
        </div>

        <a href="{{ url('/sewa-berhasil') }}" class="block w-full text-center py-3.5 px-6 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg transition-colors">
          Pesan Sekarang
        </a>
        <p class="font-body text-label-sm text-text-secondary text-center">
          Setelah memesan, kamu akan diarahkan ke WhatsApp untuk konfirmasi dan pembayaran.
        </p>
      </aside>
    </div>
  </div>

  <script>
    let currentDailyPrice = 50000;
    let currentDays = 3;

    function formatRupiah(amount) {
      return 'Rp ' + amount.toLocaleString('id-ID');
    }

    function selectRentalBike(buttonEl) {
      const selectedCard = buttonEl.closest('.rental-card');
      if (!selectedCard) return;

      document.querySelectorAll('#rental-bike-grid .rental-card').forEach(card => {
        card.classList.remove('border-2', 'border-primary-orange');
        card.classList.add('border', 'border-border-orange-subtle', 'hover:border-primary-orange');

        const badge = card.querySelector('.selected-badge');
        if (badge) badge.classList.add('hidden');

        const btn = card.querySelector('.select-bike-btn');
        if (btn) {
          btn.textContent = 'Pilih Sepeda';
          btn.className = 'select-bike-btn mt-auto w-full py-2.5 rounded-md border border-primary-orange text-primary-orange hover:bg-light-orange-tint font-label text-label-md transition-colors';
        }
      });

      selectedCard.classList.remove('border', 'border-border-orange-subtle', 'hover:border-primary-orange');
      selectedCard.classList.add('border-2', 'border-primary-orange');

      const activeBadge = selectedCard.querySelector('.selected-badge');
      if (activeBadge) activeBadge.classList.remove('hidden');

      buttonEl.textContent = 'Dipilih';
      buttonEl.className = 'select-bike-btn mt-auto w-full py-2.5 rounded-md bg-light-orange-tint border border-primary-orange text-primary-orange font-label text-label-md transition-colors';

      const name = selectedCard.dataset.bikeName;
      const img = selectedCard.dataset.bikeImg;
      currentDailyPrice = parseInt(selectedCard.dataset.bikePrice, 10);

      document.getElementById('selected-bike-name').textContent = name;
      const imgEl = document.getElementById('selected-bike-img');
      imgEl.src = img;
      imgEl.alt = name;

      updateRentalSummary();
    }

    function setRentalDays(days) {
      currentDays = Math.max(1, days);
      updateRentalSummary();
    }

    function changeRentalDays(delta) {
      currentDays = Math.max(1, currentDays + delta);
      updateRentalSummary();
    }

    function updateRentalSummary() {
      document.getElementById('rental-days-display').textContent = currentDays;
      document.getElementById('summary-daily-price').textContent = formatRupiah(currentDailyPrice);
      document.getElementById('summary-duration').textContent = currentDays + ' hari';
      document.getElementById('summary-total-price').textContent = formatRupiah(currentDailyPrice * currentDays);

      document.querySelectorAll('#duration-chips .duration-chip').forEach(chip => {
        const chipDays = parseInt(chip.dataset.days, 10);
        if (chipDays === currentDays) {
          chip.className = 'duration-chip px-3 py-1.5 rounded-full bg-primary-orange text-surface-card font-label text-label-sm transition-colors';
        } else {
          chip.className = 'duration-chip px-3 py-1.5 rounded-full border border-border-orange-subtle text-charcoal font-label text-label-sm transition-colors';
        }
      });

      const startVal = document.getElementById('rental-start-date').value;
      if (startVal) {
        const [y, m, d] = startVal.split('-').map(Number);
        const endDate = new Date(y, m - 1, d);
        endDate.setDate(endDate.getDate() + currentDays);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        document.getElementById('summary-end-date').textContent =
          endDate.getDate() + ' ' + months[endDate.getMonth()] + ' ' + endDate.getFullYear();
      }
    }
  </script>
@endsection