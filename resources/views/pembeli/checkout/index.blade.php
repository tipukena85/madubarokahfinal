@extends('layouts.frontend')
@section('title', 'Checkout')

@section('content')
<div class="cart-container">
    <div class="container pb-5">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent px-0 mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" class="text-muted hover-orange">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.cart.index') }}" class="text-muted hover-orange">Keranjang</a></li>
                        <li class="breadcrumb-item active text-gelap" aria-current="page">Checkout</li>
                    </ol>
                </nav>
                <h2 class="font-weight-bold text-gelap mb-0">Pengiriman & Pembayaran</h2>
                <p class="text-muted">Lengkapi detail pengiriman Anda</p>
            </div>
        </div>

        <form action="{{ route('frontend.checkout.process') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="row">
                <!-- Left Column: Shipping Info & Courier -->
                <div class="col-lg-7">
                    <!-- Session Messages -->
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                    @endif
                    @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                    @endif

                    @if($provinces->count() == 0)
                    <div class="alert alert-warning shadow-sm border-0 mb-4">
                        <div class="d-flex">
                            <i class="fas fa-exclamation-triangle fa-2x mr-3 mt-1 text-warning"></i>
                            <div>
                                <h6 class="font-weight-bold">Data Wilayah Belum Tersedia</h6>
                                <p class="mb-0 small">Mohon maaf, sistem pengiriman sedang dalam pemeliharaan. Silakan hubungi admin.</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Shipping Address Card -->
                    <div class="card border-0 shadow-sm rounded-lg mb-4" data-aos="fade-up">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="mb-0 font-weight-bold text-gelap">
                                <i class="fas fa-map-marker-alt mr-2 text-orange"></i>Alamat Pengiriman
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-muted small text-uppercase">Nama Penerima</label>
                                        <input type="text" class="form-control form-control-lg bg-light border-0" name="nama_penerima" value="{{ Auth::user()->nama ?? '' }}" required placeholder="Nama Lengkap">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-muted small text-uppercase">No. Telepon / WA</label>
                                        <input type="text" class="form-control form-control-lg bg-light border-0" name="telepon_penerima" value="{{ Auth::user()->nohp ?? '' }}" required placeholder="08xxxxxxxxxx">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-muted small text-uppercase">Provinsi</label>
                                        <select class="form-control form-control-lg bg-light border-0 custom-select" name="destination_province" id="destinationProvince" required>
                                            <option value="">Pilih Provinsi</option>
                                            @foreach($provinces as $province)
                                            <option value="{{ $province->province_id }}">{{ $province->province_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-muted small text-uppercase">Kota / Kabupaten</label>
                                        <select class="form-control form-control-lg bg-light border-0 custom-select" name="destination_city" id="destinationCity" required disabled>
                                            <option value="">Pilih Provinsi Dahulu</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-muted small text-uppercase">Alamat Lengkap</label>
                                <textarea class="form-control bg-light border-0 address-input" name="alamat_lengkap" rows="3"
                                    placeholder="Jl. Mawar No. 123, RT 01/RW 02, Kel. Maju, Kec. Lancar" required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Courier Selection Card -->
                    <div class="card border-0 shadow-sm rounded-lg mb-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="mb-0 font-weight-bold text-gelap">
                                <i class="fas fa-truck mr-2 text-orange"></i>Metode Pengiriman
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center mb-4">
                                <div class="col-md-6">
                                    <label class="font-weight-bold text-muted small text-uppercase">Pilih Ekspedisi</label>
                                    <select class="form-control form-control-lg bg-light border-0 custom-select" name="courier" id="courierSelect" required disabled>
                                        <option value="">Pilih Alamat Dahulu</option>
                                        <option value="jne">JNE</option>
                                        <option value="pos">POS Indonesia</option>
                                        <option value="tiki">TIKI</option>
                                    </select>
                                    <small class="text-muted" id="courierHint"><i class="fas fa-info-circle"></i> Lengkapi alamat pengiriman terlebih dahulu</small>
                                </div>
                                <div class="col-md-6 mt-3 mt-md-0">
                                    <div class="bg-light p-3 rounded d-flex align-items-center">
                                        <i class="fas fa-box-open fa-2x text-muted mr-3"></i>
                                        <div>
                                            <div class="text-muted small text-uppercase font-weight-bold">Total Berat Paket</div>
                                            <div class="h5 mb-0 font-weight-bold text-gelap" id="totalWeightDisplay">{{ ceil(($totalWeight ?? 1000) / 1000) }} Kg</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="shippingServiceSection" style="display: none;">
                                <label class="font-weight-bold text-muted small text-uppercase mb-3">Layanan Tersedia</label>
                                <div id="shippingServices"></div>
                                <input type="hidden" name="service" id="selectedService">
                                <input type="hidden" name="shipping_cost" id="shippingCost">
                                <input type="hidden" name="selected_shipping_data" id="selectedShippingData">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Card (Moved to Left Column) -->
                    <div class="card border-0 shadow-sm rounded-lg mb-4">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="mb-0 font-weight-bold text-gelap">
                                <i class="fas fa-wallet mr-2 text-orange"></i>Metode Pembayaran
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Payment Selection -->
                             @if($paymentChannels->count() > 0)
                                @foreach($paymentChannels as $group => $channels)
                                    <div class="mb-3">
                                        <h6 class="font-weight-bold text-muted small text-uppercase mb-2">{{ $group }}</h6>
                                        <div class="payment-grid">
                                            @foreach($channels as $channel)
                                            <div class="payment-option">
                                                <input type="radio" name="metode_pembayaran" value="{{ $channel->code }}" 
                                                    id="payment_{{ $channel->code }}" 
                                                    class="payment-input" 
                                                    {{ $loop->parent->first && $loop->first ? ' checked' : '' }}>
                                                <label for="payment_{{ $channel->code }}" class="payment-label">
                                                    <div class="d-flex align-items-center justify-content-between w-100">
                                                        <div class="d-flex align-items-center">
                                                            @if($channel->icon_url)
                                                                <img src="{{ $channel->icon_url }}" alt="{{ $channel->name }}" class="payment-icon mr-2">
                                                            @else
                                                                <div class="payment-icon-fallback mr-2"><i class="fas fa-money-bill-wave"></i></div>
                                                            @endif
                                                            <span class="payment-name">{{ $channel->name }}</span>
                                                        </div>
                                                        @if($channel->fee_flat > 0 || $channel->fee_percent > 0)
                                                            <span class="badge badge-light text-muted small">
                                                                +{{ $channel->fee_flat > 0 ? 'Rp'.number_format($channel->fee_flat,0,',','.') : '' }}
                                                                {{ $channel->fee_percent > 0 ? $channel->fee_percent.'%' : '' }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="check-circle"><i class="fas fa-check"></i></div>
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="manual_transfer" id="payment_manual" class="payment-input" checked>
                                    <label for="payment_manual" class="payment-label">
                                        <div class="d-flex align-items-center">
                                            <div class="payment-icon-fallback mr-2"><i class="fas fa-university"></i></div>
                                            <span class="payment-name">Transfer Manual</span>
                                        </div>
                                        <div class="check-circle"><i class="fas fa-check"></i></div>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Order Summary (Sticky) -->
                <div class="col-lg-5">
                    <!-- Order Items Summary -->
                    <div class="card border-0 shadow-sm rounded-lg mb-4 sticky-summary" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="mb-0 font-weight-bold text-gelap">
                                <i class="fas fa-shopping-bag mr-2 text-orange"></i>Ringkasan Pesanan
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="order-items-scroll p-4" style="max-height: 300px; overflow-y: auto;">
                                @foreach($cartItems as $item)
                                <div class="d-flex mb-3 align-items-center">
                                    <div class="mr-3 flex-shrink-0">
                                        <img src="{{ $item->produk->gambar ? asset('storage/' . $item->produk->gambar) : asset('images/no-image.png') }}"
                                            alt="{{ $item->produk->nama_produk }}"
                                            class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h6 class="mb-1 text-truncate font-weight-bold text-gelap" style="font-size: 0.95rem;">{{ $item->produk->nama_produk }}</h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</small>
                                            <span class="font-weight-bold text-dark small">Rp {{ number_format($item->quantity * $item->produk->harga, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="p-4 bg-light border-top">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal Produk</span>
                                    <span class="font-weight-bold" id="subtotalDisplay">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2" id="shippingCostRow" style="display: none;">
                                    <span class="text-muted">Ongkos Kirim</span>
                                    <span class="font-weight-bold text-dark" id="shippingCostDisplay">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2" id="paymentFeeRow" style="display: none;">
                                    <span class="text-muted">Biaya Admin</span>
                                    <span class="font-weight-bold text-dark" id="paymentFeeDisplay">Rp 0</span>
                                </div>
                                
                                <hr class="my-3">
                                
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <span class="h6 mb-0 font-weight-bold text-gelap">Total Pembayaran</span>
                                    <span class="h4 mb-0 font-weight-bold text-orange" id="totalAmount">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>

                                <button type="submit" class="btn btn-orange btn-block btn-lg rounded-pill shadow-orange py-3 pulse-animation" id="checkoutBtn" disabled>
                                    Buat Pesanan <i class="fas fa-chevron-right ml-2"></i>
                                </button>
                                
                                <a href="{{ route('frontend.cart.index') }}" class="btn btn-link text-muted btn-block mt-2">
                                    Kembali ke Keranjang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Meta Data -->
<meta name="checkout-subtotal" content="{{ $subtotal }}">
<meta name="checkout-total-weight" content="{{ $totalWeight ?? 1000 }}">
<meta name="checkout-origin-city" content="{{ config('shop.warehouse_city_id', 155) }}">

@endsection

@push('styles')
<style>
    /* Form Styling */
    .form-control-lg {
        font-size: 0.95rem;
        padding: 1rem 1.25rem;
        height: auto;
    }
    
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 3px rgba(204, 132, 0, 0.1);
        border-color: #cc8400;
    }
    
    /* Placeholder Styling */
    .form-control::placeholder {
        color: #adb5bd;
        font-weight: 400;
        font-style: italic;
        opacity: 0.7;
    }
    
    .address-input::placeholder {
        font-size: 0.9rem;
    }
    
    .custom-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 12px;
        appearance: none;
    }

    /* Shipping Service Cards */
    .shipping-services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1rem;
    }

    .shipping-service-card {
        border: 2px solid #f1f1f1;
        border-radius: 12px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #fff;
        position: relative;
    }

    .shipping-service-card:hover {
        border-color: #ffe0b2;
        background-color: #fff8e1;
    }

    .shipping-service-card.selected {
        border-color: #cc8400;
        background-color: #fff8e1;
        box-shadow: 0 4px 12px rgba(204, 132, 0, 0.1);
    }

    .shipping-service-card .selected-indicator {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 24px;
        height: 24px;
        background: #cc8400;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        opacity: 0;
        transform: scale(0);
        transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .shipping-service-card.selected .selected-indicator {
        opacity: 1;
        transform: scale(1);
    }

    /* Payment Options */
    .payment-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
    
    @media (max-width: 576px) {
        .payment-grid {
            grid-template-columns: 1fr;
        }
    }

    .payment-option {
        position: relative;
    }

    .payment-input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    .payment-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem;
        border: 2px solid #f1f1f1;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 0;
        background: #fff;
        height: 100%;
    }

    .payment-input:checked + .payment-label {
        border-color: #cc8400;
        background-color: #fff8e1;
    }

    .payment-icon {
        height: 24px;
        width: auto;
        object-fit: contain;
    }
    
    .payment-icon-fallback {
        width: 30px;
        height: 24px;
        background: #eee;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        font-size: 12px;
    }

    .payment-name {
        font-weight: 600;
        font-size: 0.85rem;
        color: #333;
        line-height: 1.3;
    }

    .check-circle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 10px;
        transition: all 0.2s ease;
        flex-shrink: 0;
        margin-left: 10px;
    }

    .payment-input:checked + .payment-label .check-circle {
        background-color: #cc8400;
        border-color: #cc8400;
    }

    /* Sticky Summary */
    .sticky-summary {
        position: sticky;
        top: 100px;
        z-index: 10;
    }
    
    /* Animation */
    .pulse-animation:not(:disabled):hover {
        animation: pulse-btn 1s infinite;
    }
    
    .shadow-orange {
        box-shadow: 0 4px 15px rgba(255, 165, 0, 0.3);
    }
    
    .hover-orange:hover {
        color: #ffa500 !important;
        text-decoration: none;
    }

    /* Courier Hint */
    #courierHint {
        display: block;
        margin-top: 8px;
        font-size: 0.8rem;
    }
    
    /* Disabled Select Styling */
    select:disabled {
        background-color: #e9ecef !important;
        cursor: not-allowed;
        opacity: 0.7;
    }

    /* Responsive */
    @media (max-width: 991.98px) {
        .sticky-summary {
            position: static;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Configuration
        const config = {
            subtotal: parseFloat($('meta[name="checkout-subtotal"]').attr('content')),
            totalWeight: parseInt($('meta[name="checkout-total-weight"]').attr('content')),
            originCity: parseInt($('meta[name="checkout-origin-city"]').attr('content')),
            csrf: $('meta[name="csrf-token"]').attr('content')
        };
        
        // State
        let state = {
            shippingCost: 0,
            paymentFee: 0,
            isValid: false
        };

        // DOM Elements
        const el = {
            province: $('#destinationProvince'),
            city: $('#destinationCity'),
            courier: $('#courierSelect'),
            services: $('#shippingServices'),
            serviceSection: $('#shippingServiceSection'),
            inputs: {
                name: $('input[name="nama_penerima"]'),
                phone: $('input[name="telepon_penerima"]'),
                address: $('textarea[name="alamat_lengkap"]'),
                service: $('#selectedService'),
                cost: $('#shippingCost'),
                data: $('#selectedShippingData'),
                payment: $('input[name="metode_pembayaran"]')
            },
            display: {
                total: $('#totalAmount'),
                shipping: $('#shippingCostDisplay'),
                shippingRow: $('#shippingCostRow'),
                fee: $('#paymentFeeDisplay'),
                feeRow: $('#paymentFeeRow')
            },
            btn: $('#checkoutBtn'),
            form: $('#checkoutForm')
        };

        // Initialize
        init();

        function init() {
            bindEvents();
            validate();
        }

        function bindEvents() {
            el.province.change(loadCities);
            el.city.change(calculateShipping);
            el.courier.change(calculateShipping);
            el.inputs.payment.change(updateTotals);
            
            // Input validation events
            [el.inputs.name, el.inputs.phone, el.inputs.address].forEach(input => {
                input.on('input', validate);
            });

            // Dynamic elements
            $(document).on('click', '.shipping-service-card', selectService);
            
            // Form submit
            el.form.on('submit', confirmSubmit);
        }

        function loadCities() {
            const provinceId = $(this).val();
            resetShipping();
            disableCourier();
            
            if (!provinceId) {
                el.city.html('<option value="">Pilih Provinsi Dahulu</option>').prop('disabled', true);
                return;
            }

            el.city.html('<option value="">Memuat...</option>').prop('disabled', true);

            $.ajax({
                url: `/api/checkout/cities/${provinceId}`,
                method: 'GET',
                success: (res) => {
                    if (res.success && res.data) {
                        let html = '<option value="">Pilih Kota/Kabupaten</option>';
                        res.data.forEach(city => {
                            html += `<option value="${city.rajaongkir_id}">${city.city_name}</option>`;
                        });
                        el.city.html(html).prop('disabled', false);
                    }
                },
                error: () => {
                    Swal.fire('Error', 'Gagal memuat data kota', 'error');
                    el.city.html('<option value="">Gagal Memuat</option>');
                }
            });
        }
        
        function enableCourier() {
            el.courier.prop('disabled', false);
            el.courier.find('option:first').text('Pilih Kurir');
            $('#courierHint').fadeOut();
        }
        
        function disableCourier() {
            el.courier.prop('disabled', true).val('');
            el.courier.find('option:first').text('Pilih Alamat Dahulu');
            $('#courierHint').fadeIn();
        }

        function calculateShipping() {
            const cityId = el.city.val();
            const courier = el.courier.val();

            // Enable courier if city is selected
            if (cityId) {
                enableCourier();
            } else {
                disableCourier();
            }

            if (!cityId || !courier) {
                resetShipping();
                return;
            }

            el.services.html('<div class="text-center p-3"><div class="spinner-border text-warning spinner-border-sm" role="status"></div><div class="small text-muted mt-2">Cek ongkir...</div></div>');
            el.serviceSection.slideDown();

            $.ajax({
                url: '/shipping/calculate',
                method: 'POST',
                data: {
                    origin: config.originCity,
                    destination: cityId,
                    weight: config.totalWeight,
                    courier: courier,
                    _token: config.csrf
                },
                success: (res) => {
                    if (res.success && res.data.length > 0) {
                        renderServices(res.data);
                    } else {
                        el.services.html('<div class="alert alert-warning small">Tidak ada layanan tersedia</div>');
                    }
                },
                error: () => {
                    el.services.html('<div class="alert alert-danger small">Gagal menghitung ongkir</div>');
                }
            });
        }

        function renderServices(couriers) {
            let html = '<div class="shipping-services-grid">';
            
            couriers.forEach(courier => {
                courier.costs.forEach(cost => {
                    cost.cost.forEach(detail => {
                        const serviceData = JSON.stringify({
                            service: cost.service,
                            cost: detail.value,
                            etd: detail.etd,
                            description: cost.description
                        });
                        
                        html += `
                            <div class="shipping-service-card" data-service='${serviceData}'>
                                <div class="selected-indicator"><i class="fas fa-check"></i></div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <div class="font-weight-bold text-dark">${cost.service}</div>
                                        <div class="small text-muted">${cost.description}</div>
                                    </div>
                                    <div class="font-weight-bold text-orange">Rp ${parseInt(detail.value).toLocaleString('id-ID')}</div>
                                </div>
                                <div class="small text-muted bg-light rounded px-2 py-1 d-inline-block">
                                    <i class="far fa-clock mr-1"></i> Estimasi ${detail.etd} Hari
                                </div>
                            </div>
                        `;
                    });
                });
            });
            
            html += '</div>';
            el.services.html(html);
        }

        function selectService() {
            $('.shipping-service-card').removeClass('selected');
            $(this).addClass('selected');
            
            const data = $(this).data('service');
            
            el.inputs.service.val(data.service);
            el.inputs.cost.val(data.cost);
            el.inputs.data.val(JSON.stringify(data));
            
            state.shippingCost = parseInt(data.cost);
            updateTotals();
            validate();
        }

        function updateTotals() {
            // Update display
            if (state.shippingCost > 0) {
                el.display.shipping.text('Rp ' + state.shippingCost.toLocaleString('id-ID'));
                el.display.shippingRow.show();
            } else {
                el.display.shippingRow.hide();
            }

            const total = config.subtotal + state.shippingCost;
            el.display.total.text('Rp ' + total.toLocaleString('id-ID'));
            
            validate();
        }

        function resetShipping() {
            el.serviceSection.slideUp();
            el.services.empty();
            el.inputs.service.val('');
            el.inputs.cost.val('');
            state.shippingCost = 0;
            updateTotals();
        }

        function validate() {
            const isValid = 
                el.inputs.name.val() &&
                el.inputs.phone.val() &&
                el.inputs.address.val() &&
                el.province.val() &&
                el.city.val() &&
                el.courier.val() &&
                el.inputs.service.val() &&
                $('input[name="metode_pembayaran"]:checked').length;
                
            el.btn.prop('disabled', !isValid);
        }

        function confirmSubmit(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Konfirmasi Pesanan',
                text: "Pastikan data pengiriman sudah benar",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#cc8400',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Pesan Sekarang',
                cancelButtonText: 'Cek Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    el.btn.html('<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...').prop('disabled', true);
                    e.target.submit();
                }
            });
        }
    });
</script>
@endpush
