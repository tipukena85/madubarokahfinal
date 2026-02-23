@extends('layouts.frontend')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="cart-container">
    <div class="container pb-5">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent px-0 mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" class="text-muted hover-orange">Beranda</a></li>
                        <li class="breadcrumb-item active text-gelap" aria-current="page">Keranjang</li>
                    </ol>
                </nav>
                <h2 class="font-weight-bold text-gelap mb-0">Keranjang Belanja</h2>
                <p class="text-muted">Kelola produk yang akan Anda beli</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <!-- Alerts -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" id="successAlert">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" id="errorAlert">
                    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                @endif
            </div>
        </div>

        @if($cartItems->count() > 0)
        <div class="row">
            <!-- Left Column: Cart Items -->
            <div class="col-lg-8">
                <div class="cart-items-wrapper">
                    @foreach($cartItems as $item)
                    <div class="card card-cart-item mb-3 border-0 shadow-sm" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="card-body p-3 p-md-4">
                            <div class="row align-items-center">
                                <!-- Product Image -->
                                <div class="col-4 col-md-2 mb-3 mb-md-0">
                                    <div class="position-relative rounded overflow-hidden aspect-ratio-1">
                                        @if($item->produk->gambar)
                                            <img src="{{ asset('storage/' . $item->produk->gambar) }}"
                                                alt="{{ $item->produk->nama_produk }}"
                                                class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center text-muted">
                                                <i class="fas fa-image fa-2x"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Product Details -->
                                <div class="col-8 col-md-5 mb-3 mb-md-0">
                                    <h5 class="mb-1 font-weight-bold text-gelap text-truncate-2">
                                        <a href="#" class="text-decoration-none text-gelap">{{ $item->produk->nama_produk }}</a>
                                    </h5>
                                    
                                    @if($item->produk->kategori)
                                    <span class="badge badge-custom mb-2" style="background-color: {{ $item->produk->kategori->warna ?? '#eee' }}20; color: {{ $item->produk->kategori->warna ?? '#666' }};">
                                        {{ $item->produk->kategori->nama_kategori }}
                                    </span>
                                    @endif
                                    
                                    <div class="d-flex align-items-center mt-1">
                                        <span class="text-muted small mr-2">Stok: {{ $item->produk->stok }}</span>
                                        <span class="text-orange font-weight-bold d-md-none">
                                            Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Quantity & Price (Desktop) -->
                                <div class="col-12 col-md-5">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <!-- Price (Desktop) -->
                                        <div class="d-none d-md-block mr-3 text-right" style="min-width: 100px;">
                                            <div class="text-muted small">Harga Satuan</div>
                                            <div class="font-weight-bold">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</div>
                                        </div>

                                        <!-- Quantity Control -->
                                        <form action="{{ route('frontend.cart.update.item', $item->id) }}" method="POST" class="d-flex align-items-center quantity-form">
                                            @csrf
                                            @method('PUT')
                                            <div class="quantity-control d-flex align-items-center bg-light rounded-pill p-1">
                                                <button type="button" class="btn btn-sm btn-icon btn-minus rounded-circle" {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                    <i class="fas fa-minus small"></i>
                                                </button>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                    min="1" max="{{ $item->produk->stok }}"
                                                    class="form-control form-control-sm border-0 bg-transparent text-center px-2 font-weight-bold"
                                                    style="width: 50px;">
                                                <button type="button" class="btn btn-sm btn-icon btn-plus rounded-circle" {{ $item->quantity >= $item->produk->stok ? 'disabled' : '' }}>
                                                    <i class="fas fa-plus small"></i>
                                                </button>
                                            </div>
                                        </form>

                                        <!-- Delete Button -->
                                        <form action="{{ route('frontend.cart.remove', $item->id) }}" method="POST" class="ml-3">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-link text-danger p-0 delete-item-btn"
                                                data-toggle="tooltip" title="Hapus item">
                                                <i class="far fa-trash-alt fa-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <!-- Mobile Subtotal -->
                                    <div class="d-md-none mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                                        <span class="text-muted small">Subtotal:</span>
                                        <span class="font-weight-bold text-gelap">
                                            Rp {{ number_format($item->quantity * $item->produk->harga, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Bottom Actions -->
                <div class="d-flex justify-content-between align-items-center mt-4 mb-5">
                    <a href="{{ route('frontend.home') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left mr-2"></i> Lanjut Belanja
                    </a>
                    
                    <form action="{{ route('frontend.cart.clear') }}" method="POST" id="clearCartForm">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-link text-muted text-decoration-none clear-cart-btn">
                            <i class="fas fa-trash mr-1"></i> Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="col-lg-4">
                <div class="sticky-summary">
                    <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="mb-0 font-weight-bold text-gelap">Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Total Item</span>
                                <span class="font-weight-bold">{{ $cartItems->sum('quantity') }} pcs</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Total Berat</span>
                                <span class="font-weight-bold">
                                    {{ ceil($cartItems->sum(fn($i) => $i->quantity * ($i->produk->berat ?? 500)) / 1000) }} kg
                                </span>
                            </div>
                            <hr class="my-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="h6 mb-0 text-muted">Total Harga</span>
                                <span class="h4 mb-0 font-weight-bold text-orange">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>
                            
                            <a href="{{ route('frontend.checkout') }}" class="btn btn-orange btn-block btn-lg rounded-pill shadow-orange py-3 pulse-animation">
                                Checkout Sekarang <i class="fas fa-chevron-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    {{-- <!-- Safety Info -->
                    <div class="mt-4 d-flex align-items-start px-3">
                        <i class="fas fa-shield-alt text-success mt-1 mr-3 fa-lg"></i>
                        <div>
                            <h6 class="font-weight-bold mb-1">Jaminan Aman</h6>
                            <p class="small text-muted mb-0">Transaksi Anda dilindungi dengan sistem keamanan terenkripsi.</p>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="row justify-content-center py-5">
            <div class="col-md-8 text-center">
                <div class="empty-state mb-4">
                    <div class="icon-circle bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 120px; height: 120px;">
                        <i class="fas fa-shopping-basket fa-4x text-muted opacity-50"></i>
                    </div>
                    <h3 class="font-weight-bold text-gelap mb-3">Keranjang Belanja Kosong</h3>
                    <p class="text-muted mb-4 lead">Sepertinya Anda belum menambahkan produk apapun.<br>Yuk jelajahi koleksi madu terbaik kami!</p>
                    <a href="{{ route('frontend.home') }}" class="btn btn-orange btn-lg rounded-pill px-5 shadow-orange">
                        <i class="fas fa-search mr-2"></i> Mulai Belanja
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom Styling for Redesigned Cart */
    
    .hover-orange:hover {
        color: #ffa500 !important;
        text-decoration: none;
    }
    
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .aspect-ratio-1 {
        padding-bottom: 100%;
        position: relative;
    }
    
    .object-fit-cover {
        position: absolute;
        top: 0;
        left: 0;
        object-fit: cover;
    }
    
    .badge-custom {
        padding: 0.4em 0.8em;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    /* Card Items */
    .card-cart-item {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.03) !important;
    }
    
    .card-cart-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.08) !important;
        border-color: rgba(204, 132, 0, 0.2) !important;
    }
    
    /* Quantity Control */
    .quantity-control {
        border: 1px solid #eee;
    }
    
    .btn-icon {
        width: 30px;
        height: 30px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        transition: all 0.2s;
    }
    
    .btn-icon:hover:not(:disabled) {
        background-color: #ffa500;
        color: white;
    }
    
    .btn-icon:disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }
    
    /* Sticky Summary */
    .sticky-summary {
        position: -webkit-sticky;
        position: sticky;
        top: 130px; /* Adjust based on navbar height */
        z-index: 90;
    }
    
    .shadow-orange {
        box-shadow: 0 4px 15px rgba(255, 165, 0, 0.3);
    }
    
    .pulse-animation:hover {
        animation: pulse-btn 1s infinite;
    }
    
    @keyframes pulse-btn {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
    
    /* Mobile tweaks */
    @media (max-width: 768px) {
        .card-cart-item .card-body {
            padding: 1rem !important;
        }
    }
    
    /* Remove default number input arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Quantity Buttons Logic
        $('.btn-plus').click(function() {
            const input = $(this).siblings('input');
            const max = parseInt(input.attr('max'));
            let val = parseInt(input.val());
            
            if (val < max) {
                input.val(val + 1).trigger('change');
            }
        });
        
        $('.btn-minus').click(function() {
            const input = $(this).siblings('input');
            let val = parseInt(input.val());
            
            if (val > 1) {
                input.val(val - 1).trigger('change');
            }
        });
        
        // Auto-submit on change
        $('input[name="quantity"]').on('change', function() {
            const form = $(this).closest('form');
            const quantity = parseInt($(this).val());
            const max = parseInt($(this).attr('max'));
            
            if (quantity > max) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Terbatas',
                    text: `Maksimal pembelian untuk produk ini adalah ${max}`,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                $(this).val(max);
                return;
            }
            
            if (quantity < 1) {
                $(this).val(1);
                return;
            }
            
            // Show loading state
            $(this).addClass('text-muted');
            $(this).parent().addClass('opacity-50');
            
            form.submit();
        });
        
        // Confirmation for delete
        $('.delete-item-btn').click(function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            
            Swal.fire({
                title: 'Hapus Produk?',
                text: "Produk akan dihapus dari keranjang belanja Anda",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
        
        // Confirmation for clear cart
        $('.clear-cart-btn').click(function(e) {
            e.preventDefault();
            const form = $('#clearCartForm');
            
            Swal.fire({
                title: 'Kosongkan Keranjang?',
                text: "Semua produk akan dihapus dari keranjang belanja Anda",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kosongkan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
