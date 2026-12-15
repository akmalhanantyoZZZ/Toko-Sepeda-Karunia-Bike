@extends('layouts.admin')

@php($activeMenu = 'servis')
@php($kodeServisHeader = $servis->kode_servis ?? 'SV-0007')

@section('title', 'Detail Servis ' . $kodeServisHeader . ' — Karunia Bike Purwokerto')
@section('header-title')
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.servis.index') }}"
           aria-label="Kembali ke antrean servis"
           class="grid size-9 shrink-0 place-items-center rounded-full border border-solid border-[#FED7AA] bg-[#FFF8F0] text-[#C2410C] no-underline hover:bg-[#FFF1E6] hover:border-[#C2410C] transition-colors">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        </a>
        <span class="whitespace-nowrap">
            Kelola Servis
            <span class="font-['Red_Hat_Mono'] font-semibold">{{ $kodeServisHeader }}</span>
        </span>
    </div>
@endsection

@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            corePlugins: { preflight: false }
        }
    </script>
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
@endpush

@section('header-actions')
    <div class="flex items-center gap-3">
        <button type="button"
                onclick="showToast('Membuka WhatsApp ke {{ $servis->nama_pelanggan ?? 'Alin' }} ({{ $servis->kode_servis ?? 'SV-0007' }})...')"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-solid border-[#C2410C] bg-white text-[#C2410C] hover:bg-[#FFF1E6] font-semibold text-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.906-.125-.453-.141-1.016-.344-1.75-.656-3.047-1.313-5.031-4.391-5.188-4.594-.156-.203-1.234-1.641-1.234-3.125 0-1.484.781-2.219 1.063-2.516.281-.297.609-.375.813-.375.203 0 .406.016.578.016.188 0 .438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.766 1.266 1.656 2.047 1.141 1.016 2.109 1.328 2.406 1.484.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.141.266.109 1.719.813 2.016.953.297.141.484.219.563.344.078.125.078.734-.172 1.438z"></path>
            </svg>
            <span>Hubungi via WhatsApp</span>
        </button>

        <button type="submit"
                form="form-servis-detail"
                onclick="showToast('Perubahan servis berhasil disimpan')"
                class="px-5 py-2.5 rounded-full bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold text-sm border-0 transition-colors shadow-sm cursor-pointer">
            Simpan Perubahan
        </button>
    </div>
@endsection

@section('content')
@php
    $kodeServis    = $servis->kode_servis ?? 'SV-0007';
    $namaPelanggan = $servis->nama_pelanggan ?? 'Alin';
    $jenisSepeda   = $servis->jenis_sepeda ?? 'Polygon Xtrada 7';
    $tanggalAntar  = $servis->tanggal_antar ?? '5 Des 2026';
    $keluhanAwal   = $servis->keluhan_awal ?? 'Rantai loncat saat pindah gigi dan rem belakang kurang pakem.';
    $estimasiDate  = $servis->estimasi_date ?? '2026-12-07';
    $estimasiText  = $servis->estimasi ?? '7 Des 2026';
    $biaya         = $servis->biaya ?? 85000;
    $catatan       = $servis->catatan ?? 'Penggantian rantai dan setel rem';
    $step          = (int) ($servis->step ?? 3);

    $stepLabels = [
        1 => 'Antrean Masuk',
        2 => 'Cek Mekanik',
        3 => 'Sedang Dikerjakan',
        4 => 'Siap Diambil',
    ];

    $stepperItems = [
        1 => ['title' => 'Antrean Masuk', 'icon' => 'check_circle'],
        2 => ['title' => 'Cek Mekanik',   'icon' => 'check_circle'],
        3 => ['title' => 'Dikerjakan',    'icon' => 'build'],
        4 => ['title' => 'Siap Diambil',  'icon' => 'schedule'],
    ];
@endphp

<div class="space-y-5 font-['Plus_Jakarta_Sans'] text-[#1F2937]">
    <form id="form-servis-detail"
          action="{{ route('admin.servis.update', $servis->id ?? 1) }}"
          method="POST"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @method('PUT')
        <input type="hidden" name="step" id="input-step" value="{{ $step }}">

        {{-- Kolom Kiri: Form Kelola Servis --}}
        <section class="lg:col-span-7 bg-white rounded-3xl border border-solid border-[#FED7AA] p-6 shadow-sm space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pb-4 border-b border-solid border-[#FED7AA] text-sm">
                <div>
                    <span class="text-[#6B7280] block">Pelanggan</span>
                    <span class="font-semibold text-[#1F2937]">{{ $namaPelanggan }}</span>
                </div>
                <div>
                    <span class="text-[#6B7280] block">Sepeda</span>
                    <span class="font-semibold text-[#1F2937]">{{ $jenisSepeda }}</span>
                </div>
                <div>
                    <span class="text-[#6B7280] block">Tanggal Antar</span>
                    <span class="font-semibold text-[#1F2937]">{{ $tanggalAntar }}</span>
                </div>
                <div class="sm:col-span-3">
                    <span class="text-[#6B7280] block">Keluhan Awal</span>
                    <span class="font-semibold text-[#1F2937]">{{ $keluhanAwal }}</span>
                </div>
            </div>

            <div>
                <span class="font-semibold text-sm text-[#1F2937] block mb-2">Update Status Servis (4 Tahap)</span>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach ([1 => '1. Antrean Masuk', 2 => '2. Cek Mekanik', 3 => '3. Dikerjakan', 4 => '4. Siap Diambil'] as $s => $label)
                        @php
                            if ($s === $step) {
                                $btnCls = 'sv-btn py-2.5 px-3 rounded-xl bg-[#C2410C] text-white font-semibold text-xs border-0 shadow-sm cursor-pointer';
                            } elseif ($s < $step) {
                                $btnCls = 'sv-btn py-2.5 px-3 rounded-xl bg-[#FFEDD5] border border-solid border-[#C2410C] text-[#C2410C] font-semibold text-xs cursor-pointer';
                            } else {
                                $btnCls = 'sv-btn py-2.5 px-3 rounded-xl bg-white border border-solid border-[#FED7AA] text-[#1F2937] font-semibold text-xs hover:border-[#C2410C] hover:bg-[#FFF1E6] transition-colors cursor-pointer';
                            }
                        @endphp
                        <button type="button"
                                onclick="setServisStep({{ $s }})"
                                data-step="{{ $s }}"
                                aria-pressed="{{ $s === $step ? 'true' : 'false' }}"
                                class="{{ $btnCls }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="flex flex-col gap-1.5">
                    <span class="font-semibold text-sm text-[#1F2937]">Estimasi Selesai</span>
                    <input type="date"
                           name="estimasi_date"
                           value="{{ $estimasiDate }}"
                           oninput="updateEstimasiText(this.value)"
                           class="rounded-xl border border-solid border-[#FED7AA] px-4 py-2.5 text-sm text-[#1F2937] focus:border-[#C2410C] focus:ring-[#C2410C]">
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-semibold text-sm text-[#1F2937]">Biaya Servis (Rp)</span>
                    <input type="number"
                           name="biaya"
                           id="sv-biaya"
                           value="{{ $biaya }}"
                           oninput="document.getElementById('prev-biaya').textContent = 'Rp ' + Number(this.value || 0).toLocaleString('id-ID')"
                           class="rounded-xl border border-solid border-[#FED7AA] px-4 py-2.5 text-sm text-[#1F2937] tabular-nums focus:border-[#C2410C] focus:ring-[#C2410C]">
                </label>
            </div>

            <label class="flex flex-col gap-1.5">
                <span class="font-semibold text-sm text-[#1F2937]">Catatan Progres untuk Pelanggan</span>
                <textarea rows="3"
                          name="catatan"
                          id="sv-catatan"
                          oninput="document.getElementById('prev-catatan').textContent = this.value"
                          class="rounded-xl border border-solid border-[#FED7AA] px-4 py-2.5 text-sm text-[#1F2937] focus:border-[#C2410C] focus:ring-[#C2410C]">{{ $catatan }}</textarea>
            </label>
        </section>

        {{-- Kolom Kanan: Pratinjau Cek Status Servis --}}
        <aside class="lg:col-span-5 bg-[#FFF1E6] rounded-3xl border border-solid border-[#FED7AA] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-semibold text-xs text-[#C2410C] uppercase tracking-wide">Pratinjau Cek Status Servis</span>
                <span class="font-['Red_Hat_Mono'] text-xs font-semibold text-[#1F2937]">{{ $kodeServis }}</span>
            </div>

            <div class="bg-white rounded-3xl border border-solid border-[#FED7AA] p-5 space-y-4 shadow-sm">
                <div class="flex justify-between items-center gap-2">
                    <span class="font-semibold text-base text-[#1F2937]">{{ $jenisSepeda }} — {{ $namaPelanggan }}</span>
                    <span id="prev-badge" class="px-2.5 py-1 rounded-full bg-[#FEF3C7] text-[#1F2937] font-semibold text-xs shrink-0">
                        {{ $stepLabels[$step] }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2.5 pt-1" id="prev-stepper">
                    @foreach ($stepperItems as $pStep => $meta)
                        @php
                            if ($pStep < $step) {
                                $boxCls  = 'p-2.5 rounded-xl bg-[#FFEDD5] border border-solid border-[#C2410C]/30 text-center';
                                $iconCls = 'material-symbols-outlined text-[#C2410C] text-base block';
                                $textCls = 'font-semibold text-xs text-[#1F2937] block mt-0.5';
                                $iconText = 'check_circle';
                            } elseif ($pStep === $step) {
                                $boxCls  = 'p-2.5 rounded-xl bg-[#FEF3C7] border-2 border-solid border-[#C2410C] text-center';
                                $iconCls = 'material-symbols-outlined text-[#C2410C] text-base block';
                                $textCls = 'font-bold text-xs text-[#1F2937] block mt-0.5';
                                $iconText = $pStep === 3 ? 'build' : ($pStep === 4 ? 'check_circle' : 'radio_button_checked');
                            } else {
                                $boxCls  = 'p-2.5 rounded-xl bg-[#FFF8F0] border border-solid border-[#FED7AA] text-center';
                                $iconCls = 'material-symbols-outlined text-[#6B7280] text-base block';
                                $textCls = 'font-semibold text-xs text-[#6B7280] block mt-0.5';
                                $iconText = $pStep === 4 ? 'schedule' : 'radio_button_unchecked';
                            }
                        @endphp
                        <div data-pstep="{{ $pStep }}" class="{{ $boxCls }}">
                            <span class="{{ $iconCls }}">{{ $iconText }}</span>
                            <span class="{{ $textCls }}">{{ $meta['title'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="p-3 rounded-xl bg-[#FFF8F0] border border-solid border-[#FED7AA]">
                    <span class="font-semibold text-xs text-[#C2410C] block">Catatan Mekanik</span>
                    <p id="prev-catatan" class="text-sm text-[#1F2937] mt-0.5 m-0">{{ $catatan }}</p>
                </div>

                <div class="flex justify-between text-sm pt-2 border-t border-solid border-[#FED7AA]">
                    <span class="text-[#6B7280]">Estimasi: <span id="prev-estimasi">{{ $estimasiText }}</span></span>
                    <span id="prev-biaya" class="font-semibold text-[#C2410C] tabular-nums">Rp {{ number_format($biaya, 0, ',', '.') }}</span>
                </div>
            </div>
        </aside>
    </form>
</div>

<div id="admin-toast"
     class="{{ session('success') ? '' : 'hidden' }} fixed bottom-6 right-6 bg-[#1F2937] text-white px-5 py-3 rounded-full shadow-xl font-semibold text-sm z-50">
    {{ session('success') }}
</div>
@endsection

@push('scripts')
<script>
    const stepLabels = {
        1: 'Antrean Masuk',
        2: 'Cek Mekanik',
        3: 'Sedang Dikerjakan',
        4: 'Siap Diambil'
    };

    function setServisStep(step) {
        document.getElementById('input-step').value = step;

        document.querySelectorAll('.sv-btn').forEach(b => {
            const s = Number(b.dataset.step);
            if (s === step) {
                b.className = 'sv-btn py-2.5 px-3 rounded-xl bg-[#C2410C] text-white font-semibold text-xs border-0 shadow-sm cursor-pointer';
                b.setAttribute('aria-pressed', 'true');
            } else if (s < step) {
                b.className = 'sv-btn py-2.5 px-3 rounded-xl bg-[#FFEDD5] border border-solid border-[#C2410C] text-[#C2410C] font-semibold text-xs cursor-pointer';
                b.setAttribute('aria-pressed', 'false');
            } else {
                b.className = 'sv-btn py-2.5 px-3 rounded-xl bg-white border border-solid border-[#FED7AA] text-[#1F2937] font-semibold text-xs hover:border-[#C2410C] hover:bg-[#FFF1E6] transition-colors cursor-pointer';
                b.setAttribute('aria-pressed', 'false');
            }
        });

        document.getElementById('prev-badge').textContent = stepLabels[step];

        document.querySelectorAll('#prev-stepper [data-pstep]').forEach(el => {
            const s = Number(el.dataset.pstep);
            const iconEl = el.querySelector('.material-symbols-outlined');
            const labelEl = el.querySelector('span:last-child');

            if (s < step) {
                el.className = 'p-2.5 rounded-xl bg-[#FFEDD5] border border-solid border-[#C2410C]/30 text-center';
                iconEl.className = 'material-symbols-outlined text-[#C2410C] text-base block';
                iconEl.textContent = 'check_circle';
                labelEl.className = 'font-semibold text-xs text-[#1F2937] block mt-0.5';
            } else if (s === step) {
                el.className = 'p-2.5 rounded-xl bg-[#FEF3C7] border-2 border-solid border-[#C2410C] text-center';
                iconEl.className = 'material-symbols-outlined text-[#C2410C] text-base block';
                iconEl.textContent = s === 3 ? 'build' : (s === 4 ? 'check_circle' : 'radio_button_checked');
                labelEl.className = 'font-bold text-xs text-[#1F2937] block mt-0.5';
            } else {
                el.className = 'p-2.5 rounded-xl bg-[#FFF8F0] border border-solid border-[#FED7AA] text-center';
                iconEl.className = 'material-symbols-outlined text-[#6B7280] text-base block';
                iconEl.textContent = s === 4 ? 'schedule' : 'radio_button_unchecked';
                labelEl.className = 'font-semibold text-xs text-[#6B7280] block mt-0.5';
            }
        });
    }

    function updateEstimasiText(val) {
        if (!val) {
            document.getElementById('prev-estimasi').textContent = 'Belum ditentukan';
            return;
        }
        const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const [y, m, d] = val.split('-');
        document.getElementById('prev-estimasi').textContent = `${Number(d)} ${bulan[Number(m) - 1]} ${y}`;
    }

    function showToast(msg) {
        const t = document.getElementById('admin-toast');
        t.textContent = msg;
        t.classList.remove('hidden');
        clearTimeout(window._t);
        window._t = setTimeout(() => t.classList.add('hidden'), 2800);
    }

    @if (session('success'))
        setTimeout(() => document.getElementById('admin-toast')?.classList.add('hidden'), 2800);
    @endif
</script>
@endpush