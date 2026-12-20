@extends('layouts.app')

@section('title', 'Akun Saya — Karunia Bike Purwokerto')

@section('content')
  @php
    $warnaStatus = [
      'menunggu' => ['bg-status-menunggu/15', 'bg-status-menunggu'],
      'dikonfirmasi' => ['bg-status-dikonfirmasi/15', 'bg-status-dikonfirmasi'],
      'berlangsung' => ['bg-status-berlangsung/15', 'bg-status-berlangsung'],
      'selesai' => ['bg-status-selesai/15', 'bg-status-selesai'],
      'dibatalkan' => ['bg-status-dibatalkan/15', 'bg-status-dibatalkan'],
    ];
    $pengguna = auth()->user();
  @endphp

  <div class="max-w-7xl w-full mx-auto px-4 sm:px-10 py-10">
    <div class="mb-8">
      <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
        <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
      </a>
    </div>

    @if (session('success'))
      <div role="status" class="mb-4 flex items-center gap-2 rounded-lg border border-status-selesai/30 bg-status-selesai/10 px-4 py-3 font-label text-label-md text-charcoal">
        <span class="material-symbols-outlined text-xl text-status-selesai" aria-hidden="true">check_circle</span>
        {{ session('success') }}
      </div>
    @endif

    <section class="mb-8 flex flex-wrap items-center justify-between gap-6 rounded-lg border border-outline-subtle bg-surface-card p-8 shadow-sm" aria-label="Profil">
      <div class="flex min-w-0 items-center gap-5">
        <img src="{{ asset('images/admin-produk/profile-photo.png') }}" alt="" class="h-20 w-20 shrink-0 rounded-full border-2 border-primary-orange object-cover">
        <div class="min-w-0">
          <h1 class="break-words font-headline text-headline-lg text-charcoal">{{ $pengguna->name }}</h1>
          <p class="break-words font-body text-body-lg text-text-secondary">{{ $pengguna->email }}</p>
        </div>
      </div>

      <form action="{{ route('akun.update-no-wa') }}" method="POST">
        @csrf
        @method('PUT')
        <label for="no_wa" class="mb-1 block font-label text-label-sm text-text-secondary">No. WhatsApp</label>
        <div class="flex flex-wrap items-center gap-3">
          <input id="no_wa" name="no_wa" type="tel" value="{{ old('no_wa', $pengguna->no_wa) }}" placeholder="08xx-xxxx-xxxx" autocomplete="tel" maxlength="20" required class="w-56 rounded-md border border-outline-subtle bg-surface-card px-4 py-2 font-body text-body-md text-charcoal focus:border-primary-orange focus:ring-primary-orange">
          <button type="submit" class="rounded-full bg-primary-orange px-5 py-2.5 font-label text-label-md text-surface-card transition-colors hover:bg-dark-orange">Simpan No. WA</button>
        </div>
        @error('no_wa')
          <p class="mt-1 font-body text-label-sm text-status-dibatalkan">{{ $message }}</p>
        @enderror
      </form>
    </section>

    <section aria-labelledby="judul-riwayat">
      <div class="mb-5 flex items-center justify-between gap-4 border-b border-outline-subtle pb-4">
        <div>
          <h2 id="judul-riwayat" class="font-headline text-headline-md text-charcoal">Semua Riwayat</h2>
          <p class="font-body text-body-md text-text-secondary">Menampilkan seluruh riwayat pesanan beli, penyewaan sepeda, dan servis bengkel Anda.</p>
        </div>
        <span class="shrink-0 rounded-full bg-light-orange-tint px-3.5 py-1.5 font-label text-label-sm text-primary-30">{{ $riwayat->count() }} Aktivitas</span>
      </div>

      @if ($riwayat->isEmpty())
        <div class="rounded-lg border border-outline-subtle bg-surface-card p-10 text-center">
          <span class="material-symbols-outlined mx-auto mb-2 !block text-4xl text-primary-orange" aria-hidden="true">receipt_long</span>
          <h3 class="font-title text-title-lg text-charcoal">Belum ada riwayat</h3>
          <p class="mb-5 mt-1 font-body text-body-md text-text-secondary">Pesanan, sewa, dan servis Anda akan muncul di sini.</p>
          <a href="{{ route('katalog.sepeda') }}" class="inline-block rounded-full bg-primary-orange px-6 py-2.5 font-label text-label-md text-surface-card transition-colors hover:bg-dark-orange">Lihat Sepeda</a>
        </div>
      @else
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
          @foreach ($riwayat as $item)
            @php
              $servisBerjalan = $item['jenis'] === 'Servis' && ! in_array($item['warna'], ['selesai', 'dibatalkan'], true);
              $sudahSelesai = in_array($item['warna'], ['selesai', 'dibatalkan'], true);
            @endphp
            <article class="flex flex-col rounded-lg border border-outline-subtle bg-surface-card p-6 shadow-sm">
              <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                  <span class="rounded-full bg-light-orange-tint px-2.5 py-0.5 font-label text-label-sm text-primary-30">{{ $item['jenis'] }}</span>
                  <span class="font-mono text-mono-md font-semibold text-charcoal">{{ $item['kode'] }}</span>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-label text-label-sm text-charcoal {{ $warnaStatus[$item['warna']][0] }}">
                  <span class="h-2 w-2 rounded-full {{ $warnaStatus[$item['warna']][1] }}" aria-hidden="true"></span>
                  {{ $item['status'] }}
                </span>
              </div>
              <h3 class="font-title text-title-md text-charcoal">{{ $item['judul'] }}</h3>
              <p class="mt-1 font-body text-body-md text-text-secondary">{{ $item['keterangan'] }}</p>
              <p class="mb-5 mt-3 font-title text-title-lg tabular-nums {{ $sudahSelesai ? 'text-charcoal' : 'text-dark-orange' }}">
                {{ $item['biaya'] > 0 ? 'Rp '.number_format($item['biaya'], 0, ',', '.') : 'Biaya belum ditentukan' }}
              </p>
              <a href="{{ route('cek-status', ['kode' => $item['kode']]) }}" class="mt-auto rounded-full border border-primary-orange px-4 py-2.5 text-center font-label text-label-md transition-colors {{ $servisBerjalan ? 'bg-primary-orange text-surface-card hover:bg-dark-orange' : 'text-dark-orange hover:bg-soft-orange-bg' }}">
                {{ $servisBerjalan ? 'Lacak Progres' : 'Lihat Detail' }}
              </a>
            </article>
          @endforeach
        </div>
      @endif
    </section>
  </div>
@endsection
