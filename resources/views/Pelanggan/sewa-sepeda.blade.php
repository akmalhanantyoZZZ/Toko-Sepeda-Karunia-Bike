@extends('layouts.app')

@section('title', 'Sewa Sepeda Harian — Karunia Bike Purwokerto')

@section('content')
  @php
    $initialRentalDays = max(1, min(30, (int) old('durasi_hari', 3)));
    $previouslySelectedBike = $rentalBikes->firstWhere('id', (int) old('product_id', 0));
    $selectedRentalBike = $previouslySelectedBike && $previouslySelectedBike->stok_sewa > 0
        ? $previouslySelectedBike
        : $selectedBike;
    $selectedBikeId = $selectedRentalBike?->id ?? '';
    $selectedImagePath = $selectedRentalBike?->primaryImage?->image_path ?? $selectedRentalBike?->gambar;
    $hasAvailableBikes = $rentalBikes->contains(fn ($bike) => $bike->stok_sewa > 0);
    $categoryLabels = \App\Models\Product::KATEGORI_SEPEDA;
  @endphp

  <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-8 sm:py-10">
    <div class="mb-4">
      <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 rounded-full border border-border-orange-subtle bg-surface-card px-4 py-2 font-label text-label-md text-charcoal shadow-sm transition-colors hover:border-primary-orange hover:bg-soft-orange-bg">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <div class="mb-8">
      <h1 class="font-headline text-headline-lg text-charcoal">Sewa Sepeda Harian</h1>
      <p class="mt-1 font-body text-body-lg text-text-secondary">Pilih unit sepeda yang tersedia, tentukan durasi hari sewa, lalu konfirmasi pesanan.</p>
    </div>

    @if (session('error'))
      <div role="alert" class="mb-5 rounded-lg border border-status-dibatalkan/30 bg-status-dibatalkan/5 p-4 font-body text-body-md text-charcoal">
        {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div role="alert" class="mb-5 rounded-lg border border-status-dibatalkan/30 bg-status-dibatalkan/5 p-4 font-body text-body-md text-charcoal">
        Periksa kembali data sewa yang Anda masukkan.
      </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
      <section id="rental-bike-grid" aria-label="Pilih sepeda sewa" class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:col-span-7">
        @forelse ($rentalBikes as $bike)
          @php
            $imagePath = $bike->primaryImage?->image_path ?? $bike->gambar;
            $bikeImage = $imagePath ? asset('storage/' . $imagePath) : '';
            $isAvailable = $bike->stok_sewa > 0;
            $isSelected = $isAvailable && (string) $bike->id === (string) $selectedBikeId;
            $categoryLabel = $categoryLabels[$bike->kategori] ?? ucfirst(str_replace('_', ' ', $bike->kategori));
          @endphp
          <article
            data-bike-id="{{ $bike->id }}"
            data-bike-name="{{ $bike->nama_produk }}"
            data-bike-price="{{ $bike->harga_sewa_per_hari }}"
            data-bike-img="{{ $bikeImage }}"
            data-bike-stock="{{ $bike->stok_sewa }}"
            class="rental-card relative flex flex-col overflow-hidden rounded-lg border bg-surface-card shadow-sm transition-colors {{ $isSelected ? 'is-selected border-2 border-primary-orange' : 'border-border-orange-subtle hover:border-primary-orange' }} {{ $isAvailable ? '' : 'opacity-75' }}"
          >
            @if ($isAvailable)
              <input
                id="rental-bike-{{ $bike->id }}"
                class="sr-only rental-bike-radio"
                type="radio"
                name="product_id"
                value="{{ $bike->id }}"
                form="rental-form"
                aria-label="Pilih {{ $bike->nama_produk }}"
                required
                @checked($isSelected)
              >
            @endif
            <span class="selected-badge {{ $isSelected ? '' : 'hidden' }} absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-full bg-primary-orange text-surface-card shadow">
              <span class="material-symbols-outlined text-base" aria-hidden="true">check</span>
            </span>
            @if ($bikeImage)
              <img src="{{ $bikeImage }}" alt="{{ $bike->nama_produk }}" class="h-44 w-full bg-surface-warm object-cover">
            @else
              <div class="flex h-44 w-full items-center justify-center bg-soft-orange-bg text-primary-orange" aria-hidden="true">
                <span class="material-symbols-outlined text-5xl">pedal_bike</span>
              </div>
            @endif
            <div class="flex flex-1 flex-col p-5">
              <div class="mb-1.5 flex items-center justify-between gap-2">
                <span class="font-label text-label-sm text-text-secondary">{{ $categoryLabel }}</span>
                <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $isAvailable ? 'bg-light-orange-tint text-primary-30' : 'bg-outline-subtle text-text-secondary' }}">
                  {{ $isAvailable ? 'Tersedia (' . $bike->stok_sewa . ')' : 'Sedang Disewa' }}
                </span>
              </div>
              <h2 class="font-title text-title-md text-charcoal">{{ $bike->nama_produk }}</h2>
              <p class="mb-4 mt-1 font-title text-title-lg tabular-nums text-primary-orange">
                Rp {{ number_format((int) $bike->harga_sewa_per_hari, 0, ',', '.') }}
                <span class="font-body text-body-md text-text-secondary">/ hari</span>
              </p>
              @if ($isAvailable)
                <button
                  type="button"
                  onclick="selectRentalBike(this)"
                  class="select-bike-btn mt-auto w-full rounded-md px-4 py-2.5 font-label text-label-md transition-colors {{ $isSelected ? 'border border-primary-orange bg-light-orange-tint text-primary-orange' : 'border border-primary-orange text-primary-orange hover:bg-light-orange-tint' }}"
                >
                  {{ $isSelected ? 'Dipilih' : 'Pilih Sepeda' }}
                </button>
              @else
                <button type="button" disabled class="mt-auto w-full cursor-not-allowed rounded-md bg-outline-subtle py-2.5 font-label text-label-md text-text-secondary">Sedang Disewa</button>
              @endif
            </div>
          </article>
        @empty
          <div class="rounded-xl border border-border-orange-subtle bg-surface-card p-6 font-body text-body-md text-text-secondary sm:col-span-2">
            Belum ada sepeda yang tersedia untuk disewa.
          </div>
        @endforelse
      </section>

      <form id="rental-form" action="{{ route('sewa.store') }}" method="POST" class="space-y-5 rounded-xl border border-border-orange-subtle bg-surface-card p-5 shadow-sm sm:p-7 lg:sticky lg:top-28 lg:col-span-5">
        @csrf
        <h2 class="font-title text-title-lg text-charcoal">Form Sewa Sepeda</h2>

        <div class="flex items-center gap-3 rounded-md border border-border-orange-subtle bg-surface-warm p-3">
          @if ($selectedImagePath)
            <img id="selected-bike-img" src="{{ asset('storage/' . $selectedImagePath) }}" alt="{{ $selectedRentalBike?->nama_produk ?? 'Sepeda pilihan' }}" class="h-12 w-16 rounded object-cover">
            <div id="selected-bike-placeholder" class="hidden h-12 w-16 items-center justify-center rounded bg-soft-orange-bg text-primary-orange" aria-hidden="true">
              <span class="material-symbols-outlined">pedal_bike</span>
            </div>
          @else
            <img id="selected-bike-img" src="" alt="" class="hidden h-12 w-16 rounded object-cover">
            <div id="selected-bike-placeholder" class="flex h-12 w-16 items-center justify-center rounded bg-soft-orange-bg text-primary-orange" aria-hidden="true">
              <span class="material-symbols-outlined">pedal_bike</span>
            </div>
          @endif
          <div class="min-w-0">
            <span class="block font-label text-label-sm text-text-secondary">Sepeda dipilih</span>
            <span id="selected-bike-name" class="font-title text-title-md text-charcoal">{{ $selectedRentalBike?->nama_produk ?? 'Pilih sepeda yang tersedia' }}</span>
          </div>
        </div>
        @error('product_id')
          <p class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</p>
        @enderror

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-charcoal">Nama Lengkap</span>
          <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', auth()->user()?->name ?? '') }}" required readonly class="rounded-md border border-outline-subtle bg-surface-warm px-4 py-2.5 text-body-md text-charcoal">
          @error('nama_lengkap')
            <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
          @enderror
        </label>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-charcoal">Nomor WhatsApp</span>
            <input
              type="tel"
              name="no_wa"
              value="{{ old('no_wa', auth()->user()?->no_wa ?? '') }}"
              autocomplete="tel"
              maxlength="20"
              required
              class="rounded-md border border-outline-subtle px-4 py-2.5 text-body-md focus:border-primary-orange focus:ring-primary-orange"
            >
            @error('no_wa')
              <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
            @enderror
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-charcoal">Tanggal Mulai Sewa</span>
            <input
              id="rental-start-date"
              type="date"
              name="tanggal_mulai"
              value="{{ old('tanggal_mulai', now()->toDateString()) }}"
              min="{{ now()->toDateString() }}"
              required
              onchange="updateRentalSummary()"
              class="rounded-md border border-outline-subtle px-3 py-2.5 text-body-md focus:border-primary-orange focus:ring-primary-orange"
            >
            @error('tanggal_mulai')
              <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
            @enderror
          </label>
        </div>

        <div>
          <span class="mb-2 block font-label text-label-md text-charcoal">Durasi Sewa</span>
          <div id="duration-chips" class="mb-3 flex flex-wrap items-center gap-2">
            @foreach ([1, 2, 3, 5, 7] as $days)
              <button
                type="button"
                data-days="{{ $days }}"
                onclick="setRentalDays({{ $days }})"
                class="duration-chip rounded-full px-3 py-1.5 font-label text-label-sm transition-colors {{ $initialRentalDays === $days ? 'bg-primary-orange text-surface-card' : 'border border-border-orange-subtle text-charcoal' }}"
              >
                {{ $days }} hari
              </button>
            @endforeach
          </div>
          <div class="inline-flex h-10 w-40 items-center justify-between rounded-md border border-outline-subtle bg-surface-warm px-2">
            <button type="button" onclick="changeRentalDays(-1)" aria-label="Kurangi hari" class="flex h-8 w-8 items-center justify-center rounded transition-colors hover:bg-light-orange-tint"><span class="material-symbols-outlined text-base" aria-hidden="true">remove</span></button>
            <input id="rental-duration" type="number" name="durasi_hari" value="{{ $initialRentalDays }}" min="1" max="30" required aria-label="Durasi sewa dalam hari" oninput="syncRentalDaysFromInput()" class="w-12 border-0 bg-transparent p-0 text-center font-title text-title-md tabular-nums text-charcoal focus:ring-0">
            <button type="button" onclick="changeRentalDays(1)" aria-label="Tambah hari" class="flex h-8 w-8 items-center justify-center rounded transition-colors hover:bg-light-orange-tint"><span class="material-symbols-outlined text-base" aria-hidden="true">add</span></button>
          </div>
          @error('durasi_hari')
            <p class="mt-1 font-body text-label-sm text-status-dibatalkan">{{ $message }}</p>
          @enderror
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-charcoal">Metode Pembayaran</span>
          <select name="metode_pembayaran" required class="rounded-md border border-outline-subtle px-4 py-2.5 text-body-md focus:border-primary-orange focus:ring-primary-orange">
            <option value="">Pilih metode pembayaran</option>
            @foreach (['QRIS', 'Transfer Bank BCA', 'Bayar di Toko'] as $metode)
              <option value="{{ $metode }}" @selected(old('metode_pembayaran') === $metode)>{{ $metode }}</option>
            @endforeach
          </select>
          @error('metode_pembayaran')
            <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
          @enderror
        </label>

        <div class="space-y-2 rounded-lg border border-border-orange-subtle bg-light-orange-tint p-4 text-body-md">
          <div class="flex justify-between gap-3"><span class="text-primary-30">Harga per hari</span><span id="summary-daily-price" class="font-semibold tabular-nums text-charcoal">Rp {{ number_format((int) ($selectedRentalBike?->harga_sewa_per_hari ?? 0), 0, ',', '.') }}</span></div>
          <div class="flex justify-between gap-3"><span class="text-primary-30">Durasi</span><span id="summary-duration" class="font-semibold tabular-nums text-charcoal">{{ $initialRentalDays }} hari</span></div>
          <div class="flex justify-between gap-3"><span class="text-primary-30">Tanggal selesai</span><span id="summary-end-date" class="font-semibold text-charcoal">{{ now()->addDays($initialRentalDays)->translatedFormat('d M Y') }}</span></div>
          <div class="flex items-center justify-between gap-3 border-t border-border-orange-subtle pt-2">
            <span class="font-title text-title-md text-charcoal">Total</span>
            <span id="summary-total-price" class="font-headline text-headline-md tabular-nums text-primary-orange">Rp {{ number_format((int) ($selectedRentalBike?->harga_sewa_per_hari ?? 0) * $initialRentalDays, 0, ',', '.') }}</span>
          </div>
        </div>

        <button type="submit" @disabled(!$hasAvailableBikes || !auth()->check()) class="w-full rounded-md bg-primary-orange px-6 py-3.5 font-label text-label-lg text-surface-card transition-colors hover:bg-dark-orange disabled:cursor-not-allowed disabled:opacity-60">
          Pesan Sekarang
        </button>
        @guest
          <p class="text-center font-body text-label-sm text-text-secondary">
            Silakan <a href="{{ route('login') }}" class="font-label text-primary-orange underline">masuk</a> ke akun Anda untuk memesan sepeda.
          </p>
        @endguest
        <p class="text-center font-body text-label-sm text-text-secondary">
          Setelah memesan, simpan kode sewa dan konfirmasi pembayaran melalui WhatsApp.
        </p>
      </form>
    </div>
  </div>

  <script>
    const rentalDurationInput = document.getElementById('rental-duration');
    let currentDailyPrice = Number(document.querySelector('#rental-bike-grid .rental-card.is-selected')?.dataset.bikePrice || 0);
    let currentDays = Number(rentalDurationInput.value) || 1;

    function formatRupiah(amount) {
      return 'Rp ' + amount.toLocaleString('id-ID');
    }

    function selectRentalBike(buttonEl) {
      const selectedCard = buttonEl.closest('.rental-card');
      if (!selectedCard || Number(selectedCard.dataset.bikeStock) < 1) {
        return;
      }

      document.querySelectorAll('#rental-bike-grid .rental-card').forEach(card => {
        card.classList.remove('is-selected', 'border-2', 'border-primary-orange');
        card.classList.add('border', 'border-border-orange-subtle', 'hover:border-primary-orange');

        const badge = card.querySelector('.selected-badge');
        if (badge) {
          badge.classList.add('hidden');
        }

        const button = card.querySelector('.select-bike-btn');
        if (button) {
          button.textContent = 'Pilih Sepeda';
          button.className = 'select-bike-btn mt-auto w-full rounded-md border border-primary-orange px-4 py-2.5 font-label text-label-md text-primary-orange transition-colors hover:bg-light-orange-tint';
        }
      });

      selectedCard.classList.remove('border', 'border-border-orange-subtle', 'hover:border-primary-orange');
      selectedCard.classList.add('is-selected', 'border-2', 'border-primary-orange');
      selectedCard.querySelector('.selected-badge')?.classList.remove('hidden');
      buttonEl.textContent = 'Dipilih';
      buttonEl.className = 'select-bike-btn mt-auto w-full rounded-md border border-primary-orange bg-light-orange-tint px-4 py-2.5 font-label text-label-md text-primary-orange transition-colors';

      const bikeName = selectedCard.dataset.bikeName;
      const bikeImage = selectedCard.dataset.bikeImg;
      currentDailyPrice = Number(selectedCard.dataset.bikePrice);
      selectedCard.querySelector('.rental-bike-radio').checked = true;
      document.getElementById('selected-bike-name').textContent = bikeName;

      const imageElement = document.getElementById('selected-bike-img');
      const placeholder = document.getElementById('selected-bike-placeholder');
      if (bikeImage) {
        imageElement.src = bikeImage;
        imageElement.alt = bikeName;
        imageElement.classList.remove('hidden');
        placeholder.classList.add('hidden');
        placeholder.classList.remove('flex');
      } else {
        imageElement.classList.add('hidden');
        placeholder.classList.remove('hidden');
        placeholder.classList.add('flex');
      }

      updateRentalSummary();
    }

    function setRentalDays(days) {
      currentDays = Math.min(30, Math.max(1, days));
      updateRentalSummary();
    }

    function changeRentalDays(delta) {
      setRentalDays(currentDays + delta);
    }

    function syncRentalDaysFromInput() {
      const days = Number(rentalDurationInput.value);
      if (Number.isInteger(days) && days >= 1 && days <= 30) {
        currentDays = days;
        updateRentalSummary();
      }
    }

    function updateRentalSummary() {
      rentalDurationInput.value = currentDays;
      document.getElementById('summary-daily-price').textContent = formatRupiah(currentDailyPrice);
      document.getElementById('summary-duration').textContent = currentDays + ' hari';
      document.getElementById('summary-total-price').textContent = formatRupiah(currentDailyPrice * currentDays);

      document.querySelectorAll('#duration-chips .duration-chip').forEach(chip => {
        const chipDays = Number(chip.dataset.days);
        chip.className = chipDays === currentDays
          ? 'duration-chip rounded-full bg-primary-orange px-3 py-1.5 font-label text-label-sm text-surface-card transition-colors'
          : 'duration-chip rounded-full border border-border-orange-subtle px-3 py-1.5 font-label text-label-sm text-charcoal transition-colors';
      });

      const startValue = document.getElementById('rental-start-date').value;
      if (startValue) {
        const [year, month, day] = startValue.split('-').map(Number);
        const endDate = new Date(year, month - 1, day);
        endDate.setDate(endDate.getDate() + currentDays);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        document.getElementById('summary-end-date').textContent =
          endDate.getDate() + ' ' + months[endDate.getMonth()] + ' ' + endDate.getFullYear();
      }
    }

    updateRentalSummary();
  </script>
@endsection
