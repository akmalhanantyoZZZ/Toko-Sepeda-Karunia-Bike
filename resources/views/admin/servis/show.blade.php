<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Servis {{ $service->kode_servis ?? 'SV-0007' }} — Karunia Bike Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #FFF8EE;
            color: #1E293B;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
    </style>
</head>
<body class="antialiased">
    @php
        $isPengaturanActive = request()->routeIs('admin.pengaturan.*');

        $kodeServis = $service->kode_servis ?? 'SV-0007';
        $pelanggan = $service->nama_pelanggan ?? 'Alin';
        $noWa = preg_replace('/[^0-9]/', '', (string) ($service->no_wa ?? '081234567890'));
        $waLink = $noWa !== '' ? 'https://wa.me/' . (str_starts_with($noWa, '0') ? '62' . substr($noWa, 1) : $noWa) : '#';
        $jenisSepeda = $service->jenis_sepeda ?? 'Polygon Xtrada 7';
        $tanggalAntar = isset($service->tanggal_booking)
            ? \Illuminate\Support\Carbon::parse($service->tanggal_booking)->translatedFormat('j M Y')
            : '5 Des 2026';
        $keluhan = $service->keluhan ?? 'Rantai loncat saat pindah gigi dan rem belakang kurang pakem.';

        $statusRaw = strtolower((string) ($service->status_servis ?? 'dikerjakan'));
        $tahapAktif = isset($service->tahap_servis)
            ? (int) $service->tahap_servis
            : match ($statusRaw) {
                'menunggu', 'antrean', 'antrean_masuk' => 1,
                'cek_mekanik', 'dicek', 'dikonfirmasi' => 2,
                'dikerjakan', 'diproses' => 3,
                'selesai_servis', 'sudah_diambil', 'siap_diambil', 'selesai' => 4,
                default => 3,
            };

        $labelTahap = match ($tahapAktif) {
            1 => 'Antrean Masuk',
            2 => 'Cek Mekanik',
            3 => 'Sedang Dikerjakan',
            4 => 'Siap Diambil',
            default => 'Sedang Dikerjakan',
        };

        $estimasiSelesaiInput = old(
            'estimasi_selesai',
            isset($service->estimasi_selesai)
                ? \Illuminate\Support\Carbon::parse($service->estimasi_selesai)->format('Y-m-d')
                : ''
        );

        $estimasiTeks = old('estimasi_selesai')
            ? \Illuminate\Support\Carbon::parse(old('estimasi_selesai'))->translatedFormat('j M Y')
            : (isset($service->estimasi_selesai)
                ? \Illuminate\Support\Carbon::parse($service->estimasi_selesai)->translatedFormat('j M Y')
                : '-');

        $biayaServis = (int) old('biaya_servis', $service->estimasi_biaya ?? $service->biaya_servis ?? 85000);
        $catatanMekanik = old('catatan_mekanik', $service->catatan_mekanik ?? $service->catatan ?? '');

        $formAction = !empty($service->id)
            ? route('admin.servis.update', $service->id)
            : route('admin.servis.update-kode', ['kode' => $kodeServis]);

        $tahapan = [
            1 => '1. Antrean Masuk',
            2 => '2. Cek Mekanik',
            3 => '3. Dikerjakan',
            4 => '4. Siap Diambil',
        ];
    @endphp

    <div class="min-h-screen flex">
        <aside class="w-64 shrink-0 bg-white border-r border-[#EADBC8] flex flex-col justify-between">
            <div>
                <div class="px-5 py-5 border-b border-[#EADBC8] flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FFEDD5] text-[#C84B11] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">pedal_bike</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#1E293B] leading-tight truncate">Karunia Bike</p>
                        <p class="text-xs font-semibold text-[#C84B11] leading-tight mt-0.5">Admin Panel</p>
                    </div>
                </div>

                <div class="px-3.5 py-5 space-y-6">
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold tracking-wider uppercase text-[#64748B]">OPERASIONAL</p>
                        <nav class="space-y-1 text-sm">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[#FFF4E6]">
                                <span class="material-symbols-outlined text-[20px]">grid_view</span>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('admin.produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[#FFF4E6]">
                                <span class="material-symbols-outlined text-[20px]">pedal_bike</span>
                                <span>Produk</span>
                            </a>
                            <a href="{{ route('admin.pesanan-beli.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[#FFF4E6]">
                                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                                <span>Pesanan Beli</span>
                            </a>
                            <a href="{{ route('admin.pesanan-sewa.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[#FFF4E6]">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>Pesanan Sewa</span>
                            </a>
                            <a href="{{ route('admin.servis.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold bg-[#C84B11] text-white">
                                <span class="material-symbols-outlined text-[20px]">build</span>
                                <span>Servis</span>
                            </a>
                            <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-medium text-[#334155] hover:bg-[#FFF4E6]">
                                <span class="material-symbols-outlined text-[20px]">payments</span>
                                <span>Pembayaran</span>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[11px] font-bold tracking-wider uppercase text-[#64748B]">SISTEM</p>
                        <nav class="space-y-1 text-sm">
                            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-medium transition-colors {{ $isPengaturanActive ? 'bg-[#C84B11] text-white font-semibold' : 'text-[#334155] hover:bg-[#FFF4E6]' }}">
                                <span class="material-symbols-outlined text-[20px]">settings</span>
                                <span>Pengaturan</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="p-3.5 border-t border-[#EADBC8]">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-[#334155] hover:bg-red-50 hover:text-red-600 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-[#EADBC8] px-8 py-5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('admin.servis.index') }}" class="w-10 h-10 rounded-full bg-[#FFF4E6] border border-[#EADBC8] text-[#C84B11] flex items-center justify-center hover:bg-[#FFEDD5]" aria-label="Kembali">
                        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    </a>
                    <div>
                        <h1 class="text-xl font-extrabold text-[#1E293B] tracking-tight">Kelola Servis {{ $kodeServis }}</h1>
                        <p class="text-xs text-[#64748B] mt-0.5">Perbarui progres pengerjaan, estimasi selesai, biaya, dan catatan bengkel.</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-[#EADBC8] bg-white text-[#1E293B] text-sm font-semibold hover:bg-[#FFF4E6]">
                        <span class="material-symbols-outlined text-[18px] text-[#C84B11]">chat</span>
                        <span>Hubungi via WhatsApp</span>
                    </a>
                    <button type="submit" form="form-kelola-servis" class="px-6 py-2.5 rounded-full bg-[#C84B11] text-white text-sm font-bold hover:bg-[#A83D0C] shadow-xs">
                        Simpan Perubahan
                    </button>
                </div>
            </header>

            <main class="flex-1 px-8 py-8 w-full">
                @if (session('success'))
                    <div id="notif-sukses" class="mb-6 px-5 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center justify-between gap-3">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="document.getElementById('notif-sukses')?.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold">✕</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 px-5 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 xl:grid-cols-12 gap-7 items-stretch">
                    <form id="form-kelola-servis" method="POST" action="{{ $formAction }}" class="xl:col-span-7 bg-white rounded-2xl border border-[#EADBC8] p-8 min-h-[640px] flex flex-col justify-between space-y-7">
                        @csrf
                        @method('PUT')

                        <div class="space-y-7">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pb-6 border-b border-[#F7EDE2]">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">Pelanggan</p>
                                    <p class="text-base font-extrabold text-[#1E293B] mt-1.5">{{ $pelanggan }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">Sepeda</p>
                                    <p class="text-base font-extrabold text-[#1E293B] mt-1.5">{{ $jenisSepeda }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">Tanggal Antar</p>
                                    <p class="text-base font-extrabold text-[#1E293B] mt-1.5">{{ $tanggalAntar }}</p>
                                </div>
                            </div>

                            <div class="pb-6 border-b border-[#F7EDE2]">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">Keluhan Awal</p>
                                <p class="text-sm sm:text-base text-[#1E293B] mt-2 leading-relaxed">{{ $keluhan }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-[#1E293B] mb-3.5">Update Status Servis (4 Tahap)</label>
                                <input type="hidden" name="tahap_servis" id="tahap-servis-input" value="{{ $tahapAktif }}">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach ($tahapan as $stepNum => $stepLabel)
                                        @php $isSelected = $tahapAktif === $stepNum; @endphp
                                        <button
                                            type="button"
                                            data-step="{{ $stepNum }}"
                                            class="step-btn text-left px-4 py-4 rounded-xl text-sm font-bold border transition {{ $isSelected ? 'bg-[#C84B11] text-white border-[#C84B11]' : 'bg-white text-[#C84B11] border-[#F3D5BE] hover:bg-[#FFF6EE]' }}"
                                        >
                                            {{ $stepLabel }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="estimasi_selesai" class="block text-sm font-bold text-[#1E293B] mb-2">Estimasi Selesai</label>
                                    <input
                                        type="date"
                                        id="estimasi_selesai"
                                        name="estimasi_selesai"
                                        value="{{ $estimasiSelesaiInput }}"
                                        class="w-full rounded-xl border-[#EADBC8] px-4 py-3 text-sm sm:text-base text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                    >
                                </div>
                                <div>
                                    <label for="biaya_servis" class="block text-sm font-bold text-[#1E293B] mb-2">Biaya Servis (Rp)</label>
                                    <input
                                        type="number"
                                        id="biaya_servis"
                                        name="biaya_servis"
                                        min="0"
                                        step="500"
                                        value="{{ $biayaServis }}"
                                        class="w-full rounded-xl border-[#EADBC8] px-4 py-3 text-sm sm:text-base font-semibold text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="catatan_mekanik" class="block text-sm font-bold text-[#1E293B] mb-2">Catatan Progres untuk Pelanggan</label>
                                <textarea
                                    id="catatan_mekanik"
                                    name="catatan_mekanik"
                                    rows="6"
                                    class="w-full rounded-xl border-[#EADBC8] px-4 py-3.5 text-sm sm:text-base text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                >{{ $catatanMekanik }}</textarea>
                            </div>
                        </div>
                    </form>

                    <div class="xl:col-span-5 bg-[#FFF4E6] rounded-2xl border border-[#EADBC8] p-8 min-h-[640px] flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-xs font-extrabold tracking-wide uppercase mb-5">
                                <span class="text-[#C84B11]">Pratinjau Cek Status Servis</span>
                                <span class="text-[#64748B]">{{ $kodeServis }}</span>
                            </div>

                            <div class="bg-white rounded-2xl border border-[#EADBC8] p-7 space-y-6">
                                <div class="flex items-center justify-between gap-3">
                                    <h2 class="text-base sm:text-lg font-extrabold text-[#1E293B]">{{ $jenisSepeda }} &mdash; {{ $pelanggan }}</h2>
                                    <span id="preview-badge" class="px-3.5 py-1.5 rounded-full bg-[#FEF3C7] text-[#B45309] text-xs font-bold shrink-0">
                                        {{ $labelTahap }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    @foreach ([
                                        1 => ['label' => 'Antrean Masuk', 'icon' => 'check_circle'],
                                        2 => ['label' => 'Cek Mekanik', 'icon' => 'check_circle'],
                                        3 => ['label' => 'Dikerjakan', 'icon' => 'build'],
                                        4 => ['label' => 'Siap Diambil', 'icon' => 'schedule'],
                                    ] as $num => $stepInfo)
                                        @php $activeCard = $tahapAktif === $num; @endphp
                                        <div
                                            id="preview-step-{{ $num }}"
                                            class="rounded-xl border px-4 py-5 text-center text-xs sm:text-sm font-bold {{ $activeCard ? 'bg-[#FEF3C7] border-[#F59E0B] text-[#92400E]' : 'bg-[#FFF8EE] border-[#EADBC8] text-[#9CA3AF]' }}"
                                        >
                                            <span class="material-symbols-outlined text-[22px] block mx-auto mb-1.5">{{ $stepInfo['icon'] }}</span>
                                            <div>{{ $stepInfo['label'] }}</div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="rounded-xl bg-[#FFF8EE] border border-[#EADBC8] p-5 min-h-[110px]">
                                    <p class="text-xs font-extrabold text-[#C84B11]">Catatan Mekanik</p>
                                    <p id="preview-catatan" class="text-sm text-[#4B5563] mt-2 leading-relaxed">{{ $catatanMekanik ?: '-' }}</p>
                                </div>

                                <div class="pt-4 border-t border-[#F7EDE2] flex items-center justify-between text-sm">
                                    <span id="preview-estimasi" class="font-medium text-[#64748B]">Estimasi: {{ $estimasiTeks }}</span>
                                    <span id="preview-biaya" class="font-extrabold text-[#C84B11] text-lg">Rp {{ number_format($biayaServis, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        (function () {
            const stepButtons = document.querySelectorAll('.step-btn');
            const stepInput = document.getElementById('tahap-servis-input');
            const previewBadge = document.getElementById('preview-badge');
            const biayaInput = document.getElementById('biaya_servis');
            const previewBiaya = document.getElementById('preview-biaya');
            const catatanInput = document.getElementById('catatan_mekanik');
            const previewCatatan = document.getElementById('preview-catatan');
            const estimasiInput = document.getElementById('estimasi_selesai');
            const previewEstimasi = document.getElementById('preview-estimasi');

            const badgeTextMap = {
                1: 'Antrean Masuk',
                2: 'Cek Mekanik',
                3: 'Sedang Dikerjakan',
                4: 'Siap Diambil'
            };

            function syncSteps(activeStep) {
                const current = Number(activeStep) || 3;
                stepInput.value = current;
                if (previewBadge) {
                    previewBadge.textContent = badgeTextMap[current] || 'Sedang Dikerjakan';
                }

                stepButtons.forEach((btn) => {
                    const num = Number(btn.dataset.step);
                    const isActive = num === current;
                    btn.className = isActive
                        ? 'step-btn text-left px-4 py-4 rounded-xl text-sm font-bold border transition bg-[#C84B11] text-white border-[#C84B11]'
                        : 'step-btn text-left px-4 py-4 rounded-xl text-sm font-bold border transition bg-white text-[#C84B11] border-[#F3D5BE] hover:bg-[#FFF6EE]';

                    const previewBox = document.getElementById('preview-step-' + num);
                    if (previewBox) {
                        previewBox.className = isActive
                            ? 'rounded-xl border px-4 py-5 text-center text-xs sm:text-sm font-bold bg-[#FEF3C7] border-[#F59E0B] text-[#92400E]'
                            : 'rounded-xl border px-4 py-5 text-center text-xs sm:text-sm font-bold bg-[#FFF8EE] border-[#EADBC8] text-[#9CA3AF]';
                    }
                });
            }

            stepButtons.forEach((btn) => {
                btn.addEventListener('click', () => syncSteps(btn.dataset.step));
            });

            if (biayaInput && previewBiaya) {
                biayaInput.addEventListener('input', () => {
                    const val = parseInt(biayaInput.value || '0', 10);
                    previewBiaya.textContent = 'Rp ' + (isNaN(val) ? 0 : val).toLocaleString('id-ID');
                });
            }

            if (catatanInput && previewCatatan) {
                catatanInput.addEventListener('input', () => {
                    previewCatatan.textContent = catatanInput.value.trim() || '-';
                });
            }

            if (estimasiInput && previewEstimasi) {
                estimasiInput.addEventListener('change', () => {
                    if (!estimasiInput.value) return;
                    const parts = estimasiInput.value.split('-');
                    if (parts.length === 3) {
                        const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                        const tgl = parseInt(parts[2], 10);
                        const bln = bulan[parseInt(parts[1], 10) - 1] || parts[1];
                        previewEstimasi.textContent = `Estimasi: ${tgl} ${bln} ${parts[0]}`;
                    }
                });
            }
        })();
    </script>
</body>
</html>