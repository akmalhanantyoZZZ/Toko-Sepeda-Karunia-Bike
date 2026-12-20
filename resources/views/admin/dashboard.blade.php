@extends('layouts.admin')

@php
  $activeMenu = 'dashboard';
  $layananTerbanyak = max(1, ...array_column($layananStats, 'count'));
  $warnaPesanan = [
      'selesai' => ['bg-emerald-50', 'bg-emerald-600'],
      'batal' => ['bg-red-50', 'bg-red-500'],
      'proses' => ['bg-blue-50', 'bg-blue-500'],
  ];
@endphp

@section('title', 'Dashboard Admin')

@push('head')
  @include('partials.admin-tailwind')
@endpush

@section('topbar')
  <form action="{{ route('admin.dashboard') }}" method="GET" role="search" class="relative w-full max-w-sm">
    <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true">search</span>
    <input
      type="search"
      name="q"
      value="{{ $search }}"
      aria-label="Cari kode pesanan, pelanggan, atau servis"
      placeholder="Cari kode pesanan, pelanggan, atau servis..."
      class="w-full rounded-full border border-line bg-warm py-2 pl-10 pr-4 text-sm text-ink placeholder:text-muted focus:border-primary focus:ring-primary"
    >
  </form>

  <div class="admin-topbar__actions shrink-0">
    <div id="adminNotifWrapper" class="relative">
      <button
        id="adminNotifBtn"
        type="button"
        aria-label="Notifikasi"
        aria-expanded="false"
        aria-controls="adminNotifDropdown"
        class="relative grid h-10 w-10 place-items-center rounded-full border border-line bg-warm transition-colors hover:border-primary"
      >
        <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
        @if ($notifikasiAdmin)
          <span class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full bg-primary"></span>
        @endif
      </button>

      <div id="adminNotifDropdown" class="absolute right-0 z-50 mt-2.5 hidden w-80 max-w-[calc(100vw-32px)] rounded-2xl border border-line bg-white p-4 shadow-lg">
        <div class="mb-2 flex items-center justify-between gap-2 border-b border-line pb-3">
          <span class="text-base font-bold">Notifikasi Admin</span>
          <span class="rounded-full bg-peach px-2.5 py-0.5 text-xs font-semibold text-primary">{{ count($notifikasiAdmin) }} Baru</span>
        </div>
        <div class="space-y-1">
          @forelse ($notifikasiAdmin as $notif)
            <a href="{{ $notif['url'] }}" class="block rounded-xl p-2.5 transition-colors hover:bg-warm">
              <p class="text-sm font-semibold">{{ $notif['title'] }}</p>
              <p class="text-xs text-muted">{{ $notif['subtitle'] }}</p>
            </a>
          @empty
            <p class="py-3 text-center text-sm text-muted">Tidak ada yang perlu ditangani.</p>
          @endforelse
        </div>
      </div>
    </div>

    <div class="admin-profile">
      <img class="admin-profile__image" src="{{ asset('images/admin-produk/profile-photo.png') }}" alt="">
      <span class="leading-tight">
        <span class="block">{{ auth()->user()->name }}</span>
        <span class="block text-xs font-medium text-muted">{{ auth()->user()->email }}</span>
      </span>
    </div>
  </div>
@endsection

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-[32px] font-bold leading-10 tracking-tight">Dashboard Operasional</h1>
      <p class="mt-1 text-sm text-muted">Ringkasan penjualan, penyewaan unit, dan antrean bengkel hari ini.</p>
    </div>
    <a class="admin-button admin-back-button" href="{{ url('/') }}">
      <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
      <span>Kembali</span>
    </a>
  </div>

  <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
    <div class="admin-card flex flex-col">
      <div class="flex items-center justify-between gap-2">
        <h2 class="text-sm font-semibold text-muted">Pesanan Baru</h2>
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-peach text-primary">
          <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
        </span>
      </div>
      <p class="mt-2 text-[32px] font-bold leading-10 tabular-nums">{{ $kpis['pesanan_baru'] }}</p>
      <p class="mt-1"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold">+{{ $kpis['pesanan_hari_ini'] }} hari ini</span></p>
    </div>
    <div class="admin-card flex flex-col">
      <div class="flex items-center justify-between gap-2">
        <h2 class="text-sm font-semibold text-muted">Sewa Menunggu</h2>
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-kuning text-amber-500">
          <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
        </span>
      </div>
      <p class="mt-2 text-[32px] font-bold leading-10 tabular-nums">{{ $kpis['sewa_menunggu'] }}</p>
      <p class="mt-1 text-xs font-semibold text-[#783200]">Perlu konfirmasi WA</p>
    </div>
    <div class="admin-card flex flex-col">
      <div class="flex items-center justify-between gap-2">
        <h2 class="text-sm font-semibold text-muted">Servis Berjalan</h2>
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-peach text-primary">
          <span class="material-symbols-outlined" aria-hidden="true">build</span>
        </span>
      </div>
      <p class="mt-2 text-[32px] font-bold leading-10 tabular-nums">{{ $kpis['servis_berjalan'] }}</p>
      <p class="mt-1 text-xs font-semibold text-primary">{{ $kpis['servis_perlu_tindakan'] }} perlu tindakan</p>
    </div>
    <div class="admin-card flex flex-col">
      <div class="flex items-center justify-between gap-2">
        <h2 class="text-sm font-semibold text-muted">Pendapatan Bulan Ini</h2>
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-peach text-primary">
          <span class="material-symbols-outlined" aria-hidden="true">payments</span>
        </span>
      </div>
      <p class="mt-2 whitespace-nowrap text-2xl font-bold leading-10 tabular-nums">Rp {{ number_format($kpis['pendapatan'], 0, ',', '.') }}</p>
      <p class="mt-1"><span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $kpis['pendapatan_turun'] ? 'bg-red-100' : 'bg-emerald-100' }}">{{ $kpis['pertumbuhan_pendapatan'] }}</span></p>
    </div>
  </div>

  <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <section class="admin-card lg:col-span-7">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="admin-card__title">Pendapatan Terkumpul ({{ $bulanGrafik }})</h2>
        <span class="rounded-full bg-soft px-3 py-1 text-xs font-semibold text-[#783200]">Bulan Ini</span>
      </div>
      <div class="relative mt-4 h-52 w-full">
        <canvas id="revenueLineChart"></canvas>
      </div>
    </section>

    <section class="admin-card lg:col-span-5">
      <h2 class="admin-card__title">Pesanan per Layanan</h2>
      <div class="mt-4 space-y-4">
        @foreach ($layananStats as $item)
          <div>
            <div class="mb-1 flex items-center justify-between text-sm font-semibold">
              <span>{{ $item['label'] }}</span>
              <span class="tabular-nums text-primary">{{ $item['count'] }}</span>
            </div>
            <div class="h-3 w-full overflow-hidden rounded-full bg-soft">
              <div class="h-full rounded-full bg-primary" style="width: {{ (int) round($item['count'] / $layananTerbanyak * 100) }}%"></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>
  </div>

  <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-2 xl:grid-cols-4">
    <section class="admin-card overflow-hidden !p-0 md:col-span-2">
      <div class="flex items-center justify-between gap-2 border-b border-line bg-soft px-6 py-4">
        <h2 class="admin-card__subtitle">Pesanan Terbaru</h2>
        <a href="{{ route('admin.pesanan-beli.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Semua</a>
      </div>
      <div class="divide-y divide-line text-sm">
        @forelse ($pesananTerbaru as $order)
          @php [$latar, $titik] = $warnaPesanan[$order->type]; @endphp
          <a href="{{ route('admin.pesanan-beli.show', ['kode' => $order->kode]) }}" class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 px-6 py-3.5 transition-colors hover:bg-warm">
            <span class="w-20 shrink-0 font-mono font-semibold">{{ $order->kode }}</span>
            <span class="min-w-[6.5rem] flex-1 truncate">{{ $order->pelanggan }}</span>
            <span class="shrink-0 font-semibold tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $latar }}">
              <span class="h-2 w-2 rounded-full {{ $titik }}"></span>
              {{ $order->status }}
            </span>
          </a>
        @empty
          <p class="px-6 py-6 text-center text-muted">Data pesanan tidak ditemukan.</p>
        @endforelse
      </div>
    </section>

    <section class="admin-card !p-5">
      <h2 class="admin-card__subtitle">Servis Perlu Tindakan</h2>
      <div class="mt-3 space-y-3">
        @forelse ($servisTindakan as $srv)
          <a href="{{ route('admin.servis.show-kode', ['kode' => $srv->kode]) }}" class="block rounded-2xl border border-line p-3.5 transition-colors hover:border-primary {{ $srv->status === 'Dikerjakan' ? 'bg-soft' : 'bg-warm' }}">
            <span class="flex items-center justify-between gap-2 text-xs font-semibold">
              <span class="font-mono">{{ $srv->kode }}</span>
              <span class="{{ $srv->status === 'Dikerjakan' ? 'text-primary' : 'text-muted' }}">{{ $srv->status }}</span>
            </span>
            <span class="mt-1 block text-sm">{{ $srv->meta }}</span>
          </a>
        @empty
          <p class="py-4 text-center text-sm text-muted">Data servis tidak ditemukan.</p>
        @endforelse
      </div>
    </section>

    <section class="admin-card !p-5">
      <h2 class="admin-card__subtitle">Sewa Menunggu Konfirmasi</h2>
      <div class="mt-3 space-y-3">
        @forelse ($sewaMenungguKonfirmasi as $rent)
          <a href="{{ route('admin.pesanan-sewa.show', ['kode' => $rent->kode]) }}" class="block rounded-2xl border border-amber-300 bg-kuning p-3.5 transition-colors hover:border-primary">
            <span class="block font-mono text-xs font-semibold">{{ $rent->kode }}</span>
            <span class="mt-1 block text-sm">{{ $rent->meta }}</span>
            <span class="mt-0.5 block text-xs font-semibold text-primary">{{ $rent->jadwal }}</span>
          </a>
        @empty
          <p class="py-4 text-center text-sm text-muted">Data sewa tidak ditemukan.</p>
        @endforelse
      </div>
    </section>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    const notifBtn = document.getElementById('adminNotifBtn');
    const notifDropdown = document.getElementById('adminNotifDropdown');

    function tampilkanNotifikasi(tampil) {
      notifDropdown.classList.toggle('hidden', !tampil);
      notifBtn.setAttribute('aria-expanded', tampil);
    }

    notifBtn.addEventListener('click', () => tampilkanNotifikasi(notifDropdown.classList.contains('hidden')));
    document.addEventListener('click', event => {
      if (!document.getElementById('adminNotifWrapper').contains(event.target)) tampilkanNotifikasi(false);
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape') tampilkanNotifikasi(false);
    });

    const ctx = document.getElementById('revenueLineChart');
    const labels = @json($chartLabels);
    const values = @json($chartValues);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                borderColor: '#C2410C',
                backgroundColor: '#C2410C',
                borderWidth: 2,
                tension: 0.12,
                pointRadius: function (context) {
                    return context.dataIndex === values.length - 1 ? 3.5 : 0;
                },
                pointHoverRadius: 5,
                pointBackgroundColor: '#C2410C'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return 'Rp ' + Number(context.parsed.y || 0).toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { display: false }
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: {
                        color: '#FED7AA',
                        borderDash: [3, 3]
                    },
                    ticks: { display: false }
                }
            }
        }
    });
  </script>
@endpush
