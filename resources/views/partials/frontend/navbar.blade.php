<!-- Navbar -->
<nav class="navbar fixed-top navbar-expand-lg" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand text-gelap font-weight-bold" href="{{ route('frontend.home') }}">
            <i class="fas fa-spa"></i> Toko Madu Barokah
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Menu Tengah -->
            <ul class="navbar-nav mx-auto align-items-center">
                <li class="nav-item px-2">
                    <a class="nav-link text-gelap font-weight-bold" href="{{ route('frontend.home') }}">
                        Beranda
                    </a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link text-gelap font-weight-bold" href="{{ route('frontend.home') }}#produk">
                        Produk
                    </a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link text-gelap font-weight-bold" href="{{ route('frontend.home') }}#sejarah">
                        Tentang Kami
                    </a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link text-gelap font-weight-bold" href="{{ route('frontend.home') }}#kontak">
                        Kontak
                    </a>
                </li>
            </ul>

            <!-- Menu Kanan (User/Cart/Login) -->
            <ul class="navbar-nav align-items-center">
                @auth
                @php
                    $cartCount = \App\Models\Cart::where('id_user', auth()->id())->sum('quantity');
                @endphp
                <li class="nav-item mx-2">
                    <a class="nav-link text-gelap position-relative" href="{{ route('frontend.cart.index') }}" id="cartLink" title="Keranjang">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="cart-badge" id="cartBadge" style="{{ $cartCount > 0 ? 'display: flex;' : 'display: none;' }}">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                    </a>
                </li>
                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle text-gelap font-weight-bold" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user-circle fa-lg mr-1 text-orange"></i> {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="{{ route('frontend.history.index') }}">
                            <i class="fas fa-history mr-2 text-muted"></i> Riwayat Transaksi
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </li>
                @else
                <li class="nav-item mx-2">
                    <a class="nav-link text-gelap cart-guest position-relative" href="#" onclick="showLoginPrompt()" title="Keranjang">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="cart-badge" id="cartBadgeGuest" style="display: none;">0</span>
                    </a>
                </li>
                <li class="nav-item ml-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-orange font-weight-bold px-4 rounded-pill">
                        Login
                    </a>
                </li>
                <li class="nav-item ml-2">
                    <a href="{{ route('register') }}" class="btn btn-orange font-weight-bold px-4 rounded-pill">
                        Daftar
                    </a>
                </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
