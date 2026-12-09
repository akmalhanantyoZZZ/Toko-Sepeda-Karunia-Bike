<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Karunia Bike Store Purwokerto — Solusi Lengkap Kebutuhan Sepeda')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  @stack('styles')
</head>
<body>

  <div class="page-wrapper">
    @include('partials.navbar')

    <main>
      @yield('content')
    </main>

    @include('partials.footer')
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const toggleBtn = document.getElementById('hamburgerToggle');
      const mobileDrawer = document.getElementById('mobileDrawer');

      if (toggleBtn && mobileDrawer) {
        toggleBtn.addEventListener('click', function () {
          mobileDrawer.classList.toggle('is-open');
        });
      }
    });
  </script>
  @stack('scripts')
</body>
</html>