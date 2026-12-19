<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Toko &amp; Sistem — Karunia Bike Admin</title>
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
        $namaToko = old('nama_toko', $pengaturan['nama_toko'] ?? 'Karunia Bike Purwokerto');
        $noWaAdmin = old('no_wa_admin', $pengaturan['no_wa_admin'] ?? '+62 812-2700-4455');
        $alamatLengkap = old('alamat_lengkap', $pengaturan['alamat_lengkap'] ?? 'Jl. Jenderal Sudirman No. 412, Purwokerto Timur, Jawa Tengah');
        $jamBuka = old('jam_buka', $pengaturan['jam_buka'] ?? 'Buka setiap hari 08.00–20.00 WIB');
        $emails = old('emails', $pengaturan['emails'] ?? ['admin@karuniabike.id', 'hendra.karunia@gmail.com']);
        $emails = is_array($emails) ? array_values(array_filter($emails)) : ['admin@karuniabike.id'];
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
                            <a href="{{ route('admin.servis.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold text-[#334155] hover:bg-[#FFF4E6]">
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
                            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg font-semibold bg-[#C84B11] text-white">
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
                <div>
                    <h1 class="text-2xl font-extrabold text-[#1E293B] tracking-tight">Pengaturan Toko &amp; Sistem</h1>
                    <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">Kelola identitas toko, kontak WhatsApp admin, jam operasional, dan email notifikasi.</p>
                </div>

                <button
                    type="submit"
                    form="form-pengaturan"
                    class="px-6 py-3 rounded-full bg-[#C84B11] hover:bg-[#A83D0C] text-white text-sm font-bold shadow-xs transition-colors"
                >
                    Simpan Pengaturan
                </button>
            </header>

            <main class="flex-1 px-8 py-8 w-full">
                @if (session('success'))
                    <div id="notif-pengaturan" class="mb-6 px-5 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center justify-between gap-3">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="document.getElementById('notif-pengaturan')?.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold">✕</button>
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

                <div class="mb-6">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-[#EADBC8] hover:border-[#C84B11] text-sm font-bold text-[#1E293B] transition-colors">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        <span>Kembali</span>
                    </a>
                </div>

                <div class="border-b border-[#EADBC8] mb-7">
                    <button
                        type="button"
                        class="pb-3.5 text-sm sm:text-base font-bold text-[#C84B11] border-b-2 border-[#C84B11]"
                    >
                        Profil Toko
                    </button>
                </div>

                <form id="form-pengaturan" method="POST" action="{{ route('admin.pengaturan.update') }}" class="w-full space-y-8">
                    @csrf
                    @method('PUT')

                    <section class="bg-white rounded-2xl border border-[#EADBC8] p-8 min-h-[340px] flex flex-col justify-between space-y-7">
                        <div class="space-y-7">
                            <h2 class="text-lg font-extrabold text-[#1E293B]">Profil Toko</h2>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label for="nama_toko" class="block text-sm font-bold text-[#1E293B] mb-2">Nama Toko</label>
                                    <input
                                        type="text"
                                        id="nama_toko"
                                        name="nama_toko"
                                        value="{{ $namaToko }}"
                                        class="w-full rounded-xl border-[#EADBC8] px-4 py-3.5 text-sm sm:text-base text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                    >
                                </div>

                                <div>
                                    <label for="no_wa_admin" class="block text-sm font-bold text-[#1E293B] mb-2">Nomor WhatsApp Admin</label>
                                    <input
                                        type="text"
                                        id="no_wa_admin"
                                        name="no_wa_admin"
                                        value="{{ $noWaAdmin }}"
                                        class="w-full rounded-xl border-[#EADBC8] px-4 py-3.5 text-sm sm:text-base text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                                <div class="lg:col-span-7">
                                    <label for="alamat_lengkap" class="block text-sm font-bold text-[#1E293B] mb-2">Alamat Lengkap</label>
                                    <input
                                        type="text"
                                        id="alamat_lengkap"
                                        name="alamat_lengkap"
                                        value="{{ $alamatLengkap }}"
                                        class="w-full rounded-xl border-[#EADBC8] px-4 py-3.5 text-sm sm:text-base text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                    >
                                </div>

                                <div class="lg:col-span-5">
                                    <label for="jam_buka" class="block text-sm font-bold text-[#1E293B] mb-2">Jam Buka</label>
                                    <input
                                        type="text"
                                        id="jam_buka"
                                        name="jam_buka"
                                        value="{{ $jamBuka }}"
                                        class="w-full rounded-xl border-[#EADBC8] px-4 py-3.5 text-sm sm:text-base text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                    >
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-7 items-stretch">
                        <section class="xl:col-span-5 bg-white rounded-2xl border border-[#EADBC8] p-8 min-h-[290px] flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-4">
                                    <h2 class="text-lg font-extrabold text-[#1E293B]">Konfirmasi WhatsApp Otomatis</h2>
                                    <span class="px-3.5 py-1.5 rounded-full bg-[#FFEDD5] text-[#C84B11] text-xs font-bold shrink-0">Aktif</span>
                                </div>
                                <p class="text-sm text-[#64748B] leading-relaxed">
                                    Semua pesanan beli dan sewa diarahkan ke WhatsApp admin untuk konfirmasi stok dan kesepakatan pembayaran.
                                </p>
                            </div>

                            <div class="pt-5 mt-6 border-t border-[#F7EDE2] text-xs text-[#64748B]">
                                Terhubung ke nomor admin utama untuk konfirmasi cepat pelanggan.
                            </div>
                        </section>

                        <section class="xl:col-span-7 bg-white rounded-2xl border border-[#EADBC8] p-8 min-h-[290px] flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-5">
                                    <h2 class="text-lg font-extrabold text-[#1E293B]">Email Admin Terdaftar</h2>
                                    <button
                                        type="button"
                                        id="btn-tambah-email"
                                        class="text-sm font-bold text-[#C84B11] hover:underline"
                                    >
                                        + Tambah Email
                                    </button>
                                </div>

                                <div id="daftar-email-admin" class="space-y-4">
                                    @foreach ($emails as $emailItem)
                                        <div class="email-row flex items-center justify-between gap-3 px-4 py-3.5 rounded-xl border border-[#EADBC8] bg-[#FFFDF9]">
                                            <input
                                                type="email"
                                                name="emails[]"
                                                value="{{ $emailItem }}"
                                                class="flex-1 border-0 bg-transparent p-0 text-sm text-[#1E293B] focus:ring-0"
                                            >
                                            <button
                                                type="button"
                                                class="btn-hapus-email text-xs sm:text-sm font-bold text-[#C84B11] hover:text-[#A83D0C] shrink-0"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    @endforeach
                                </div>

                                <div id="box-email-baru" class="hidden mt-4 pt-4 border-t border-[#F7EDE2] flex items-center gap-2.5">
                                    <input
                                        type="email"
                                        id="input-email-baru"
                                        name="email_baru"
                                        placeholder="contoh: admin2@karuniabike.id"
                                        class="flex-1 rounded-xl border-[#EADBC8] px-4 py-2.5 text-sm text-[#1E293B] focus:border-[#C84B11] focus:ring-[#C84B11]"
                                    >
                                    <button
                                        type="button"
                                        id="btn-konfirmasi-email"
                                        class="px-4 py-2.5 rounded-xl bg-[#C84B11] text-white text-sm font-bold hover:bg-[#A83D0C] shrink-0"
                                    >
                                        Tambahkan
                                    </button>
                                </div>
                            </div>
                        </section>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <script>
        (function () {
            const btnTambah = document.getElementById('btn-tambah-email');
            const boxBaru = document.getElementById('box-email-baru');
            const inputBaru = document.getElementById('input-email-baru');
            const btnKonfirmasi = document.getElementById('btn-konfirmasi-email');
            const daftarEmail = document.getElementById('daftar-email-admin');

            function bindHapusButtons() {
                document.querySelectorAll('.btn-hapus-email').forEach((btn) => {
                    btn.onclick = function () {
                        const rows = daftarEmail.querySelectorAll('.email-row');
                        if (rows.length <= 1) {
                            return;
                        }
                        btn.closest('.email-row')?.remove();
                    };
                });
            }

            if (btnTambah && boxBaru && inputBaru) {
                btnTambah.addEventListener('click', () => {
                    boxBaru.classList.toggle('hidden');
                    if (!boxBaru.classList.contains('hidden')) {
                        inputBaru.focus();
                    }
                });
            }

            if (btnKonfirmasi && inputBaru && daftarEmail) {
                btnKonfirmasi.addEventListener('click', () => {
                    const val = inputBaru.value.trim();
                    if (!val) return;

                    const row = document.createElement('div');
                    row.className = 'email-row flex items-center justify-between gap-3 px-4 py-3.5 rounded-xl border border-[#EADBC8] bg-[#FFFDF9]';
                    row.innerHTML = `
                        <input type="email" name="emails[]" value="${val.replace(/"/g, '&quot;')}" class="flex-1 border-0 bg-transparent p-0 text-sm text-[#1E293B] focus:ring-0">
                        <button type="button" class="btn-hapus-email text-xs sm:text-sm font-bold text-[#C84B11] hover:text-[#A83D0C] shrink-0">Hapus</button>
                    `;

                    daftarEmail.appendChild(row);
                    inputBaru.value = '';
                    boxBaru.classList.add('hidden');
                    bindHapusButtons();
                });
            }

            bindHapusButtons();
        })();
    </script>
</body>
</html>