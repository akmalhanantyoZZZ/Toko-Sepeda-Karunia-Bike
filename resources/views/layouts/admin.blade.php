<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin') — Karunia Bike</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-produk.css') }}">
  @stack('head')
</head>
<body class="admin-page">
  <div class="admin-shell">
    @include('partials.admin-sidebar', ['activeMenu' => $activeMenu ?? 'produk'])

    <div class="admin-workspace">
      <header class="admin-topbar">
        <h1 class="admin-topbar__title">@yield('header-title', 'Dashboard')</h1>
        <div class="admin-topbar__actions">
          @yield('header-actions')
          <div class="admin-profile">
            <img class="admin-profile__image" src="{{ asset('images/admin-produk/profile-photo.png') }}" alt="">
            <span>{{ auth()->user()->name }}</span>
          </div>
        </div>
      </header>

      <main class="admin-main">
        @yield('content')
      </main>
    </div>
  </div>

  @stack('scripts')
</body>
</html>
