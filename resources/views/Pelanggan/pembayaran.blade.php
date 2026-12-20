@extends('layouts.app')

@section('title', 'Pembayaran Pesanan — Karunia Bike Purwokerto')
@section('kembali-url', route('cek-status', ['kode' => $kode]))
@section('kembali-teks', 'Bayar Nanti')

@section('content')
  @php
    $metodeTerpilih = old('metode', $metodeAwal);
    $pesanWa = urlencode("Halo Karunia Bike, saya ingin bertanya tentang pembayaran dengan kode {$kode}.");
  @endphp

  <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-10 sm:py-10">
    <h1 class="font-headline text-headline-lg text-charcoal">Pembayaran Pesanan</h1>
    <p class="mt-1 font-body text-body-lg text-text-secondary">Pilih metode pembayaran yang tersedia untuk menyelesaikan pesanan Anda.</p>
    <p class="mt-3 inline-flex items-start gap-2 rounded-lg bg-amber-highlight px-3 py-2 font-body text-body-md text-primary-30">
      <span class="material-symbols-outlined shrink-0 text-xl" aria-hidden="true">info</span>
      <span>Halaman ini hanya simulasi. Kode QR dan nomor virtual account adalah contoh, jadi jangan mengirim uang sungguhan.</span>
    </p>

    <form action="{{ route('pembayaran.bayar', $kode) }}" method="POST" class="mt-6 grid grid-cols-1 items-start gap-8 lg:grid-cols-2">
      @csrf

      <section class="overflow-hidden rounded-xl border border-border-orange-subtle bg-surface-card shadow-sm">
        <div class="flex items-center justify-between gap-4 bg-primary-orange px-5 py-5 text-surface-card sm:px-6">
          <div>
            <p class="font-label text-label-sm">Total Tagihan • Karunia Bike Purwokerto</p>
            <p class="font-headline text-headline-md tabular-nums">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
          </div>
          <span class="shrink-0 rounded-full bg-dark-orange px-3 py-1.5 font-mono text-label-md">{{ $kode }}</span>
        </div>

        <div class="space-y-3 p-5 sm:p-6" role="radiogroup" aria-labelledby="judul-metode">
          <h2 id="judul-metode" class="pb-1 font-title text-title-md text-charcoal">Pilih Metode Pembayaran</h2>
          @foreach ($daftarMetode as $kunci => $metode)
            <label class="group relative flex min-h-[58px] cursor-pointer items-center gap-3 rounded-lg border border-border-orange-subtle px-4 py-3 transition-colors hover:border-primary-orange has-[:checked]:border-primary-orange has-[:checked]:bg-light-orange-tint has-[:checked]:ring-1 has-[:checked]:ring-primary-orange has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary-orange has-[:focus-visible]:ring-offset-2">
              <input type="radio" name="metode" value="{{ $kunci }}" data-nama="{{ $metode['nama'] }}" class="sr-only" @checked($metodeTerpilih === $kunci)>
              <span class="material-symbols-outlined text-2xl text-charcoal group-has-[:checked]:text-primary-orange" aria-hidden="true">{{ $metode['ikon'] }}</span>
              <span class="min-w-0 flex-1">
                <span class="block font-label text-label-lg text-charcoal">{{ $metode['nama'] }}</span>
                @if ($metode['keterangan'])
                  <span class="block font-body text-body-md text-text-secondary">{{ $metode['keterangan'] }}</span>
                @endif
              </span>
              <span class="material-symbols-outlined text-2xl text-text-secondary group-has-[:checked]:!hidden" aria-hidden="true">chevron_right</span>
              <span class="material-symbols-outlined !hidden text-2xl text-primary-orange group-has-[:checked]:!inline-block" aria-hidden="true">check_circle</span>
            </label>
          @endforeach
          @error('metode')
            <p class="font-body text-label-sm text-status-dibatalkan">{{ $message }}</p>
          @enderror
        </div>
      </section>

      <div class="space-y-6">
        <section id="kartu-qr" class="flex flex-col gap-5 rounded-xl border border-border-orange-subtle bg-surface-card p-5 shadow-sm sm:flex-row sm:items-center sm:p-6">
          <div class="flex h-36 w-36 shrink-0 items-center justify-center self-center rounded-lg border-2 border-border-orange-subtle bg-surface-warm">
            <span class="material-symbols-outlined text-charcoal" style="font-size: 88px;" role="img" aria-label="Contoh kode QR">qr_code_2</span>
          </div>
          <div class="min-w-0 flex-1">
            <div class="flex items-start justify-between gap-3">
              <h2 id="judul-qr" class="font-title text-title-md text-charcoal">Scan QRIS untuk Bayar</h2>
              <span id="hitung-mundur" class="shrink-0 rounded-full bg-amber-highlight px-3 py-1 font-mono text-label-md text-charcoal" role="timer">05:00</span>
            </div>
            <p id="keterangan-qr" class="mt-1.5 font-body text-body-md text-text-secondary">Buka aplikasi e-wallet atau mobile banking kamu lalu scan kode QR ini.</p>
            <span class="mt-3 inline-flex items-center gap-2 rounded-full bg-amber-highlight px-3 py-1 font-label text-label-sm text-charcoal">
              <span class="h-2 w-2 rounded-full bg-status-menunggu" aria-hidden="true"></span>
              Menunggu pembayaran
            </span>
          </div>
        </section>

        <section id="kartu-va" class="rounded-xl border border-border-orange-subtle bg-surface-card p-5 shadow-sm sm:p-6">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-title text-title-md text-charcoal">BCA Virtual Account</h2>
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-highlight px-3 py-1 font-label text-label-sm text-charcoal">
              <span class="h-2 w-2 rounded-full bg-status-menunggu" aria-hidden="true"></span>
              Menunggu pembayaran
            </span>
          </div>
          <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border-orange-subtle bg-surface-warm p-4">
            <div>
              <p class="font-label text-label-sm text-text-secondary">Nomor Virtual Account (contoh)</p>
              <p id="nomor-va" class="select-all font-mono text-title-md text-charcoal">8077 0812 3456 7890</p>
            </div>
            <button type="button" id="salin-va" class="inline-flex items-center gap-2 rounded-full border border-primary-orange bg-surface-card px-5 py-2 font-label text-label-md text-primary-orange transition-colors hover:bg-light-orange-tint">
              <span class="material-symbols-outlined text-base" aria-hidden="true">content_copy</span>
              <span id="teks-salin" aria-live="polite">Salin</span>
            </button>
          </div>
        </section>

        <div class="flex flex-col-reverse items-center justify-between gap-4 sm:flex-row">
          <a href="https://wa.me/{{ $toko->nomorWaLink() }}?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 font-label text-label-md text-charcoal transition-colors hover:text-primary-orange">
            <span class="material-symbols-outlined text-primary-orange" aria-hidden="true">chat</span>
            Tanya via WhatsApp
          </a>
          <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary-orange px-7 py-3.5 font-label text-label-md text-surface-card transition-colors hover:bg-dark-orange sm:w-auto">
            Simulasi Pembayaran Sukses
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
          </button>
        </div>
      </div>
    </form>
  </div>

  <script>
    const pilihanMetode = document.querySelectorAll('input[name="metode"]');

    function tampilkanMetode() {
      const metode = document.querySelector('input[name="metode"]:checked');
      if (!metode) {
        return;
      }

      const pakaiVa = metode.value === 'va';
      [['kartu-qr', !pakaiVa], ['kartu-va', pakaiVa]].forEach(([id, aktif]) => {
        const kartu = document.getElementById(id);
        kartu.classList.toggle('border-border-orange-subtle', !aktif);
        ['border-primary-orange', 'ring-1', 'ring-primary-orange'].forEach(kelas => kartu.classList.toggle(kelas, aktif));
      });

      document.getElementById('judul-qr').textContent = pakaiVa || metode.value === 'qris'
        ? 'Scan QRIS untuk Bayar'
        : 'Bayar dengan ' + metode.dataset.nama;
      document.getElementById('keterangan-qr').textContent = metode.value === 'kartu'
        ? 'Pada simulasi ini nomor kartu tidak diminta. Langsung klik tombol simulasi di bawah.'
        : 'Buka aplikasi e-wallet atau mobile banking kamu lalu scan kode QR ini.';
    }

    pilihanMetode.forEach(input => input.addEventListener('change', tampilkanMetode));
    tampilkanMetode();

    const batasWaktu = Date.now() + 5 * 60 * 1000;
    const penghitung = setInterval(() => {
      const sisa = Math.max(0, Math.ceil((batasWaktu - Date.now()) / 1000));
      document.getElementById('hitung-mundur').textContent =
        String(Math.floor(sisa / 60)).padStart(2, '0') + ':' + String(sisa % 60).padStart(2, '0');
      if (sisa === 0) {
        clearInterval(penghitung);
      }
    }, 1000);

    document.getElementById('salin-va').addEventListener('click', async () => {
      const nomor = document.getElementById('nomor-va');
      const teks = document.getElementById('teks-salin');
      try {
        await navigator.clipboard.writeText(nomor.textContent.replace(/\s/g, ''));
        teks.textContent = 'Tersalin!';
      } catch {
        // Kalau browser menolak menyalin otomatis, nomornya dipilihkan supaya bisa disalin manual.
        getSelection().selectAllChildren(nomor);
        teks.textContent = 'Tekan Ctrl+C';
      }
      setTimeout(() => {
        teks.textContent = 'Salin';
      }, 2000);
    });
  </script>
@endsection
