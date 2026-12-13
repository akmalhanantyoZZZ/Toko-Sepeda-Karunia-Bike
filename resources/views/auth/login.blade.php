<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Pelanggan — Karunia Bike Purwokerto</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-[#FFF8F0] text-[#1F2937] font-['Plus_Jakarta_Sans'] min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-3xl border border-[#FED7AA] p-8 shadow-sm space-y-6">
    <div class="text-center space-y-2">
      <div class="w-12 h-12 rounded-full bg-[#FFEDD5] text-[#C2410C] flex items-center justify-center mx-auto">
        <span class="material-symbols-outlined text-2xl">pedal_bike</span>
      </div>
      <h1 class="text-2xl font-bold">Masuk ke Karunia Bike</h1>
      <p class="text-sm text-[#6B7280]">Masuk untuk membeli sepeda, menyewa unit, dan memantau servis.</p>
    </div>

    @if (session('error') || session('info'))
      <div class="p-3.5 rounded-xl bg-[#FEF3C7] border border-[#F59E0B]/40 text-xs text-[#783200]">
        {{ session('error') ?? session('info') }}
      </div>
    @endif

    <a href="{{ route('auth.google', ['portal' => 'customer']) }}" class="w-full flex items-center justify-center gap-3 px-5 py-3 rounded-full border border-[#E5E2DE] bg-white hover:bg-[#FFF1E6] font-semibold text-sm transition-colors shadow-sm">
      <span class="material-symbols-outlined text-[#C2410C]">login</span>
      <span>Lanjutkan dengan Google</span>
    </a>

    <div class="pt-4 border-t border-[#FED7AA] space-y-2">
      <p class="text-xs text-center text-[#6B7280]">Simulasi Login Cepat (Mode Lokal):</p>
      <form action="{{ route('auth.quick') }}" method="POST">
        @csrf
        <input type="hidden" name="portal" value="customer">
        <input type="hidden" name="email" value="pelanggan@gmail.com">
        <input type="hidden" name="name" value="Rizky Pratama">
        <button type="submit" class="w-full py-2.5 rounded-full bg-[#FFF1E6] hover:bg-[#FFEDD5] text-[#C2410C] text-xs font-semibold">
          Masuk sebagai Pelanggan (Rizky Pratama)
        </button>
      </form>
    </div>

    <div class="flex items-center justify-between pt-2 text-xs text-[#6B7280]">
      <a href="{{ url('/') }}" class="hover:text-[#C2410C]">&larr; Beranda</a>
      <a href="{{ route('admin.login') }}" class="font-semibold text-[#C2410C] hover:underline">Portal Login Admin &rarr;</a>
    </div>
  </div>
</body>
</html>