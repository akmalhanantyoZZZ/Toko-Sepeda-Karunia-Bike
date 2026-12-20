@extends('layouts.app')

@section('title', 'Cek Status Transaksi — Karunia Bike Purwokerto')

@section('content')
  <div class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-8 sm:py-10">
    <div class="mb-6">
      <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 rounded-full border border-border-orange-subtle bg-surface-card px-4 py-2 font-label text-label-md text-charcoal shadow-sm transition-colors hover:border-primary-orange hover:bg-soft-orange-bg">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    <header class="mb-8 flex flex-col items-center gap-2 text-center">
      <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-highlight px-3.5 py-1 font-label text-label-sm text-primary-30">
        <span class="material-symbols-outlined text-sm" aria-hidden="true">manage_search</span>
        Pelacakan Transaksi
      </span>
      <h1 class="pt-1 font-headline text-headline-lg text-charcoal">Cek Status Pesanan &amp; Sewa</h1>
      <p class="max-w-2xl font-body text-body-md text-text-secondary">
        Masukkan kode transaksi untuk melihat perkembangan pesanan, sewa sepeda, atau servis Anda.
      </p>
    </header>

    <form action="{{ route('cek-status.search') }}" method="POST" class="mb-4 rounded-xl border border-border-orange-subtle bg-surface-card p-4 shadow-sm sm:p-6">
      @csrf
      <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[1fr_1.2fr_auto]">
        <label for="kode" class="flex flex-col gap-2 font-label text-label-md text-charcoal">
          <span>Kode Transaksi / Booking</span>
          <input
            id="kode"
            name="kode"
            type="text"
            value="{{ old('kode', $kode ?? '') }}"
            placeholder="Contoh: SW-ABCDE, BL-ABCDE, atau SV-ABCDE"
            autocomplete="off"
            class="min-w-0 rounded-md border border-outline-subtle bg-surface-warm px-4 py-3 font-mono text-body-md uppercase text-charcoal placeholder:font-body placeholder:normal-case placeholder:text-text-secondary focus:border-primary-orange focus:ring-primary-orange"
            required
          >
          @error('kode')
            <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
          @enderror
        </label>
        <label for="no_wa" class="flex flex-col gap-2 font-label text-label-md text-charcoal">
          <span>Nomor WhatsApp</span>
          <input
            id="no_wa"
            name="no_wa"
            type="tel"
            value="{{ old('no_wa', $noWa ?? auth()->user()?->no_wa ?? '') }}"
            placeholder="08xx-xxxx-xxxx"
            autocomplete="tel"
            maxlength="20"
            class="min-w-0 rounded-md border border-outline-subtle bg-surface-warm px-4 py-3 font-body text-body-md text-charcoal placeholder:text-text-secondary focus:border-primary-orange focus:ring-primary-orange"
            required
          >
          @error('no_wa')
            <span class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</span>
          @enderror
        </label>
        <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-primary-orange px-6 py-3 font-label text-label-md text-white transition-colors hover:bg-dark-orange">
          <span class="material-symbols-outlined text-base" aria-hidden="true">search</span>
          Cek Status
        </button>
      </div>
      <p class="mt-2 font-body text-label-sm text-text-secondary">Masukkan kode dan nomor WhatsApp yang digunakan saat transaksi dibuat.</p>
    </form>

    @if (!empty($notFound))
      <div role="status" class="mb-4 flex items-start gap-3 rounded-xl border border-status-dibatalkan/30 bg-status-dibatalkan/5 p-4 text-body-md text-charcoal">
        <span class="material-symbols-outlined text-status-dibatalkan" aria-hidden="true">error</span>
        <p>Kode <span class="font-mono font-semibold">{{ $kode ?? '-' }}</span> dan nomor WhatsApp tidak cocok dengan transaksi. Periksa kembali keduanya.</p>
      </div>
    @endif

    @if (!empty($hasil))
      @php
        $kodeHasil = $hasil->kode_order ?? $hasil->kode_sewa ?? $hasil->kode_servis ?? $kode ?? '-';
        $statusAktif = match ($tipe ?? '') {
            'rental' => $hasil->status_sewa ?? '',
            'order' => $hasil->status_pesanan ?? '',
            'service' => $hasil->status_servis ?? '',
            default => '',
        };
        $statusPembayaranLabel = match ($hasil->status_pembayaran ?? '') {
            'menunggu' => 'Menunggu Pembayaran',
            'lunas' => 'Lunas',
            'kedaluwarsa' => 'Pembayaran Kedaluwarsa',
            'belum_lunas' => 'Belum Lunas',
            'lunas_di_toko' => 'Lunas di Toko',
            default => ucfirst(str_replace('_', ' ', $hasil->status_pembayaran ?? '-')),
        };
        $statusLabel = match ($statusAktif) {
            'menunggu_bayar' => ($hasil->status_pembayaran ?? '') === 'lunas' ? 'Menunggu Konfirmasi' : $statusPembayaranLabel,
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'menunggu' => 'Antrean Masuk',
            'siap_diambil' => 'Dikonfirmasi · Siap Diambil',
            'sedang_disewa' => 'Sedang Disewa',
            'diproses' => 'Sedang Diproses',
            'dikonfirmasi' => 'Cek Mekanik',
            'dikerjakan' => 'Sedang Dikerjakan',
            'dikirim' => 'Dalam Pengiriman',
            'selesai' => 'Selesai',
            'selesai_servis' => 'Siap Diambil',
            'sudah_diambil' => 'Selesai · Sudah Diambil',
            'dibatalkan', 'ditolak' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $statusAktif ?: 'Status belum tersedia')),
        };
        $statusDibatalkan = in_array($statusAktif, ['dibatalkan', 'ditolak'], true);
        $badgeClass = $statusDibatalkan || ($hasil->status_pembayaran ?? '') === 'kedaluwarsa'
            ? 'bg-status-dibatalkan/10 text-status-dibatalkan'
            : (in_array($statusAktif, ['selesai', 'selesai_servis', 'sudah_diambil'], true)
                ? 'bg-status-selesai/10 text-status-selesai'
                : 'bg-amber-highlight text-primary-30');
      @endphp

      <section aria-labelledby="hasil-status" class="mb-10 rounded-xl border border-border-orange-subtle bg-surface-card p-5 shadow-sm sm:p-7">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
          <div class="min-w-0">
            <div class="mb-2 flex flex-wrap items-center gap-2">
              <span class="rounded-md bg-light-orange-tint px-2.5 py-1 font-mono text-label-sm font-semibold text-charcoal">{{ $kodeHasil }}</span>
              <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-label text-label-sm {{ $badgeClass }}">
                <span class="h-2 w-2 rounded-full bg-current" aria-hidden="true"></span>
                {{ $statusLabel }}
              </span>
            </div>
            <h2 id="hasil-status" class="font-headline text-headline-md text-charcoal">
              @if (($tipe ?? '') === 'rental')
                {{ $hasil->product?->nama_produk ?? 'Sewa Sepeda' }} — {{ $hasil->user?->name ?? 'Pelanggan' }}
              @elseif (($tipe ?? '') === 'order')
                Status Pesanan Anda
              @else
                {{ $hasil->jenis_sepeda }} — {{ $hasil->nama_pelanggan ?? $hasil->user?->name ?? 'Pelanggan' }}
              @endif
            </h2>
          </div>

          @if (($tipe ?? '') === 'rental')
            <div class="shrink-0 sm:text-right">
              <p class="font-label text-label-sm text-text-secondary">Total Sewa ({{ $hasil->durasi_hari ?? 0 }} Hari)</p>
              <p class="font-headline text-headline-md text-primary-orange">Rp {{ number_format((int) ($hasil->total_harga ?? 0), 0, ',', '.') }}</p>
            </div>
          @elseif (($tipe ?? '') === 'order')
            <div class="shrink-0 sm:text-right">
              <p class="font-label text-label-sm text-text-secondary">Total Pesanan</p>
              <p class="font-headline text-headline-md text-primary-orange">Rp {{ number_format((int) ($hasil->total_harga ?? 0), 0, ',', '.') }}</p>
            </div>
          @elseif (($tipe ?? '') === 'service')
            <div class="shrink-0 sm:text-right">
              <p class="font-label text-label-sm text-text-secondary">Estimasi Selesai</p>
              <p class="font-title text-title-md text-primary-orange">{{ $hasil->estimasi_selesai ? \Illuminate\Support\Carbon::parse($hasil->estimasi_selesai)->translatedFormat('j M Y') : 'Belum ditentukan' }}</p>
            </div>
          @endif
        </div>

        @if (($tipe ?? '') === 'rental')
          @php
            $tanggalMulai = \Illuminate\Support\Carbon::parse($hasil->tanggal_mulai);
            $tanggalSelesai = $tanggalMulai->copy()->addDays((int) ($hasil->durasi_hari ?? 0));
            $tahapanSewa = [
                ['key' => 'menunggu_bayar', 'title' => '1. ' . (($hasil->status_pembayaran ?? '') === 'lunas' ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran'), 'description' => ($hasil->status_pembayaran ?? '') === 'lunas' ? 'Pembayaran diterima' : 'Menunggu pembayaran'],
                ['key' => 'siap_diambil', 'title' => '2. Dikonfirmasi', 'description' => 'Siap diambil di toko'],
                ['key' => 'sedang_disewa', 'title' => '3. Sedang Disewa', 'description' => $tanggalMulai->translatedFormat('d M') . ' – ' . $tanggalSelesai->translatedFormat('d M Y')],
                ['key' => 'selesai', 'title' => '4. Selesai', 'description' => 'Unit dikembalikan'],
            ];
            $indeksSewa = array_search($statusAktif, array_column($tahapanSewa, 'key'), true);
          @endphp

          @if ($statusDibatalkan || ($hasil->status_pembayaran ?? '') === 'kedaluwarsa')
            <div class="mt-5 rounded-lg border border-status-dibatalkan/25 bg-status-dibatalkan/5 p-4 font-body text-body-md text-charcoal">
              @if ($statusDibatalkan)
                Transaksi sewa ini dibatalkan. Hubungi Karunia Bike jika Anda membutuhkan informasi lebih lanjut.
              @else
                Pembayaran sewa telah kedaluwarsa. Silakan hubungi Karunia Bike untuk menanyakan langkah selanjutnya.
              @endif
            </div>
          @else
            @include('partials.tahapan-status', ['tahapan' => $tahapanSewa, 'indeksAktif' => $indeksSewa])
          @endif

          <div class="mt-5 flex flex-col gap-4 border-t border-border-orange-subtle pt-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-body text-body-md text-text-secondary">
              Mulai {{ $tanggalMulai->translatedFormat('d M Y') }} · {{ $hasil->durasi_hari ?? 0 }} hari · Pembayaran: {{ $statusPembayaranLabel }}
            </p>
            @php
              $pesanWa = urlencode("Halo Karunia Bike, saya ingin menanyakan status sewa dengan kode {$kodeHasil}.");
            @endphp
            <a href="https://wa.me/{{ $toko->nomorWaLink() }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-md bg-primary-orange px-5 py-3 font-label text-label-md text-white transition-colors hover:bg-dark-orange">
              <span class="material-symbols-outlined text-base" aria-hidden="true">chat</span>
              Tanya via WhatsApp
            </a>
          </div>
        @elseif (($tipe ?? '') === 'order')
          @php
            $itemsPesanan = $hasil->items ?? collect();
            $labelPesanan = [
                'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                'diproses' => 'Sedang Diproses',
                'dikirim' => 'Dalam Pengiriman',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Dibatalkan',
                'ditolak' => 'Ditolak',
            ];
          @endphp
          <dl class="mt-5 grid gap-4 rounded-lg border border-border-orange-subtle bg-surface-warm p-4 sm:grid-cols-2">
            <div>
              <dt class="font-label text-label-sm text-text-secondary">Produk</dt>
              <dd class="font-label text-label-md text-charcoal">{{ $itemsPesanan->map(fn ($item) => ($item->product?->nama_produk ?? 'Produk') . ' (x' . ($item->qty ?? 0) . ')')->implode(', ') ?: '-' }}</dd>
            </div>
            <div>
              <dt class="font-label text-label-sm text-text-secondary">Pengiriman</dt>
              <dd class="font-label text-label-md text-charcoal">{{ $hasil->alamat_pengiriman ?? '-' }}</dd>
            </div>
            <div>
              <dt class="font-label text-label-sm text-text-secondary">Pembayaran</dt>
              <dd class="font-label text-label-md text-charcoal">{{ $statusPembayaranLabel }}</dd>
            </div>
            <div>
              <dt class="font-label text-label-sm text-text-secondary">Status Pesanan</dt>
              <dd class="font-label text-label-md text-charcoal">{{ $labelPesanan[$statusAktif] ?? $statusLabel }}</dd>
            </div>
            @if ($hasil->nomor_resi)
              <div>
                <dt class="font-label text-label-sm text-text-secondary">Nomor Resi / Kurir Toko</dt>
                <dd class="font-mono text-body-md font-semibold text-charcoal">{{ $hasil->nomor_resi }}</dd>
              </div>
            @endif
          </dl>
        @elseif (($tipe ?? '') === 'service')
          @php
            $tanggalAntar = \Illuminate\Support\Carbon::parse($hasil->tanggal_booking);
            $indeksServis = match ($statusAktif) {
                'menunggu' => 0,
                'dikonfirmasi' => 1,
                'dikerjakan' => 2,
                'selesai_servis', 'sudah_diambil' => 3,
                default => false,
            };
            $tahapanServis = [
                ['title' => '1. Antrean Masuk', 'description' => 'Antar ' . $tanggalAntar->translatedFormat('j M')],
                ['title' => '2. Cek Mekanik', 'description' => 'Pemeriksaan sepeda'],
                ['title' => '3. Dikerjakan', 'description' => 'Perbaikan di bengkel'],
                ['title' => '4. Siap Diambil', 'description' => match ($statusAktif) {
                    'selesai_servis' => 'Silakan ambil di toko',
                    'sudah_diambil' => 'Sudah diambil',
                    default => 'Menunggu selesai',
                }],
            ];
            $pesanWa = urlencode("Halo Karunia Bike, saya ingin menanyakan servis dengan kode {$kodeHasil}.");
          @endphp

          @if ($statusDibatalkan)
            <div class="mt-5 rounded-lg border border-status-dibatalkan/25 bg-status-dibatalkan/5 p-4 font-body text-body-md text-charcoal">
              Servis ini dibatalkan. Hubungi Karunia Bike jika Anda membutuhkan informasi lebih lanjut.
            </div>
          @else
            @include('partials.tahapan-status', ['tahapan' => $tahapanServis, 'indeksAktif' => $indeksServis])
          @endif

          <dl class="mt-5 grid gap-4 rounded-lg border border-border-orange-subtle bg-surface-warm p-4 sm:grid-cols-[2fr_1fr]">
            <div>
              <dt class="font-label text-label-sm text-text-secondary">Keluhan Pelanggan</dt>
              <dd class="font-body text-body-md text-charcoal">{{ $hasil->keluhan }}</dd>
            </div>
            <div class="sm:text-right">
              <dt class="font-label text-label-sm text-text-secondary">Tanggal Antar</dt>
              <dd class="font-label text-label-md text-charcoal">{{ $tanggalAntar->translatedFormat('j M Y') }}</dd>
            </div>
            <div>
              <dt class="font-label text-label-sm text-text-secondary">Catatan Mekanik</dt>
              <dd class="whitespace-pre-line font-body text-body-md text-charcoal">{{ $hasil->catatan_mekanik ?: 'Belum ada catatan' }}</dd>
            </div>
            <div class="sm:text-right">
              <dt class="font-label text-label-sm text-text-secondary">Biaya Servis</dt>
              <dd class="font-label text-label-md text-charcoal">{{ $hasil->estimasi_biaya > 0 ? 'Rp '.number_format($hasil->estimasi_biaya, 0, ',', '.').' · '.$statusPembayaranLabel : 'Belum ditentukan' }}</dd>
            </div>
          </dl>

          <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="max-w-xl font-body text-body-md text-text-secondary">
              Biaya servis dibicarakan dan dibayar langsung via WhatsApp atau di bengkel setelah pengerjaan selesai.
            </p>
            <a href="https://wa.me/{{ $toko->nomorWaLink() }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-primary-orange px-5 py-3 font-label text-label-md text-white transition-colors hover:bg-dark-orange">
              <span class="material-symbols-outlined text-base" aria-hidden="true">chat</span>
              Tanya via WhatsApp
            </a>
          </div>
        @endif

        @if (in_array($tipe, ['order', 'rental'], true))
          @include('partials.tombol-bayar', ['transaksi' => $hasil, 'kelas' => 'mt-5 w-full sm:w-auto'])
        @endif
      </section>
    @endif

    @auth
      <section aria-labelledby="riwayat-transaksi" class="space-y-4 pb-8">
        <div>
          <h2 id="riwayat-transaksi" class="font-headline text-headline-md text-charcoal">Riwayat Transaksi Saya</h2>
          <p class="mt-1 font-body text-body-md text-text-secondary">Pilih transaksi untuk melihat status terbarunya.</p>
        </div>

        @if (($myRentals ?? collect())->isNotEmpty())
          <div class="overflow-hidden rounded-xl border border-border-orange-subtle bg-surface-card">
            <h3 class="border-b border-border-orange-subtle px-5 py-3 font-title text-title-md text-charcoal">Sewa Sepeda</h3>
            <ul class="divide-y divide-border-orange-subtle">
              @foreach ($myRentals->take(5) as $myRental)
                <li>
                  <a href="{{ route('cek-status', ['kode' => $myRental->kode_sewa ?? '']) }}" class="flex flex-col gap-1 px-5 py-4 transition-colors hover:bg-surface-warm sm:flex-row sm:items-center sm:justify-between">
                    <span class="font-label text-label-md text-charcoal">{{ $myRental->kode_sewa ?? '-' }} · {{ $myRental->product?->nama_produk ?? 'Sepeda' }}</span>
                    <span class="font-body text-body-md text-text-secondary">{{ ucfirst(str_replace('_', ' ', $myRental->status_sewa ?? 'menunggu_bayar')) }}</span>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (($myOrders ?? collect())->isNotEmpty())
          <div class="overflow-hidden rounded-xl border border-border-orange-subtle bg-surface-card">
            <h3 class="border-b border-border-orange-subtle px-5 py-3 font-title text-title-md text-charcoal">Pesanan</h3>
            <ul class="divide-y divide-border-orange-subtle">
              @foreach ($myOrders->take(5) as $myOrder)
                <li>
                  <a href="{{ route('cek-status', ['kode' => $myOrder->kode_order ?? '']) }}" class="flex flex-col gap-1 px-5 py-4 transition-colors hover:bg-surface-warm sm:flex-row sm:items-center sm:justify-between">
                    <span class="font-label text-label-md text-charcoal">{{ $myOrder->kode_order ?? '-' }}</span>
                    <span class="font-body text-body-md text-text-secondary">{{ ucfirst(str_replace('_', ' ', $myOrder->status_pesanan ?? 'menunggu_konfirmasi')) }}</span>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (($myServices ?? collect())->isNotEmpty())
          <div class="overflow-hidden rounded-xl border border-border-orange-subtle bg-surface-card">
            <h3 class="border-b border-border-orange-subtle px-5 py-3 font-title text-title-md text-charcoal">Booking Servis</h3>
            <ul class="divide-y divide-border-orange-subtle">
              @foreach ($myServices->take(5) as $myService)
                <li>
                  <a href="{{ route('cek-status', ['kode' => $myService->kode_servis ?? '']) }}" class="flex flex-col gap-1 px-5 py-4 transition-colors hover:bg-surface-warm sm:flex-row sm:items-center sm:justify-between">
                    <span class="font-label text-label-md text-charcoal">{{ $myService->kode_servis ?? '-' }} · {{ $myService->jenis_sepeda ?? 'Servis Sepeda' }}</span>
                    <span class="font-body text-body-md text-text-secondary">{{ ucfirst(str_replace('_', ' ', $myService->status_servis ?? 'menunggu')) }}</span>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (($myRentals ?? collect())->isEmpty() && ($myOrders ?? collect())->isEmpty() && ($myServices ?? collect())->isEmpty())
          <div class="rounded-xl border border-border-orange-subtle bg-surface-card p-6 text-center font-body text-body-md text-text-secondary">
            Belum ada transaksi yang dapat ditampilkan.
          </div>
        @endif
      </section>
    @endauth
  </div>
@endsection
