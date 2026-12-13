<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Produk — Karunia Bike Purwokerto</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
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
            'display': ['"Plus Jakarta Sans"', 'sans-serif'],
            'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            'mono': ['"Red Hat Mono"', 'monospace'],
          },
          fontSize: {
            'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.15px', fontWeight: '700' }],
            'title-lg': ['20px', { lineHeight: '28px', fontWeight: '700' }],
            'title-md': ['18px', { lineHeight: '26px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', fontWeight: '400' }],
            'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
<body class="bg-surface-warm text-charcoal font-body min-h-screen flex">
  @php
    $kategoriSepeda = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh'];
    $kategoriLabels = [
        'mtb' => 'MTB',
        'road_bike' => 'Road Bike',
        'folding_bike' => 'Sepeda Lipat',
        'sepeda_tidak_utuh' => 'Sepeda Tidak Utuh',
        'sparepart' => 'Sparepart',
        'aksesoris' => 'Aksesori',
        'helm' => 'Helm',
        'lampu' => 'Lampu',
    ];
  @endphp

  <aside class="w-64 shrink-0 bg-surface-card text-charcoal border-r border-border-orange-subtle min-h-screen flex flex-col justify-between p-5">
    <div>
      <div class="flex items-center gap-3 pb-5 mb-5 border-b border-border-orange-subtle">
        <div class="w-10 h-10 rounded-full bg-light-orange-tint flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-primary-orange text-xl">pedal_bike</span>
        </div>
        <div>
          <span class="font-title text-title-md text-charcoal block leading-tight">Karunia Bike</span>
          <span class="font-label text-label-sm text-primary-orange block">Admin Panel</span>
        </div>
      </div>
      <p class="px-3 mb-2 font-label text-label-sm text-text-secondary uppercase tracking-wider">Operasional</p>
      <nav class="space-y-1" aria-label="Menu Admin">
        <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">dashboard</span><span>Dashboard</span></a>
        <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg bg-primary-orange text-surface-card font-label text-label-md shadow-sm"><span class="material-symbols-outlined text-xl">pedal_bike</span><span>Produk</span></a>
        <a href="{{ url('/admin/pesanan-beli') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">shopping_bag</span><span>Pesanan Beli</span></a>
        <a href="{{ url('/admin/pesanan-sewa') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">calendar_month</span><span>Pesanan Sewa</span></a>
        <a href="{{ url('/admin/servis') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">build</span><span>Servis</span></a>
        <a href="{{ url('/admin/pembayaran') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">payments</span><span>Pembayaran</span></a>
      </nav>
      <p class="px-3 mt-6 mb-2 font-label text-label-sm text-text-secondary uppercase tracking-wider">Sistem</p>
      <nav class="space-y-1" aria-label="Menu Sistem Admin">
        <a href="{{ url('/admin/pengaturan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-charcoal hover:bg-soft-orange-bg hover:text-primary-orange font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">settings</span><span>Pengaturan</span></a>
      </nav>
    </div>
    <div class="pt-4 border-t border-border-orange-subtle">
      <a href="{{ url('/logout') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-status-dibatalkan hover:bg-status-dibatalkan/10 font-label text-label-md transition-colors"><span class="material-symbols-outlined text-xl">logout</span><span>Keluar</span></a>
    </div>
  </aside>

  <div class="flex-1 flex flex-col">
    <header class="bg-surface-card border-b border-border-orange-subtle h-20 px-8 flex items-center justify-between">
      <h1 class="font-headline text-headline-md text-charcoal">Manajemen Produk</h1>
      <div class="flex items-center gap-3">
        <a href="{{ route('admin.produk.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md shadow-sm transition-colors">
          <span class="material-symbols-outlined text-base">add</span>
          <span>Tambah Produk</span>
        </a>
        <div class="flex items-center gap-2 pl-2.5 pr-3.5 py-1.5 rounded-full border border-border-orange-subtle bg-surface-warm">
          <span class="material-symbols-outlined text-primary-orange text-xl">account_circle</span>
          <span class="font-label text-label-md text-charcoal">{{ auth()->user()->name ?? 'Admin Karunia' }}</span>
        </div>
      </div>
    </header>

    <main class="flex-1 p-8 space-y-6">
      @if (session('success'))
        <div class="flex items-center justify-between px-4 py-3 rounded-xl bg-status-selesai/10 border border-status-selesai/30 text-status-selesai font-label text-label-md">
          <span>{{ session('success') }}</span>
          <button type="button" onclick="this.parentElement.remove()" class="text-sm font-bold">&times;</button>
        </div>
      @endif

      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4 border-b border-border-orange-subtle">
          <button type="button" id="tab-sepeda" onclick="switchProductTab('sepeda')" class="pb-3 px-2 font-title text-title-md text-primary-orange border-b-2 border-primary-orange transition-colors">Sepeda ({{ $sepedaCount }})</button>
          <button type="button" id="tab-aksesori" onclick="switchProductTab('aksesori')" class="pb-3 px-2 font-title text-title-md text-text-secondary hover:text-charcoal border-b-2 border-transparent transition-colors">Aksesori ({{ $aksesoriCount }})</button>
        </div>
        <div class="flex items-center gap-3">
          <input type="search" id="produk-search" oninput="filterProduk()" placeholder="Cari nama produk..." class="rounded-full border border-border-orange-subtle bg-surface-card px-4 py-2 text-body-md w-64 focus:border-primary-orange focus:ring-primary-orange">
          <select id="produk-kat" onchange="filterProduk()" class="rounded-full border border-border-orange-subtle bg-surface-card px-4 py-2 text-body-md focus:border-primary-orange focus:ring-primary-orange">
            <option value="">Semua Kategori</option>
          </select>
        </div>
      </div>

      <div class="bg-surface-card rounded-xl border border-border-orange-subtle overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
          <thead class="bg-soft-orange-bg border-b border-border-orange-subtle text-primary-30 font-label text-label-sm uppercase tracking-wider">
            <tr>
              <th class="px-6 py-4">Produk</th>
              <th class="px-6 py-4">Kategori</th>
              <th class="px-6 py-4">Harga</th>
              <th class="px-6 py-4">Stok</th>
              <th class="px-6 py-4">Status Aktif</th>
              <th class="px-6 py-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody id="produk-tbody" class="divide-y divide-border-orange-subtle text-body-md">
            @foreach ($products as $product)
              @php
                $isSepeda = in_array($product->kategori, $kategoriSepeda);
                $imgPath = $product->primaryImage?->image_path ?? $product->gambar;
              @endphp
              <tr data-type="{{ $isSepeda ? 'sepeda' : 'aksesori' }}" data-cat="{{ $product->kategori }}" class="produk-row odd:bg-surface-card even:bg-surface-warm/60 hover:bg-soft-orange-bg transition-colors">
                <td class="px-6 py-4 flex items-center gap-3">
                  @if ($imgPath)
                    <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $product->nama_produk }}" class="w-12 h-10 rounded object-cover border border-border-orange-subtle shrink-0">
                  @else
                    <div class="w-12 h-10 rounded bg-soft-orange-bg border border-border-orange-subtle flex items-center justify-center text-primary-orange shrink-0">
                      <span class="material-symbols-outlined text-lg">image</span>
                    </div>
                  @endif
                  <div>
                    <span class="font-semibold text-charcoal block">{{ $product->nama_produk }}</span>
                    @if ($product->is_sewa)
                      <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full bg-light-orange-tint text-primary-orange font-label text-[11px]">Sewa Rp {{ number_format($product->harga_sewa_per_hari, 0, ',', '.') }}/hari</span>
                    @endif
                  </div>
                </td>
                <td class="px-6 py-4">{{ $kategoriLabels[$product->kategori] ?? $product->kategori }}</td>
                <td class="px-6 py-4 tabular-nums font-semibold whitespace-nowrap">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                <td class="px-6 py-4 tabular-nums">{{ $product->stok }}</td>
                <td class="px-6 py-4">
                  <button
                    type="button"
                    onclick="toggleProdukStatus(this, '{{ route('admin.produk.toggle', $product->id) }}')"
                    aria-label="Toggle status"
                    class="inline-block w-10 h-5 rounded-full {{ $product->is_active ? 'bg-primary-orange' : 'bg-outline-subtle' }} relative transition-colors"
                  >
                    <span class="w-4 h-4 rounded-full bg-surface-card absolute {{ $product->is_active ? 'right-0.5' : 'left-0.5' }} top-0.5 transition-all"></span>
                  </button>
                </td>
                <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                  <a href="{{ route('admin.produk.edit', $product->id) }}" class="font-label text-label-sm text-primary-orange hover:underline">Edit</a>
                  <form action="{{ route('admin.produk.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->nama_produk) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-label text-label-sm text-status-dibatalkan hover:underline">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach

            <tr id="empty-row" class="hidden">
              <td colspan="6" class="px-6 py-10 text-center text-text-secondary">Belum ada produk pada kategori ini.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <script>
    let activeTab = 'sepeda';
    const kategoriOptions = {
      sepeda: [
        { value: 'mtb', label: 'MTB' },
        { value: 'road_bike', label: 'Road Bike' },
        { value: 'folding_bike', label: 'Sepeda Lipat' },
        { value: 'sepeda_tidak_utuh', label: 'Sepeda Tidak Utuh' },
      ],
      aksesori: [
        { value: 'sparepart', label: 'Sparepart' },
        { value: 'aksesoris', label: 'Aksesori' },
        { value: 'helm', label: 'Helm' },
        { value: 'lampu', label: 'Lampu' },
      ],
    };

    function populateKategoriFilter(tab) {
      const select = document.getElementById('produk-kat');
      select.innerHTML = '<option value="">Semua Kategori</option>';
      kategoriOptions[tab].forEach(opt => {
        const el = document.createElement('option');
        el.value = opt.value;
        el.textContent = opt.label;
        select.appendChild(el);
      });
    }

    function switchProductTab(tab) {
      activeTab = tab;
      const btnSepeda = document.getElementById('tab-sepeda');
      const btnAks = document.getElementById('tab-aksesori');
      if (tab === 'sepeda') {
        btnSepeda.className = 'pb-3 px-2 font-title text-title-md text-primary-orange border-b-2 border-primary-orange transition-colors';
        btnAks.className = 'pb-3 px-2 font-title text-title-md text-text-secondary hover:text-charcoal border-b-2 border-transparent transition-colors';
      } else {
        btnAks.className = 'pb-3 px-2 font-title text-title-md text-primary-orange border-b-2 border-primary-orange transition-colors';
        btnSepeda.className = 'pb-3 px-2 font-title text-title-md text-text-secondary hover:text-charcoal border-b-2 border-transparent transition-colors';
      }
      populateKategoriFilter(tab);
      filterProduk();
    }

    function filterProduk() {
      const q = document.getElementById('produk-search').value.toLowerCase();
      const kat = document.getElementById('produk-kat').value;
      let visibleCount = 0;

      document.querySelectorAll('#produk-tbody tr.produk-row').forEach(tr => {
        const matchTab = tr.dataset.type === activeTab;
        const matchQ = tr.textContent.toLowerCase().includes(q);
        const matchKat = !kat || tr.dataset.cat === kat;
        const show = matchTab && matchQ && matchKat;
        tr.classList.toggle('hidden', !show);
        if (show) visibleCount++;
      });

      document.getElementById('empty-row').classList.toggle('hidden', visibleCount > 0);
    }

    async function toggleProdukStatus(btn, url) {
      try {
        const res = await fetch(url, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
          },
        });
        const data = await res.json();
        if (data.success) {
          const knob = btn.firstElementChild;
          btn.classList.toggle('bg-primary-orange', data.is_active);
          btn.classList.toggle('bg-outline-subtle', !data.is_active);
          knob.classList.toggle('right-0.5', data.is_active);
          knob.classList.toggle('left-0.5', !data.is_active);
        }
      } catch (e) {
        alert('Gagal memperbarui status produk.');
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      populateKategoriFilter('sepeda');
      filterProduk();
    });
  </script>
</body>
</html>