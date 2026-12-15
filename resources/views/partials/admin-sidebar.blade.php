@php
  $activeMenu = $activeMenu ?? 'produk';
  $operationalLinks = [
      ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'dashboard.svg'],
      ['key' => 'produk', 'label' => 'Produk', 'url' => '/admin-produk-preview', 'icon' => 'products.svg'],
      ['key' => 'pesanan-beli', 'label' => 'Pesanan Beli', 'url' => '/admin/pesanan-beli', 'icon' => 'orders.svg'],
      ['key' => 'pesanan-sewa', 'label' => 'Pesanan Sewa', 'url' => '/admin/pesanan-sewa', 'icon' => 'rentals.svg'],
      ['key' => 'servis', 'label' => 'Servis', 'url' => '/admin/servis', 'icon' => 'service.svg'],
      ['key' => 'pembayaran', 'label' => 'Pembayaran', 'url' => '/admin/pembayaran', 'icon' => 'payments.svg'],
  ];
@endphp

<aside class="admin-sidebar">
  <div class="admin-sidebar__top">
    <a class="admin-brand" href="{{ url('/') }}">
      <span class="admin-brand__mark">
        <img src="{{ asset('images/admin-produk/brand.svg') }}" alt="">
      </span>
      <span class="admin-brand__text">
        <span class="admin-brand__name">Karunia Bike</span>
        <span class="admin-brand__caption">Admin Panel</span>
      </span>
    </a>

    <div class="admin-sidebar__group">
      <p class="admin-sidebar__heading">Operasional</p>
      <nav class="admin-nav" aria-label="Menu operasional">
        @foreach ($operationalLinks as $item)
          <a
            class="admin-nav__link {{ $activeMenu === $item['key'] ? 'is-active' : '' }}"
            href="{{ url($item['url']) }}"
            @if ($activeMenu === $item['key']) aria-current="page" @endif
          >
            <img src="{{ asset('images/admin-produk/' . $item['icon']) }}" alt="">
            <span>{{ $item['label'] }}</span>
          </a>
        @endforeach
      </nav>
    </div>

    <div class="admin-sidebar__group admin-sidebar__group--system">
      <p class="admin-sidebar__heading">Sistem</p>
      <nav class="admin-nav" aria-label="Menu sistem">
        <a class="admin-nav__link {{ $activeMenu === 'pengaturan' ? 'is-active' : '' }}" href="{{ url('/admin/pengaturan') }}" @if ($activeMenu === 'pengaturan') aria-current="page" @endif>
          <img src="{{ asset('images/admin-produk/settings.svg') }}" alt="">
          <span>Pengaturan</span>
        </a>
      </nav>
    </div>
  </div>

  <form class="admin-sidebar__logout" action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="admin-nav__link admin-nav__link--logout" type="submit">
      <img src="{{ asset('images/admin-produk/logout.svg') }}" alt="">
      <span>Keluar</span>
    </button>
  </form>
</aside>
