<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin') — Karunia Bike</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-produk.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-panel.css') }}">
  @stack('head')
</head>
<body class="admin-page">
  <div class="admin-shell">
    @include('partials.admin-sidebar', ['activeMenu' => $activeMenu ?? 'produk'])

    <div class="admin-workspace">
      <header class="admin-topbar">
        @hasSection('topbar')
          @yield('topbar')
        @else
          <div class="admin-topbar__heading">
            @hasSection('back-url')
              <a class="admin-topbar__back" href="@yield('back-url')" aria-label="Kembali">
                <img src="{{ asset('images/admin-produk/back.svg') }}" alt="">
              </a>
            @endif
            <h1 class="admin-topbar__title">@yield('header-title')</h1>
          </div>
          <div class="admin-topbar__actions">
            @yield('header-actions')
            @if ($tampilkanProfil ?? true)
              <div class="admin-profile">
                <img class="admin-profile__image" src="{{ asset('images/admin-produk/profile-photo.png') }}" alt="">
                <span>{{ auth()->user()->name }}</span>
              </div>
            @endif
          </div>
        @endif
      </header>

      <main class="admin-main">
        @if (session('error'))
          <div class="admin-errors" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  @if (session('success'))
    <div id="admin-toast" class="admin-toast" role="status">{{ session('success') }}</div>
    <script>
      setTimeout(() => document.getElementById('admin-toast')?.remove(), 6000);
    </script>
  @endif

  @stack('scripts')
</body>
</html>
