<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion shadow-sm" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('frontend.home') }}">
        <div class="sidebar-brand-icon">
            @if(shop_setting('logo'))
            <img src="{{ asset('storage/' . shop_setting('logo')) }}" alt="{{ shop_setting('name') }}" style="height: 32px; width: auto;">
            @else
            <i class="fas fa-store"></i>
            @endif
        </div>
        <div class="sidebar-brand-text mx-2">{{ shop_setting('name', 'Admin') }}</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    <div class="sidebar-heading py-2">Katalog</div>

    <li class="nav-item {{ request()->is('admin/kategori*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.kategori.index') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Kategori</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/produk*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.produk.index') }}">
            <i class="fas fa-fw fa-boxes"></i>
            <span>Produk</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    <div class="sidebar-heading py-2">Penjualan</div>

    <li class="nav-item {{ request()->is('admin/pesanan*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.pesanan.index') }}">
            <i class="fas fa-fw fa-shopping-cart"></i>
            <span>Pesanan</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.laporan.index') }}">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Laporan</span>
        </a>
    </li>

    <hr class="sidebar-divider my-0">
    <div class="sidebar-heading py-2">Pengaturan</div>

    <li class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.settings.shop') }}">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pengaturan Toko</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/shipping*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.shipping.index') }}">
            <i class="fas fa-fw fa-truck"></i>
            <span>Kurir & Ongkir</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/payment*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.payment.index') }}">
            <i class="fas fa-fw fa-credit-card"></i>
            <span>Metode Pembayaran</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/user*') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('admin.user.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Kelola Pengguna</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block my-0">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline mt-2">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->