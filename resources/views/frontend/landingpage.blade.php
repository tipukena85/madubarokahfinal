@extends('layouts.frontend')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section id="home" class="hero-section position-relative d-flex align-items-center text-white">
    <div class="hero-overlay"></div>
    <div class="container position-relative text-center z-index-1">
        <h1 class="display-3 font-weight-bold mb-4" data-aos="fade-down" data-aos-duration="1000">
            {{ shop_setting('name', 'Madu Lebah Liar') }}
        </h1>
        <p class="lead mb-5 mx-auto" style="max-width: 700px;" data-aos="fade-up" data-aos-duration="1200">
            {{ shop_setting('tagline', 'Nikmati keaslian madu hutan murni yang dipanen langsung dari alam. Sehat, Alami, dan Berkualitas Tinggi.') }}
        </p>
        <div data-aos="fade-up" data-aos-duration="1400" data-aos-delay="200">
            <a href="#produk" class="btn btn-main btn-lg mr-3 shadow-lg pill-btn">
                <i class="fas fa-shopping-bag mr-2"></i> Belanja Sekarang
            </a>
            <a href="#sejarah" class="btn btn-outline-light btn-lg pill-btn">
                <i class="fas fa-info-circle mr-2"></i> Tentang Kami
            </a>
        </div>
    </div>
    
    <!-- Wave Shape Divider -->
    <div class="custom-shape-divider-bottom-1621311688">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" class="shape-fill"></path>
        </svg>
    </div>
</section>

<!-- Features Info Section -->
<section class="py-5 bg-white features-section">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-6 mb-4">
                <div class="feature-card p-4 h-100">
                    <div class="icon-circle mb-4 mx-auto bg-orange-light text-orange">
                        <i class="fas fa-certificate fa-2x"></i>
                    </div>
                    <h4 class="font-weight-bold mb-3">100% Murni</h4>
                    <p class="text-muted">Madu diambil langsung dari sarang lebah liar tanpa campuran bahan pengawet atau pemanis buatan.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="feature-card p-4 h-100">
                    <div class="icon-circle mb-4 mx-auto bg-orange-light text-orange">
                        <i class="fas fa-heart fa-2x"></i>
                    </div>
                    <h4 class="font-weight-bold mb-3">Sehat & Berkhasiat</h4>
                    <p class="text-muted">Kaya akan nutrisi alami untuk menjaga imunitas tubuh dan kesehatan keluarga Anda.</p>
                </div>
            </div>
            {{-- <div class="col-md-4 mb-4">
                <div class="feature-card p-4 h-100">
                    <div class="icon-circle mb-4 mx-auto bg-orange-light text-orange">
                        <i class="fas fa-certificate fa-2x"></i>
                    </div>
                    <h4 class="font-weight-bold mb-3">100% Murni</h4>
                    <p class="text-muted">Madu diambil langsung dari sarang lebah liar tanpa campuran bahan pengawet atau pemanis buatan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card p-4 h-100">
                    <div class="icon-circle mb-4 mx-auto bg-orange-light text-orange">
                        <i class="fas fa-shipping-fast fa-2x"></i>
                    </div>
                    <h4 class="font-weight-bold mb-3">Pengiriman Cepat</h4>
                    <p class="text-muted">Dikemas dengan aman dan dikirim segera ke seluruh wilayah Indonesia dengan garansi keamanan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card p-4 h-100">
                    <div class="icon-circle mb-4 mx-auto bg-orange-light text-orange">
                        <i class="fas fa-heart fa-2x"></i>
                    </div>
                    <h4 class="font-weight-bold mb-3">Sehat & Berkhasiat</h4>
                    <p class="text-muted">Kaya akan nutrisi alami untuk menjaga imunitas tubuh dan kesehatan keluarga Anda.</p>
                </div>
            </div> --}}
        </div>
    </div>
</section>

<!-- About Section -->
<section id="sejarah" class="py-5 bg-light position-relative">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="position-relative">
                    <div class="about-image-bg"></div>
                    <img src="{{ asset('assets/landingpage/images/banner.png') }}" class="img-fluid rounded shadow-lg position-relative z-index-1 about-img" alt="Tentang Madu Barokah">
                </div>
            </div>
            <div class="col-lg-6 pl-lg-5" data-aos="fade-left">
                <h5 class="text-orange font-weight-bold text-uppercase ls-2 mb-2">Tentang Kami</h5>
                <h2 class="font-weight-bold mb-4 display-4 text-gelap">Toko <span class="text-orange">Madu Barokah</span></h2>
                {{-- <p class="lead text-muted mb-4">
                    {{ shop_setting('name', 'Toko Madu Barokah') }} berlokasi di {{ shop_setting('address', 'Jl. Cut Nyak Dien, Mlati Kidul, Kota Kudus') }}.
                </p> --}}
                <p class="text-muted mb-4">
                    Beroperasi sejak tahun 2016, kami berkomitmen menyediakan madu murni berkualitas. Toko ini merupakan usaha kecil yang tumbuh dari kepercayaan pelanggan, menyediakan produk madu yang diperoleh dari madu asli lebah liar.
                </p>
                {{-- <div class="row mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle text-success mr-3"></i>
                            <span class="font-weight-bold text-gelap">Terpercaya</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle text-success mr-3"></i>
                            <span class="font-weight-bold text-gelap">Higienis</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle text-success mr-3"></i>
                            <span class="font-weight-bold text-gelap">Halal</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle text-success mr-3"></i>
                            <span class="font-weight-bold text-gelap">Asli</span>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</section>

<!-- Product Section -->
<section id="produk" class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h5 class="text-orange font-weight-bold text-uppercase ls-2 mb-2">Katalog</h5>
            <h2 class="font-weight-bold text-gelap mb-3">Produk Pilihan Kami</h2>
            <div class="divider mx-auto bg-orange"></div>
        </div>

        <div class="row">
            @foreach ($produks as $produk)
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card product-card border-0 h-100 shadow-sm overflow-hidden">
                    <div class="product-img-wrapper position-relative">
                        @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" class="card-img-top product-img"
                            alt="{{ $produk->nama_produk }}">
                        @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center product-img-placeholder">
                            <i class="fas fa-image fa-3x text-muted"></i>
                        </div>
                        @endif

                        <!-- Badges -->
                        <div class="product-badges">
                            @if($produk->kategori)
                            <span class="badge badge-pill text-white shadow-sm mb-1 d-block"
                                style="background-color: {{ $produk->kategori->warna ?? '#6C757D' }};">
                                {{ $produk->kategori->nama_kategori }}
                            </span>
                            @endif

                            @if($produk->stok <= 5 && $produk->stok > 0)
                                <span class="badge badge-warning badge-pill shadow-sm">Stok Terbatas</span>
                            @elseif($produk->stok <= 0)
                                <span class="badge badge-danger badge-pill shadow-sm">Habis</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column pt-4 px-4 pb-4">
                        <h5 class="card-title font-weight-bold text-gelap mb-1">
                            <a href="#" class="text-decoration-none text-gelap">{{ $produk->nama_produk }}</a>
                        </h5>
                        <div class="mb-2">
                             <span class="h5 text-orange font-weight-bold">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </span>
                        </div>
                        <p class="card-text text-muted small mb-3 flex-grow-1">{{ Str::limit($produk->deskripsi, 80) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                            <span><i class="fas fa-box text-orange mr-1"></i> Stok: <strong>{{ $produk->stok }}</strong></span>
                            {{-- <span><i class="fas fa-star text-warning"></i> 5.0</span> --}}
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-orange btn-sm flex-grow-1 add-to-cart-btn"
                                    data-id="{{ $produk->id }}"
                                    data-name="{{ $produk->nama_produk }}"
                                    data-price="{{ $produk->harga }}"
                                    data-image="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : '' }}"
                                    data-stock="{{ $produk->stok }}"
                                    {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-cart-plus mr-1"></i> Keranjang
                                </button>
                                
                                @auth
                                <button class="btn btn-orange btn-sm flex-grow-1 checkout-direct-btn"
                                    data-id="{{ $produk->id }}"
                                    data-name="{{ $produk->nama_produk }}"
                                    data-price="{{ $produk->harga }}"
                                    data-stock="{{ $produk->stok }}"
                                    {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-shopping-bag mr-1"></i> Beli
                                </button>
                                @else
                                <button class="btn btn-orange btn-sm flex-grow-1" onclick="showLoginPrompt()">
                                    <i class="fas fa-shopping-bag mr-1"></i> Beli
                                </button>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($produks->isEmpty())
        <div class="text-center py-5">
            <div class="empty-state mb-3">
                <i class="fas fa-box-open fa-4x text-muted opacity-50"></i>
            </div>
            <h5 class="text-muted font-weight-bold">Belum Ada Produk</h5>
            <p class="text-muted">Nantikan produk madu terbaik kami segera hadir.</p>
        </div>
        @endif
        

    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-orange text-white text-center position-relative overflow-hidden">
    <div class="container position-relative z-index-1" data-aos="zoom-in">
        <h2 class="font-weight-bold mb-3">Siap Menikmati Kemurnian Alam?</h2>
        <p class="lead mb-4">Pesan sekarang dan rasakan khasiat madu asli lebah liar untuk kesehatan Anda.</p>
        <a href="#produk" class="btn btn-light text-orange btn-lg pill-btn shadow-lg font-weight-bold px-5">
            Pesan Sekarang
        </a>
    </div>
    <div class="cta-pattern"></div>
</section>

<!-- Contact Section -->
<section id="kontak" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h5 class="text-orange font-weight-bold text-uppercase ls-2 mb-2">Lokasi & Kontak</h5>
            <h2 class="font-weight-bold text-gelap mb-3">Hubungi Kami</h2>
            <div class="divider mx-auto bg-orange"></div>
        </div>

        <div class="row">
            <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="card border-0 shadow-sm h-100 overflow-hidden contact-card">
                    <div class="card-body p-0">
                        <div class="bg-orange p-4 text-white text-center">
                            <i class="fas fa-headset fa-3x mb-3"></i>
                            <h4 class="font-weight-bold">Informasi Kontak</h4>
                            <p class="mb-0">Kami siap melayani Anda</p>
                        </div>
                        <div class="p-4">
                            <div class="media mb-4 align-items-center">
                                <div class="icon-square bg-light text-orange mr-3 rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-map-marker-alt fa-lg"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="mt-0 mb-1 font-weight-bold text-gelap">Alamat Toko</h6>
                                    <p class="text-muted mb-0 small">{{ shop_setting('address', 'Jl. Cut Nyak Dien, Mlati Kidul, Kota Kudus') }}</p>
                                </div>
                            </div>
                            
                            <div class="media mb-4 align-items-center">
                                <div class="icon-square bg-light text-orange mr-3 rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-phone fa-lg"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="mt-0 mb-1 font-weight-bold text-gelap">WhatsApp / Telepon</h6>
                                    <p class="text-muted mb-0 small">
                                        <a href="https://wa.me/{{ shop_setting('whatsapp', '628977136172') }}" target="_blank" class="text-muted text-decoration-none">
                                            {{ shop_setting('phone', '08977136172') }}
                                        </a>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="media mb-4 align-items-center">
                                <div class="icon-square bg-light text-orange mr-3 rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-envelope fa-lg"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="mt-0 mb-1 font-weight-bold text-gelap">Email Support</h6>
                                    <p class="text-muted mb-0 small">
                                        <a href="mailto:{{ shop_setting('email', 'info@tokomadubarokah.com') }}" class="text-muted text-decoration-none">
                                            {{ shop_setting('email', 'info@tokomadubarokah.com') }}
                                        </a>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="media align-items-center">
                                <div class="icon-square bg-light text-orange mr-3 rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-clock fa-lg"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="mt-0 mb-1 font-weight-bold text-gelap">Jam Operasional</h6>
                                    <p class="text-muted mb-0 small">08:00 - 17:00 WIB (Setiap Hari)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7" data-aos="fade-left">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="card-body p-0 h-100">
                        <iframe class="w-100 h-100 border-0" style="min-height: 400px;"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.152479539574!2d110.84144091478017!3d-7.006493894928826!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708a065a6c6c3b%3A0x4828d63c08682b!2sJl.%20Cut%20Nyak%20Dien%2C%20Mlati%20Kidul%2C%20Kota%20Kudus!5e0!3m2!1sen!2sid!4v1621311688062!5m2!1sen!2sid"
                            allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    /* Variables */
    :root {
        /* Softened Orange / Amber Palette */
        --primary-orange: #F59E0B; /* Amber 500 - lebih soft dari #fd7e14 */
        --dark-orange: #D97706;    /* Amber 600 */
        --light-orange: #FEF3C7;   /* Amber 100 */
        --dark-text: #1F2937;      /* Gray 800 */
        --body-font: 'Plus Jakarta Sans', sans-serif;
    }
    
    body {
        font-family: var(--body-font) !important;
    }

    /* Common Utilities */
    .text-gelap { color: var(--dark-text) !important; }
    .text-orange { color: var(--primary-orange) !important; }
    .bg-orange { background-color: var(--primary-orange) !important; }
    .bg-orange-light { background-color: var(--light-orange) !important; }
    .btn-orange {
        background-color: var(--primary-orange);
        border-color: var(--primary-orange);
        color: white;
    }
    .btn-orange:hover {
        background-color: var(--dark-orange);
        border-color: var(--dark-orange);
        color: white;
    }
    .btn-outline-orange {
        color: var(--primary-orange);
        border-color: var(--primary-orange);
    }
    .btn-outline-orange:hover {
        background-color: var(--primary-orange);
        color: white;
    }
    .ls-2 { letter-spacing: 2px; }
    .pill-btn { border-radius: 50px; }
    .divider { height: 4px; width: 60px; border-radius: 2px; }
    .z-index-1 { z-index: 1; }

    /* Hero Section */
    .hero-section {
        min-height: 85vh;
        background-image: url('{{ asset("assets/landingpage/images/banner.png") }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(253, 126, 20, 0.4) 100%);
        z-index: 0;
    }
    .btn-main {
        background-color: var(--primary-orange);
        border: none;
        color: white;
        transition: all 0.3s;
    }
    .btn-main:hover {
        background-color: var(--dark-orange);
        transform: translateY(-2px);
    }
    .custom-shape-divider-bottom-1621311688 {
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        z-index: 2;
    }
    .custom-shape-divider-bottom-1621311688 svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 100px;
    }
    .custom-shape-divider-bottom-1621311688 .shape-fill {
        fill: #FFFFFF;
    }

    /* Features Section */
    .feature-card {
        background: white;
        border-radius: 15px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* About Section */
    .about-img {
        border: 5px solid white;
    }
    .about-image-bg {
        position: absolute;
        top: -20px;
        left: -20px;
        width: 100%;
        height: 100%;
        border: 3px solid var(--primary-orange);
        border-radius: 0.25rem;
        z-index: 0;
    }

    /* Product Cards */
    .product-card {
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    .product-img-wrapper {
        overflow: hidden;
        border-radius: 15px 15px 0 0;
        position: relative;
    }
    .product-img, .product-img-placeholder {
        height: 220px;
        width: 100%;
        object-fit: cover;
    }
    .product-badges {
        position: absolute;
        top: 15px;
        right: 15px;
        text-align: right;
        pointer-events: none;
    }
    .product-card .btn-sm {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        border-radius: 8px;
    }
    .product-card .d-flex.gap-2 {
        gap: 0.5rem;
    }

    /* Animations and Details */
    [data-aos] {
        pointer-events: none;
    }
    [data-aos].aos-animate {
        pointer-events: auto;
    }

    /* Active Nav Link */
    .nav-link.active {
        color: var(--primary-orange) !important;
        font-weight: 700 !important;
    }
    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 8px; /* Lifted up slightly inside padding */
        left: 50%;
        transform: translateX(-50%);
        width: 50%; /* Wider line */
        height: 3px; /* Thicker line */
        background-color: var(--primary-orange);
        border-radius: 10px;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Init Tooltip
        $('[data-toggle="tooltip"]').tooltip();

        // ScrollSpy Implementation
        // Select only sections that have an ID to prevent empty active states on filler sections
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.navbar-nav.mx-auto .nav-link');

        function changeLinkState() {
            let index = sections.length;

            while(--index && window.scrollY + 100 < sections[index].offsetTop) {}
            
            navLinks.forEach((link) => link.classList.remove('active'));
            
            // Check if any section is found
            if (index < 0) return;

            const currentSectionId = sections[index] ? sections[index].id : null;
            
            if (currentSectionId) {
                // Cari link yang href-nya mengandung ID section ini
                navLinks.forEach((link) => {
                    const href = link.getAttribute('href');
                    // Check logic:
                    // 1. If href contains #id (e.g., /#produk or #produk) matches section id
                    // 2. Special case for Home: section is 'home', link usually just '/' or empty hash
                    if (href.includes('#' + currentSectionId)) {
                        link.classList.add('active');
                    } else if (currentSectionId === 'home' && (!href.includes('#') || href.endsWith('#'))) {
                        link.classList.add('active');
                    }
                });
            }
        }

        window.addEventListener('scroll', changeLinkState);
        // Call once on load
        changeLinkState();

        // Smooth Scrolling for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    window.scrollTo({
                        top: targetSection.offsetTop - 70, // Offset for fixed navbar
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Cart notification function menggunakan SweetAlert
        function showNotification(message, type = 'info') {
            Swal.fire({
                icon: type === 'success' ? 'success' : type === 'error' ? 'error' : 'info',
                title: type === 'success' ? 'Berhasil!' : type === 'error' ? 'Error!' : 'Info',
                text: message,
                showConfirmButton: false,
                timer: 3000,
                toast: true,
                position: 'top-end',
                timerProgressBar: true
            });
        }

        @auth
        // Function to update cart count from server for authenticated users
        function updateCartCountFromServer() {
            $.ajax({
                url: '{{ route("frontend.cart.count") }}',
                method: 'GET',
                success: function(response) {
                    const count = response.success ? response.count : 0;
                    const badge = document.getElementById('cartBadge');

                    if (count > 0) {
                        if (badge) {
                            badge.textContent = count > 99 ? '99+' : count;
                            badge.style.display = 'flex';
                        }
                    } else {
                        if (badge) badge.style.display = 'none';
                    }
                },
                error: function(xhr) {
                    console.log('Failed to get cart count:', xhr);
                }
            });
        }

        // Load cart count on page load for authenticated users
        updateCartCountFromServer();
        @else
        // Function to add to localStorage cart for guests
        function addToLocalStorageCart(productId, productName, price, quantity = 1, image = null) {
            const cartKey = 'madu_barokah_cart';
            let cart = [];

            const cartData = localStorage.getItem(cartKey);
            if (cartData) {
                cart = JSON.parse(cartData);
            }

            const existingItem = cart.find(item => item.id == productId);

            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: price,
                    quantity: quantity,
                    image: image,
                    added_at: new Date().toISOString()
                });
            }

            localStorage.setItem(cartKey, JSON.stringify(cart));

            // Update cart display
            updateLocalStorageCartDisplay();

            // Show success message
            showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
        }

        // Function to update localStorage cart display
        function updateLocalStorageCartDisplay() {
            const cartKey = 'madu_barokah_cart';
            const cartData = localStorage.getItem(cartKey);
            const cart = cartData ? JSON.parse(cartData) : [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);

            const badge = document.getElementById('cartBadgeGuest');

            if (count > 0) {
                if (badge) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.style.display = 'flex';
                }
            } else {
                if (badge) badge.style.display = 'none';
            }
        }

        // For guests, load cart from localStorage
        updateLocalStorageCartDisplay();
        @endauth

    });

    // Add to cart functionality - using event delegation
    $(document).on('click', '.add-to-cart-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const btn = $(this);
        const productId = btn.data('id');
        const productName = btn.data('name');
        const price = parseInt(btn.data('price'));
        const image = btn.data('image');
        const stock = parseInt(btn.data('stock'));

        if (stock <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Stok Habis',
                text: 'Produk ini sedang habis',
                confirmButtonColor: '#F59E0B'
            });
            return;
        }

        // Add loading state
        const originalHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        @auth
        // For authenticated users, add to database
        $.ajax({
            url: '{{ route("frontend.cart.add") }}',
            method: 'POST',
            data: {
                id_produk: productId,
                quantity: 1
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 2000,
                        toast: true,
                        position: 'top-end'
                    });
                    // Update cart badge
                    $.get('{{ route("frontend.cart.count") }}', function(res) {
                        if (res.success && res.count > 0) {
                            $('#cartBadge').text(res.count).show();
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message,
                        confirmButtonColor: '#F59E0B'
                    });
                }
            },
            error: function(xhr) {
                let message = 'Gagal menambahkan produk ke keranjang';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message,
                    confirmButtonColor: '#F59E0B'
                });
            },
            complete: function() {
                btn.prop('disabled', false).html(originalHtml);
            }
        });
        @else
        // For guests, add to localStorage
        const cartKey = 'madu_barokah_cart';
        let cart = JSON.parse(localStorage.getItem(cartKey) || '[]');
        
        const existingItem = cart.find(item => item.id == productId);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: productId,
                name: productName,
                price: price,
                quantity: 1,
                image: image
            });
        }
        
        localStorage.setItem(cartKey, JSON.stringify(cart));
        
        // Update badge
        const totalQty = cart.reduce((sum, item) => sum + item.quantity, 0);
        $('#cartBadgeGuest').text(totalQty).show();
        
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk ditambahkan ke keranjang',
            showConfirmButton: false,
            timer: 2000,
            toast: true,
            position: 'top-end'
        });
        
        btn.prop('disabled', false).html(originalHtml);
        @endauth
    });

    // Checkout direct functionality - using event delegation
    $(document).on('click', '.checkout-direct-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const btn = $(this);
        const productId = btn.data('id');
        const productName = btn.data('name');
        const price = parseInt(btn.data('price'));
        const stock = parseInt(btn.data('stock'));

        if (stock <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Stok Habis',
                text: 'Produk ini sedang habis',
                confirmButtonColor: '#F59E0B'
            });
            return;
        }

        // Show confirmation dialog
        Swal.fire({
            title: '<i class="fas fa-shopping-bag text-warning"></i> Checkout',
            html: `
            <div class="checkout-modal">
                <div class="product-name">${productName}</div>
                <div class="price-tag">Rp ${price.toLocaleString('id-ID')}</div>
                <div class="quantity-section">
                    <label>Jumlah</label>
                    <div class="quantity-control">
                        <button type="button" class="qty-btn minus" onclick="decreaseQty()">-</button>
                        <input type="number" id="checkoutQuantity" value="1" min="1" max="${stock}" readonly>
                        <button type="button" class="qty-btn plus" onclick="increaseQty(${stock})">+</button>
                    </div>
                    <small class="stock-info">Stok: ${stock}</small>
                </div>
                <div class="total-section">
                    <span>Total</span>
                    <span id="checkoutTotal" class="total-price">Rp ${price.toLocaleString('id-ID')}</span>
                </div>
            </div>
            <style>
                .checkout-modal { text-align: center; }
                .checkout-modal .product-name { font-size: 1.1rem; font-weight: 600; color: #1F2937; margin-bottom: 5px; }
                .checkout-modal .price-tag { font-size: 1.25rem; font-weight: 700; color: #F59E0B; margin-bottom: 20px; }
                .checkout-modal .quantity-section { margin-bottom: 20px; }
                .checkout-modal .quantity-section label { display: block; font-size: 0.85rem; color: #6B7280; margin-bottom: 8px; }
                .checkout-modal .quantity-control { display: flex; align-items: center; justify-content: center; gap: 0; }
                .checkout-modal .qty-btn { width: 36px; height: 36px; border: 1px solid #E5E7EB; background: #F9FAFB; font-size: 1.2rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
                .checkout-modal .qty-btn.minus { border-radius: 8px 0 0 8px; }
                .checkout-modal .qty-btn.plus { border-radius: 0 8px 8px 0; }
                .checkout-modal .qty-btn:hover { background: #F59E0B; color: white; border-color: #F59E0B; }
                .checkout-modal #checkoutQuantity { width: 50px; height: 36px; text-align: center; border: 1px solid #E5E7EB; border-left: none; border-right: none; font-size: 1rem; font-weight: 600; }
                .checkout-modal .stock-info { display: block; font-size: 0.75rem; color: #9CA3AF; margin-top: 6px; }
                .checkout-modal .total-section { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #FEF3C7; border-radius: 10px; }
                .checkout-modal .total-section span:first-child { font-weight: 500; color: #92400E; }
                .checkout-modal .total-price { font-size: 1.25rem; font-weight: 700; color: #D97706; }
            </style>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-arrow-right"></i> Checkout',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#F59E0B',
            cancelButtonColor: '#6c757d',
            customClass: {
                popup: 'checkout-popup',
                confirmButton: 'checkout-confirm-btn'
            },
            preConfirm: () => {
                const quantity = parseInt(document.getElementById('checkoutQuantity').value);
                if (quantity < 1 || quantity > stock) {
                    Swal.showValidationMessage(`Jumlah harus antara 1 dan ${stock}`);
                    return false;
                }
                return quantity;
            },
            didOpen: () => {
                window.currentPrice = price;
                window.decreaseQty = function() {
                    const input = document.getElementById('checkoutQuantity');
                    let val = parseInt(input.value) || 1;
                    if (val > 1) {
                        input.value = val - 1;
                        document.getElementById('checkoutTotal').textContent = 'Rp ' + (window.currentPrice * (val - 1)).toLocaleString('id-ID');
                    }
                };
                window.increaseQty = function(maxStock) {
                    const input = document.getElementById('checkoutQuantity');
                    let val = parseInt(input.value) || 1;
                    if (val < maxStock) {
                        input.value = val + 1;
                        document.getElementById('checkoutTotal').textContent = 'Rp ' + (window.currentPrice * (val + 1)).toLocaleString('id-ID');
                    }
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const quantity = result.value;

                $.ajax({
                    url: '{{ route("frontend.cart.add") }}',
                    method: 'POST',
                    data: {
                        id_produk: productId,
                        quantity: quantity
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href = '{{ route("frontend.checkout") }}';
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message,
                                confirmButtonColor: '#F59E0B'
                            });
                        }
                    },
                    error: function(xhr) {
                        let message = 'Gagal memproses checkout';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: message,
                            confirmButtonColor: '#F59E0B'
                        });
                    }
                });
            }
        });
    });
</script>
@endpush
@endsection
