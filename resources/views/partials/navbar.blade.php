<header class="site-header">
  <div class="container-header header-inner">

    <a href="{{ route('home') }}" class="brand-logo" aria-label="Karunia Bike Store Purwokerto">
      <img
        src="{{ asset('images/logo-karunia-bike.jpg') }}"
        onerror="this.onerror=null;this.src='https://placehold.co/260x64/FFDF00/0B193C?text=KARUNIA+BIKE+PURWOKERTO';"
        alt="Karunia Bike Purwokerto"
      />
    </a>

    <div class="header-actions">
      <nav aria-label="Navigasi Utama" class="main-nav">
        <a href="#beranda" class="nav-link active">Beranda</a>
        <a href="#layanan-utama" class="nav-link">Beli Sepeda</a>
        <a href="#layanan-utama" class="nav-link">Servis</a>
        <a href="#layanan-utama" class="nav-link">Sparepart</a>
        <a href="#layanan-utama" class="nav-link">Sewa Sepeda</a>
        <a href="#kontak" class="nav-link">Kontak</a>
      </nav>

      <div class="header-divider" aria-hidden="true"></div>

      <div class="auth-buttons">
        <a href="#" class="btn-auth-login">Masuk</a>
        <a href="#" class="btn-auth-register">Daftar</a>
      </div>

      <button type="button" id="hamburgerToggle" aria-label="Menu Navigasi" class="hamburger-btn">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>

  </div>

  <div id="mobileDrawer" class="mobile-drawer">
    <div class="mobile-nav-list">
      <a href="#beranda" class="mobile-nav-link active">Beranda</a>
      <a href="#layanan-utama" class="mobile-nav-link">Beli Sepeda</a>
      <a href="#layanan-utama" class="mobile-nav-link">Servis</a>
      <a href="#layanan-utama" class="mobile-nav-link">Sparepart</a>
      <a href="#layanan-utama" class="mobile-nav-link">Sewa Sepeda</a>
      <a href="#kontak" class="mobile-nav-link">Kontak</a>
    </div>
    <div class="mobile-auth-group">
      <a href="#" class="btn-auth-login">Masuk</a>
      <a href="#" class="btn-auth-register">Daftar</a>
    </div>
  </div>
</header>