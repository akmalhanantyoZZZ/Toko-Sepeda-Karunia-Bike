@extends('layouts.app')

@section('title', 'Karunia Bike Store Purwokerto — Solusi Lengkap Kebutuhan Sepeda')

@section('content')
  <section id="beranda" class="hero-section">
    <img
      src="https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?auto=format&fit=crop&w=1600&q=80"
      onerror="this.onerror=null;this.src='https://placehold.co/1440x560/0B193C/1E293B?text=Karunia+Bike+Store+Purwokerto';"
      alt="Suasana Toko dan Bengkel Sepeda Karunia Bike Store Purwokerto"
      class="hero-bg-image"
    />
    <div class="hero-overlay" aria-hidden="true"></div>

    <div class="hero-content">
      <h1 class="hero-title">
        Solusi Lengkap Kebutuhan Sepeda Anda di Purwokerto
      </h1>

      <p class="hero-description">
        Karunia Bike Store Purwokerto menyediakan penjualan sepeda utuh maupun tidak utuh, layanan servis dan perawatan berkala, sparepart lengkap, serta penyewaan sepeda untuk berbagai kebutuhan berkendara.
      </p>

      <div class="hero-cta-group">
        <a href="#layanan-utama" class="btn-hero-primary">
          <span>Jelajahi Layanan</span>
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </a>
        <a href="#kontak" class="btn-hero-secondary">
          Hubungi Kami
        </a>
      </div>
    </div>
  </section>

  <section id="layanan-utama" class="services-section">
    <div class="container-main">
      <div class="section-header">
        <span class="section-badge badge-red">Layanan Utama</span>
        <h2 class="section-title">Layanan Karunia Bike Store</h2>
        <p class="section-subtitle">
          Empat layanan utama yang dirancang untuk memenuhi kebutuhan pembelian, perawatan, suku cadang, dan penyewaan sepeda Anda.
        </p>
      </div>

      <div class="services-grid">
        <article class="service-card">
          <div>
            <div class="service-icon-box">
              <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <circle cx="5.5" cy="17.5" r="3.5" />
                <circle cx="18.5" cy="17.5" r="3.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 6a1 1 0 100-2 1 1 0 000 2zm-3 11.5V14l-3-3 4-3 2 3h3" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 17.5L9 11l5 3 4.5 3.5" />
              </svg>
            </div>
            <h3 class="service-title">Beli Sepeda</h3>
            <p class="service-desc">
              Pilihan unit sepeda utuh siap pakai maupun pembelian frame dan komponen tidak utuh sesuai spesifikasi Anda.
            </p>
          </div>
          <a href="#alur-layanan" class="btn-service-detail">Lihat Detail Layanan</a>
        </article>

        <article class="service-card">
          <div>
            <div class="service-icon-box">
              <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
              </svg>
            </div>
            <h3 class="service-title">Servis Sepeda</h3>
            <p class="service-desc">
              Perawatan rutin, penyetelan transmisi dan pengereman, hingga perbaikan menyeluruh agar sepeda tetap optimal.
            </p>
          </div>
          <a href="#alur-layanan" class="btn-service-detail">Lihat Detail Layanan</a>
        </article>

        <article class="service-card">
          <div>
            <div class="service-icon-box">
              <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z" />
              </svg>
            </div>
            <h3 class="service-title">Sparepart Sepeda</h3>
            <p class="service-desc">
              Ketersediaan suku cadang asli dan komponen pendukung seperti ban, rantai, rem, pedal, dan aksesoris sepeda.
            </p>
          </div>
          <a href="#alur-layanan" class="btn-service-detail">Lihat Detail Layanan</a>
        </article>

        <article class="service-card">
          <div>
            <div class="service-icon-box">
              <svg fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="service-title">Sewa Sepeda</h3>
            <p class="service-desc">
              Layanan penyewaan unit sepeda dengan kondisi prima untuk kebutuhan olahraga, rekreasi, maupun mobilitas harian.
            </p>
          </div>
          <a href="#alur-layanan" class="btn-service-detail">Lihat Detail Layanan</a>
        </article>
      </div>
    </div>
  </section>

  <section id="alur-layanan" class="flow-section">
    <div class="container-main">
      <div class="section-header compact-mb">
        <span class="section-badge badge-orange">Alur Layanan</span>
        <h2 class="section-title">Alur Layanan Karunia Bike Store</h2>
        <p class="section-subtitle">
          Tahapan singkat dan terstruktur untuk memudahkan pelanggan dalam mengakses keempat layanan utama kami di Purwokerto.
        </p>
      </div>

      <div class="flow-diagram" aria-label="Ilustrasi Alur Layanan Pengguna">
        <div class="flow-node-user" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="7" r="4" />
            <path d="M4 20c0-3.866 3.582-7 8-7s8 3.134 8 7H4z" />
          </svg>
        </div>

        <div class="flow-track">
          <div class="flow-dashed-line" aria-hidden="true"></div>
          <span class="flow-dot"></span>
          <span class="flow-dot"></span>
          <span class="flow-dot"></span>
          <span class="flow-dot"></span>
          <span class="flow-dot"></span>
          <span class="flow-dot"></span>
        </div>

        <div class="flow-node-user" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="7" r="4" />
            <path d="M4 20c0-3.866 3.582-7 8-7s8 3.134 8 7H4z" />
          </svg>
        </div>
      </div>

      <div class="flow-grid">
        <div class="flow-card">
          <h3 class="flow-card-title">Beli Sepeda (Utuh &amp; Tidak Utuh)</h3>
          <div>
            <a href="#kontak" class="btn-flow-yellow">Lihat Alur Lengkap</a>
          </div>
        </div>

        <div class="flow-card">
          <h3 class="flow-card-title">Servis Sepeda</h3>
          <div>
            <a href="#kontak" class="btn-flow-yellow">Lihat Alur Lengkap</a>
          </div>
        </div>

        <div class="flow-card">
          <h3 class="flow-card-title">Sparepart Sepeda</h3>
          <div>
            <a href="#kontak" class="btn-flow-yellow">Lihat Alur Lengkap</a>
          </div>
        </div>

        <div class="flow-card">
          <h3 class="flow-card-title">Sewa Sepeda</h3>
          <div>
            <a href="#kontak" class="btn-flow-yellow">Lihat Alur Lengkap</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="kontak" class="cta-section">
    <div class="container-main">
      <div class="cta-banner">
        <div class="cta-text-wrap">
          <h2 class="cta-title">
            Siap Berkonsultasi atau Memesan Layanan Sepeda?
          </h2>
          <p class="cta-desc">
            Hubungi Karunia Bike Store Purwokerto untuk menanyakan ketersediaan unit sepeda, jadwal servis bengkel, stok sparepart, maupun reservasi penyewaan sepeda.
          </p>
        </div>

        <div class="cta-action-wrap">
          <a href="https://wa.me/6281228904510" target="_blank" rel="noopener noreferrer" class="btn-cta-yellow">
            <span>Hubungi Toko Sekarang</span>
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection