<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — Karunia Bike Purwokerto</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-[#FFF8F0] text-[#1F2937] font-['Plus_Jakarta_Sans'] min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-3xl border border-[#FED7AA] p-8 shadow-sm space-y-6">
    <div class="text-center space-y-2">
      <div class="w-12 h-12 rounded-full bg-[#C2410C] text-white flex items-center justify-center mx-auto">
        <span class="material-symbols-outlined text-2xl">admin_panel_settings</span>
      </div>
      <span class="inline-block px-3 py-0.5 rounded-full bg-[#FFEDD5] text-[#C2410C] text-xs font-semibold">Portal Pengelola</span>
      <h1 class="text-2xl font-bold">Admin Karunia Bike</h1>
      <p class="text-sm text-[#6B7280]">Hanya akun yang terdaftar sebagai administrator yang dapat mengakses panel operasional.</p>
    </div>

    @if (session('access_denied'))
      <div class="p-4 rounded-2xl bg-[#DC2626]/10 border border-[#DC2626]/30 text-[#DC2626] space-y-1">
        <p class="font-bold text-sm flex items-center gap-1.5">
          <span class="material-symbols-outlined text-base">block</span>
          <span>Akses Ditolak</span>
        </p>
        <p class="text-xs leading-relaxed">
          Akun <strong>{{ session('access_denied') }}</strong> tidak memiliki izin administrator. Silakan masuk menggunakan akun pemilik toko.
        </p>
      </div>
    @endif

    @if (session('error') || session('info'))
      <div class="p-3.5 rounded-xl bg-[#FEF3C7] border border-[#F59E0B]/40 text-xs text-[#783200]">
        {{ session('error') ?? session('info') }}
      </div>
    @endif

    <a href="{{ route('auth.google', ['portal' => 'admin']) }}" class="w-full flex items-center justify-center gap-3 px-5 py-3 rounded-full bg-[#C2410C] hover:bg-[#9A3412] text-white font-semibold text-sm transition-colors shadow-sm">
      <span class="material-symbols-outlined text-lg">login</span>
      <span>Masuk Admin dengan Google</span>
    </a>

    <div class="pt-4 border-t border-[#FED7AA] space-y-2">
      <p class="text-xs text-center text-[#6B7280]">Simulasi Login Cepat (Mode Lokal):</p>
      <form action="{{ route('auth.quick') }}" method="POST">
        @csrf
        <input type="hidden" name="portal" value="admin">
        <input type="hidden" name="email" value="admin@toko.com">
        <input type="hidden" name="name" value="Owner Toko">
        <button type="submit" class="w-full py-2.5 rounded-full bg-[#16A34A]/10 hover:bg-[#16A34A]/20 text-[#16A34A] text-xs font-semibold">
          Tes Masuk sebagai Admin (admin@toko.com)
        </button>
      </form>
      <form action="{{ route('auth.quick') }}" method="POST">
        @csrf
        <input type="hidden" name="portal" value="admin">
        <input type="hidden" name="email" value="tamu@gmail.com">
        <input type="hidden" name="name" value="Tamu">
        <button type="submit" class="w-full py-2.5 rounded-full bg-[#DC2626]/10 hover:bg-[#DC2626]/20 text-[#DC2626] text-xs font-semibold">
          Tes Masuk sebagai Non-Admin (Akses Ditolak)
        </button>
      </form>
    </div>
  </div>
</body>
</html>