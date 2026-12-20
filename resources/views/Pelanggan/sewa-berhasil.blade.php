@extends('layouts.app')

@section('title', 'Sewa Berhasil — Karunia Bike Purwokerto')

@section('content')
  @php
    $tanggalMulai = \Illuminate\Support\Carbon::parse($rental->tanggal_mulai ?? now());
    $tanggalSelesai = $tanggalMulai->copy()->addDays((int) ($rental->durasi_hari ?? 0));
    $statusSewa = $rental->status_sewa ?? 'menunggu_bayar';
    $statusPembayaran = $rental->status_pembayaran ?? 'menunggu';
    $isCancelled = in_array($statusSewa, ['dibatalkan', 'ditolak'], true);
    $statusLabel = match ($statusSewa) {
        'siap_diambil' => 'Dikonfirmasi · Siap Diambil',
        'sedang_disewa' => 'Sedang Disewa',
        'selesai' => 'Selesai',
        'dibatalkan', 'ditolak' => 'Dibatalkan',
        default => $statusPembayaran === 'kedaluwarsa'
            ? 'Pembayaran Kedaluwarsa'
            : ($statusPembayaran === 'lunas' ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran'),
    };
    $statusPembayaranLabel = match ($statusPembayaran) {
        'lunas' => 'Lunas',
        'kedaluwarsa' => 'Pembayaran Kedaluwarsa',
        default => 'Menunggu Pembayaran',
    };
    $statusColor = $isCancelled || $statusPembayaran === 'kedaluwarsa'
        ? 'bg-status-dibatalkan/10 text-status-dibatalkan'
        : ($statusPembayaran === 'lunas'
            ? 'bg-status-selesai/10 text-status-selesai'
            : 'bg-amber-highlight text-primary-30');
    $tahapanSewa = [
        ['key' => 'menunggu_bayar', 'title' => '1. ' . ($statusPembayaran === 'lunas' ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran'), 'description' => $statusPembayaran === 'lunas' ? 'Pembayaran diterima' : 'Langkah saat ini'],
        ['key' => 'siap_diambil', 'title' => '2. Dikonfirmasi', 'description' => 'Menunggu admin'],
        ['key' => 'sedang_disewa', 'title' => '3. Sedang Disewa', 'description' => 'Unit diambil'],
        ['key' => 'selesai', 'title' => '4. Selesai', 'description' => 'Unit dikembalikan'],
    ];
    $urutanStatus = ['menunggu_bayar', 'siap_diambil', 'sedang_disewa', 'selesai'];
    $indeksSewa = array_search($statusSewa, $urutanStatus, true);
    $metodePembayaran = $rental->metode_pembayaran ?? '-';
    $kodeSewa = $rental->kode_sewa ?? '-';
    $pesanWa = urlencode("Halo Karunia Bike, saya ingin konfirmasi sewa sepeda dengan kode {$kodeSewa}.");
  @endphp

  <div class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-8 sm:py-10">
    <div class="mb-6">
      <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 rounded-full border border-border-orange-subtle bg-surface-card px-4 py-2 font-label text-label-md text-charcoal shadow-sm transition-colors hover:border-primary-orange hover:bg-soft-orange-bg">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <main class="space-y-4 pb-8">
      <section class="rounded-xl border border-border-orange-subtle bg-surface-card p-5 text-center shadow-sm sm:p-8">
        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-light-orange-tint text-primary-orange">
          <span class="material-symbols-outlined text-3xl" aria-hidden="true">task_alt</span>
        </div>
        <h1 class="font-headline text-headline-lg text-charcoal">
          {{ $isCancelled ? 'Status Sewa Dibatalkan' : 'Pesanan Sewa Tersimpan' }}
        </h1>
        <p class="mx-auto mt-2 max-w-2xl font-body text-body-md text-text-secondary">
          {{ $isCancelled ? 'Sewa ini telah dibatalkan. Hubungi Karunia Bike jika Anda memerlukan bantuan.' : 'Booking sewa sepeda Anda berhasil dicatat. '.($statusPembayaran === 'lunas' ? 'Pembayaran sudah kami terima, simpan kode booking ini.' : 'Simpan kode booking ini dan selesaikan pembayarannya.') }}
        </p>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
          <span class="rounded-full bg-light-orange-tint px-3 py-1 font-mono text-label-md font-semibold text-charcoal">{{ $kodeSewa }}</span>
          <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-label text-label-sm {{ $statusColor }}">
            <span class="h-2 w-2 rounded-full bg-current" aria-hidden="true"></span>
            {{ $statusLabel }}
          </span>
        </div>

        <dl class="mt-6 grid grid-cols-2 gap-4 rounded-lg border border-border-orange-subtle bg-surface-warm p-4 text-left sm:grid-cols-5 sm:gap-3 sm:p-5">
          <div>
            <dt class="font-label text-label-sm text-text-secondary">Sepeda</dt>
            <dd class="font-label text-label-md text-charcoal">{{ $rental->product?->nama_produk ?? 'Sepeda' }}</dd>
          </div>
          <div>
            <dt class="font-label text-label-sm text-text-secondary">Nama</dt>
            <dd class="font-label text-label-md text-charcoal">{{ $rental->user?->name ?? 'Pelanggan' }}</dd>
          </div>
          <div>
            <dt class="font-label text-label-sm text-text-secondary">Tanggal Mulai</dt>
            <dd class="font-label text-label-md text-charcoal">{{ $tanggalMulai->translatedFormat('d M Y') }}</dd>
          </div>
          <div>
            <dt class="font-label text-label-sm text-text-secondary">Durasi</dt>
            <dd class="font-label text-label-md text-charcoal">{{ $rental->durasi_hari ?? 0 }} hari</dd>
          </div>
          <div class="col-span-2 sm:col-span-1">
            <dt class="font-label text-label-sm text-text-secondary">Total</dt>
            <dd class="font-title text-title-md text-primary-orange">Rp {{ number_format((int) ($rental->total_harga ?? 0), 0, ',', '.') }}</dd>
          </div>
        </dl>

        <div class="mt-5 grid gap-3 text-left sm:grid-cols-2">
          <div class="rounded-lg border border-border-orange-subtle p-4">
            <p class="font-label text-label-sm text-text-secondary">Metode Pembayaran</p>
            <p class="font-label text-label-md text-charcoal">{{ $metodePembayaran }}</p>
          </div>
          <div class="rounded-lg border border-border-orange-subtle p-4">
            <p class="font-label text-label-sm text-text-secondary">Status Pembayaran</p>
            <p class="font-label text-label-md text-charcoal">{{ $statusPembayaranLabel }}</p>
          </div>
        </div>

        @if (!$isCancelled && $statusPembayaran !== 'kedaluwarsa')
          <div class="mt-6 text-left">
            <h2 class="mb-3 font-title text-title-md text-charcoal">Tahapan Sewa</h2>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
              @foreach ($tahapanSewa as $index => $tahap)
                @php
                  $tahapSelesai = $indeksSewa !== false && $index < $indeksSewa;
                  $tahapAktif = $index === $indeksSewa;
                  $tahapClass = $tahapAktif
                      ? 'border-2 border-primary-orange bg-amber-highlight'
                      : ($tahapSelesai
                          ? 'border border-border-orange-subtle bg-light-orange-tint'
                          : 'border border-outline-subtle bg-surface-warm opacity-70');
                @endphp
                <div class="flex min-h-20 flex-col gap-1 rounded-lg p-3 {{ $tahapClass }}">
                  <p class="font-label text-label-md text-charcoal">{{ $tahap['title'] }}</p>
                  <p class="font-body text-label-sm {{ $tahapAktif ? 'text-primary-orange' : 'text-text-secondary' }}">
                    @if ($tahap['key'] === 'sedang_disewa')
                      {{ $tanggalMulai->translatedFormat('d M') }} – {{ $tanggalSelesai->translatedFormat('d M Y') }}
                    @else
                      {{ $tahap['description'] }}
                    @endif
                  </p>
                </div>
              @endforeach
            </div>
          </div>
        @elseif ($statusPembayaran === 'kedaluwarsa')
          <p class="mt-5 rounded-lg border border-status-dibatalkan/25 bg-status-dibatalkan/5 p-4 text-left font-body text-body-md text-charcoal">
            Pembayaran telah kedaluwarsa. Hubungi Karunia Bike untuk menanyakan langkah selanjutnya.
          </p>
        @endif

        <p class="mt-5 font-body text-body-md text-text-secondary">
          Hubungi kami melalui WhatsApp untuk persiapan pengambilan sepeda.
        </p>
        <div class="mt-5 flex flex-col justify-center gap-3 sm:flex-row">
          @include('partials.tombol-bayar', ['transaksi' => $rental])
          <a href="{{ route('cek-status', ['kode' => $kodeSewa]) }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-primary-orange px-6 py-3 font-label text-label-md text-white transition-colors hover:bg-dark-orange">
            Cek Status Sewa
          </a>
          <a href="https://wa.me/{{ $toko->nomorWaLink() }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full border border-primary-orange px-6 py-3 font-label text-label-md text-primary-orange transition-colors hover:bg-light-orange-tint">
            <span class="material-symbols-outlined text-base" aria-hidden="true">chat</span>
            Konfirmasi via WhatsApp
          </a>
        </div>
      </section>
    </main>
  </div>
@endsection
