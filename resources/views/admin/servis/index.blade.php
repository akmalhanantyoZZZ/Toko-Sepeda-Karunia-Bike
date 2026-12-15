<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Servis Bengkel — Admin Karunia Bike</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'primary-orange': '#C2410C',
            'dark-orange': '#9A3412',
            'light-orange-tint': '#FFEDD5',
            'soft-orange-bg': '#FFF1E6',
            'amber-highlight': '#FEF3C7',
            'border-orange-subtle': '#FED7AA',
            'charcoal': '#1F2937',
            'surface-warm': '#FFF8F0',
            'surface-card': '#FFFFFF',
            'text-secondary': '#6B7280',
            'outline-subtle': '#E5E2DE',
            'status-menunggu': '#F59E0B',
            'status-dikonfirmasi': '#3B82F6',
            'status-berlangsung': '#8B5CF6',
            'status-selesai': '#16A34A',
            'status-dibatalkan': '#DC2626',
            'primary-30': '#783200',
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            mono: ['"Red Hat Mono"', 'monospace'],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; vertical-align: middle; }
  </style>
</head>
<body class="bg-surface-warm text-charcoal font-sans min-h-screen flex">
  @php
    $statusBadges = [
      'menunggu'       => ['label' => 'Menunggu Antrean', 'class' => 'bg-status-menunggu/15 text-primary-30'],
      'dikerjakan'     => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-status-berlangsung/15 text-status-berlangsung'],
      'selesai_servis' => ['label' => 'Siap Diambil', 'class' => 'bg-status-dikonfirmasi/15 text-status-dikonfirmasi'],
      'sudah_diambil'  => ['label' => 'Sudah Diambil', 'class' => 'bg-status-selesai/15 text-status-selesai'],
      'dibatalkan'     => ['label' => 'Dibatalkan', 'class' => 'bg-status-dibatalkan/15 text-status-dibatalkan'],
    ];
  @endphp

  <aside class="w-64 bg-surface-card border-r border-border-orange-subtle flex flex-col shrink-0 min-h-screen sticky top-0">
    <div class="p-6 flex items-center gap-3 border-b border-border-orange-subtle">
      <div class="w-10 h-10 rounded-full bg-light-orange-tint text-primary-orange flex items-center justify-center">
        <span class="material-symbols-outlined text-2xl">pedal_bike</span>
      </div>
      <div>
        <div class="font-bold text-base text-charcoal leading-tight">Karunia Bike</div>
        <div class="text-xs text-text-secondary">Admin Panel</div>
      </div>
    </div>

    <nav class="p-4 space-y-6 flex-1">
      <div>
        <div class="px-3 mb-2 text-[11px] font-bold tracking-wider text-text-secondary uppercase">Operasional</div>
        <div class="space-y-1">
          <a href="{{ url('/admin') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">dashboard</span>
            <span>Dashboard</span>
          </a>
          <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">pedal_bike</span>
            <span>Produk</span>
          </a>
          <a href="{{ url('/admin/pesanan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">shopping_bag</span>
            <span>Pesanan Beli</span>
          </a>
          <a href="{{ url('/admin/sewa') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">event_available</span>
            <span>Pesanan Sewa</span>
          </a>
          <a href="{{ route('admin.servis.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold bg-primary-orange text-surface-card shadow-sm">
            <span class="material-symbols-outlined text-lg">build</span>
            <span>Servis</span>
          </a>
          <a href="{{ url('/admin/pembayaran') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
            <span class="material-symbols-outlined text-lg">payments</span>
            <span>Pembayaran</span>
          </a>
        </div>
      </div>

      <div>
        <div class="px-3 mb-2 text-[11px] font-bold tracking-wider text-text-secondary uppercase">Sistem</div>
        <a href="{{ url('/admin/pengaturan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange transition-colors">
          <span class="material-symbols-outlined text-lg">settings</span>
          <span>Pengaturan</span>
        </a>
      </div>
    </nav>
  </aside>

  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-20 bg-surface-card border-b border-border-orange-subtle px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <form action="{{ route('admin.servis.index') }}" method="GET" class="w-full max-w-md relative">
        <input type="hidden" name="status" value="{{ $status }}">
        <span class="material-symbols-outlined text-text-secondary text-lg absolute left-4 top-1/2 -translate-y-1/2">search</span>
        <input
          type="text"
          name="q"
          value="{{ $search }}"
          placeholder="Cari kode SV-XXXXX, nama pelanggan, atau sepeda..."
          class="w-full pl-11 pr-4 py-2 rounded-full border border-outline-subtle bg-surface-warm/50 text-sm focus:border-primary-orange focus:ring-primary-orange"
        >
      </form>

      <div class="flex items-center gap-3">
        <a href="{{ url('/') }}" class="px-4 py-2 rounded-full border border-border-orange-subtle text-xs font-semibold text-charcoal hover:bg-soft-orange-bg transition-colors">
          Lihat Toko
        </a>
        <div class="flex items-center gap-2.5 pl-2 pr-3.5 py-1.5 rounded-full border border-border-orange-subtle bg-surface-warm">
          <div class="w-8 h-8 rounded-full bg-light-orange-tint text-primary-orange flex items-center justify-center font-bold text-xs">
            {{ mb_substr(auth()->user()->name ?? 'A', 0, 1) }}
          </div>
          <div class="text-left leading-tight">
            <div class="text-xs font-bold text-charcoal">{{ auth()->user()->name ?? 'Owner Toko' }}</div>
            <div class="text-[11px] text-text-secondary">{{ auth()->user()->email ?? 'admin@toko.com' }}</div>
          </div>
        </div>
      </div>
    </header>

    <main class="p-8 space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-charcoal">Kelola Antrean &amp; Progres Servis</h1>
          <p class="text-sm text-text-secondary mt-0.5">Perbarui status pengerjaan bengkel, estimasi biaya, dan konfirmasi pembayaran pelanggan.</p>
        </div>
        <a href="{{ url('/admin') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg text-sm font-semibold text-charcoal transition-colors">
          <span class="material-symbols-outlined text-base">arrow_back</span>
          <span>Kembali ke Dashboard</span>
        </a>
      </div>

      @if (session('success'))
        <div class="p-4 rounded-xl bg-status-selesai/10 border border-status-selesai/30 flex items-center gap-3 text-charcoal">
          <span class="material-symbols-outlined text-status-selesai text-xl">check_circle</span>
          <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="p-4 rounded-xl bg-status-dibatalkan/10 border border-status-dibatalkan/30 text-status-dibatalkan text-sm">
          {{ $errors->first() }}
        </div>
      @endif

      <div class="flex flex-wrap items-center gap-2">
        @php
          $tabs = [
            'semua'          => 'Semua (' . $counts['semua'] . ')',
            'menunggu'       => 'Menunggu (' . $counts['menunggu'] . ')',
            'dikerjakan'     => 'Dikerjakan (' . $counts['dikerjakan'] . ')',
            'selesai_servis' => 'Siap Diambil (' . $counts['selesai_servis'] . ')',
            'sudah_diambil'  => 'Sudah Diambil (' . $counts['sudah_diambil'] . ')',
          ];
        @endphp
        @foreach ($tabs as $key => $label)
          <a
            href="{{ route('admin.servis.index', ['status' => $key, 'q' => $search]) }}"
            class="px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ $status === $key ? 'bg-primary-orange text-surface-card shadow-sm' : 'bg-surface-card border border-border-orange-subtle text-charcoal hover:border-primary-orange' }}"
          >
            {{ $label }}
          </a>
        @endforeach
      </div>

      <div class="bg-surface-card rounded-2xl border border-border-orange-subtle shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-border-orange-subtle bg-surface-warm/70 text-xs font-bold text-text-secondary uppercase">
                <th class="py-3.5 px-5">Kode &amp; Jadwal</th>
                <th class="py-3.5 px-5">Pelanggan</th>
                <th class="py-3.5 px-5">Sepeda &amp; Keluhan</th>
                <th class="py-3.5 px-5">Update Status, Biaya &amp; Pembayaran</th>
                <th class="py-3.5 px-5 text-right">WA</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border-orange-subtle text-sm">
              @forelse ($services as $srv)
                @php
                  $badge = $statusBadges[$srv->status_servis] ?? $statusBadges['menunggu'];
                  $waPhone = preg_replace('/[^0-9]/', '', $srv->no_wa);
                  if (str_starts_with($waPhone, '0')) {
                      $waPhone = '62' . substr($waPhone, 1);
                  }
                  $waMsg = urlencode("Halo Kak {$srv->nama_pelanggan}, info servis sepeda *{$srv->jenis_sepeda}* (Kode: *{$srv->kode_servis}*) di Karunia Bike: status saat ini *{$badge['label']}* dengan biaya Rp " . number_format($srv->estimasi_biaya, 0, ',', '.') . ".");
                @endphp
                <tr class="hover:bg-surface-warm/40 align-top">
                  <td class="py-4 px-5 whitespace-nowrap">
                    <div class="font-mono font-bold text-charcoal">{{ $srv->kode_servis }}</div>
                    <div class="text-xs text-text-secondary mt-0.5">
                      Antar: {{ \Carbon\Carbon::parse($srv->tanggal_booking)->translatedFormat('d M Y') }}
                    </div>
                    <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badge['class'] }}">
                      {{ $badge['label'] }}
                    </span>
                  </td>

                  <td class="py-4 px-5">
                    <div class="font-semibold text-charcoal">{{ $srv->nama_pelanggan }}</div>
                    <div class="text-xs text-text-secondary mt-0.5">{{ $srv->no_wa }}</div>
                  </td>

                  <td class="py-4 px-5 max-w-xs">
                    <div class="font-semibold text-charcoal">{{ $srv->jenis_sepeda }}</div>
                    <p class="text-xs text-text-secondary mt-1 leading-relaxed">{{ $srv->keluhan }}</p>
                  </td>

                  <td class="py-4 px-5">
                    <form action="{{ route('admin.servis.update', $srv->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                      @csrf
                      @method('PATCH')

                      <select name="status_servis" class="rounded-lg border-outline-subtle text-xs font-semibold py-2 px-2.5 focus:border-primary-orange focus:ring-primary-orange">
                        <option value="menunggu" {{ $srv->status_servis === 'menunggu' ? 'selected' : '' }}>Menunggu Antrean</option>
                        <option value="dikerjakan" {{ $srv->status_servis === 'dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                        <option value="selesai_servis" {{ $srv->status_servis === 'selesai_servis' ? 'selected' : '' }}>Selesai (Siap Diambil)</option>
                        <option value="sudah_diambil" {{ $srv->status_servis === 'sudah_diambil' ? 'selected' : '' }}>Sudah Diambil</option>
                        <option value="dibatalkan" {{ $srv->status_servis === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                      </select>

                      <div class="relative">
                        <span class="text-xs text-text-secondary absolute left-2.5 top-1/2 -translate-y-1/2">Rp</span>
                        <input
                          type="number"
                          name="estimasi_biaya"
                          min="0"
                          step="1000"
                          value="{{ $srv->estimasi_biaya }}"
                          class="w-32 pl-8 pr-2.5 py-2 rounded-lg border-outline-subtle text-xs font-semibold tabular-nums focus:border-primary-orange focus:ring-primary-orange"
                          title="Estimasi / Total Biaya Servis"
                        >
                      </div>

                      <select name="status_pembayaran" class="rounded-lg border-outline-subtle text-xs font-semibold py-2 px-2.5 focus:border-primary-orange focus:ring-primary-orange">
                        <option value="belum_lunas" {{ $srv->status_pembayaran === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="lunas_di_toko" {{ $srv->status_pembayaran === 'lunas_di_toko' ? 'selected' : '' }}>Lunas di Toko</option>
                      </select>

                      <button type="submit" class="px-3.5 py-2 rounded-lg bg-primary-orange hover:bg-dark-orange text-surface-card text-xs font-semibold transition-colors">
                        Simpan
                      </button>
                    </form>
                  </td>

                  <td class="py-4 px-5 text-right whitespace-nowrap">
                    <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-status-selesai/15 text-status-selesai hover:bg-status-selesai hover:text-white text-xs font-semibold transition-colors">
                      <span class="material-symbols-outlined text-sm">chat</span>
                      <span>Chat</span>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="py-12 text-center text-text-secondary text-sm">
                    Belum ada data booking servis pada kategori ini.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($services->hasPages())
          <div class="px-6 py-4 border-t border-border-orange-subtle">
            {{ $services->links() }}
          </div>
        @endif
      </div>
    </main>
  </div>
</body>
</html>