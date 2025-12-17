@extends('layouts.frontend')

@section('title', 'Detail Transaksi - ' . $transaksi->merchant_ref)

@section('content')
<div class="cart-container">
    <div class="container pb-5">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent px-0 mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" class="text-muted hover-orange">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.history.index') }}" class="text-muted hover-orange">Riwayat</a></li>
                        <li class="breadcrumb-item active text-gelap" aria-current="page">Detail Transaksi</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="font-weight-bold text-gelap mb-0">Detail Pesanan</h2>
                        <p class="text-muted mb-0">Informasi lengkap tentang transaksi Anda</p>
                    </div>
                    <a href="{{ route('frontend.history.index') }}" class="btn btn-outline-secondary rounded-pill d-none d-md-inline-flex align-items-center">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Session Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @php
            // Status Logic
            $transactionStatus = $transaksi->status;
            $paymentStatus = $transaksi->pembayaran ? $transaksi->pembayaran->status : 'pending';
            
            // Unified status logic (consistent with other pages)
            if (in_array($transactionStatus, ['batal', 'gagal', 'expired'])) {
                $statusColor = 'danger';
                $statusLabel = 'Dibatalkan';
                $statusIcon = 'times-circle';
                $timelineStep = -1;
            } elseif ($transactionStatus === 'selesai') {
                $statusColor = 'success';
                $statusLabel = 'Selesai';
                $statusIcon = 'check-circle';
                $timelineStep = 4;
            } elseif ($transactionStatus === 'dikirim') {
                $statusColor = 'primary';
                $statusLabel = 'Sedang Dikirim';
                $statusIcon = 'truck';
                $timelineStep = 3;
            } elseif (in_array($transactionStatus, ['dibayar', 'berhasil'])) {
                $statusColor = 'info';
                $statusLabel = 'Sedang Diproses';
                $statusIcon = 'box';
                $timelineStep = 2;
            } else {
                $statusColor = 'warning';
                $statusLabel = 'Menunggu Pembayaran';
                $statusIcon = 'clock';
                $timelineStep = 1;
            }
        @endphp

        <!-- Timeline Tracker -->
        <div class="card border-0 shadow-sm rounded-lg mb-4" data-aos="fade-up">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                    <div>
                        <div class="small text-muted text-uppercase font-weight-bold">ID Pesanan</div>
                        <div class="h5 font-weight-bold text-dark mb-0 copy-text" data-text="{{ $transaksi->merchant_ref }}" style="cursor: pointer;" title="Klik untuk menyalin">
                            {{ $transaksi->merchant_ref }} <i class="far fa-copy small text-muted ml-2"></i>
                        </div>
                    </div>
                    <div class="mt-3 mt-md-0 text-md-right">
                        <div class="small text-muted text-uppercase font-weight-bold">Status Pesanan</div>
                        <span class="badge badge-soft-{{ $statusColor }} px-3 py-2 rounded-pill font-size-md">
                            <i class="fas fa-{{ $statusIcon }} mr-2"></i> {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                @if($timelineStep != -1)
                <div class="timeline-wrapper px-md-5">
                    <div class="timeline-steps">
                        <div class="timeline-step {{ $timelineStep >= 1 ? 'active' : '' }}">
                            <div class="timeline-content">
                                <div class="inner-circle"></div>
                                <p class="h6 mt-3 mb-1">Pesanan Dibuat</p>
                                <p class="small text-muted mb-0">{{ $transaksi->created_at->format('d/m H:i') }}</p>
                            </div>
                        </div>
                        <div class="timeline-step {{ $timelineStep >= 2 ? 'active' : '' }}">
                            <div class="timeline-content">
                                <div class="inner-circle"></div>
                                <p class="h6 mt-3 mb-1">Dibayar</p>
                                <p class="small text-muted mb-0">
                                    {{ $transaksi->pembayaran && $transaksi->pembayaran->waktu_bayar ? $transaksi->pembayaran->waktu_bayar->format('d/m H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="timeline-step {{ $timelineStep >= 3 ? 'active' : '' }}">
                            <div class="timeline-content">
                                <div class="inner-circle"></div>
                                <p class="h6 mt-3 mb-1">Dikirim</p>
                                <p class="small text-muted mb-0">
                                    {{ $transaksi->pengiriman && $transaksi->pengiriman->resi ? 'Resi: ' . \Illuminate\Support\Str::limit($transaksi->pengiriman->resi, 10) : '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="timeline-step {{ $timelineStep >= 4 ? 'active' : '' }}">
                            <div class="timeline-content">
                                <div class="inner-circle"></div>
                                <p class="h6 mt-3 mb-1">Selesai</p>
                                <p class="small text-muted mb-0">
                                    {{ $transactionStatus === 'selesai' ? $transaksi->updated_at->format('d/m H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-danger mb-0">
                    <i class="fas fa-times-circle mr-2"></i> Pesanan ini telah dibatalkan pada {{ $transaksi->updated_at->format('d F Y, H:i') }}
                </div>
                @endif
            </div>
        </div>
        
        <div class="row">
            <!-- Left Column - Order Details -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <!-- Order Items -->
                <div class="card border-0 shadow-sm rounded-lg mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0 font-weight-bold text-gelap">
                            <i class="fas fa-shopping-basket mr-2 text-orange"></i>Detail Produk
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 px-4 py-3">Produk</th>
                                        <th class="border-0 py-3 text-center">Qty</th>
                                        <th class="border-0 px-4 py-3 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksi->detailTransaksi as $detail)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 mr-3">
                                                    @if($detail->produk && $detail->produk->gambar)
                                                        <img src="{{ asset('storage/' . $detail->produk->gambar) }}" 
                                                             alt="{{ $detail->produk->nama_produk }}" 
                                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                                            <i class="fas fa-image"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="font-weight-bold text-dark">{{ $detail->produk ? $detail->produk->nama_produk : 'Produk tidak ditemukan' }}</div>
                                                    <div class="small text-muted">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 text-center align-middle">{{ $detail->jumlah }}</td>
                                        <td class="px-4 py-3 text-right align-middle font-weight-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Shipping & Address Info -->
                <div class="card border-0 shadow-sm rounded-lg mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0 font-weight-bold text-gelap">
                            <i class="fas fa-map-marked-alt mr-2 text-orange"></i>Informasi Pengiriman
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <label class="small text-muted text-uppercase font-weight-bold">Penerima</label>
                                <div class="font-weight-bold text-dark mb-1">{{ $transaksi->nama_penerima }}</div>
                                <div class="text-muted small mb-3"><i class="fas fa-phone-alt mr-1"></i> {{ $transaksi->telepon_penerima }}</div>
                                
                                <label class="small text-muted text-uppercase font-weight-bold">Alamat Tujuan</label>
                                <p class="text-dark mb-0">{{ $transaksi->alamat_pengiriman }}</p>
                                @if($transaksi->catatan)
                                    <div class="mt-2 p-2 bg-light rounded small text-muted font-italic">
                                        "{{ $transaksi->catatan }}"
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6 border-left-md">
                                <label class="small text-muted text-uppercase font-weight-bold">Kurir</label>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-box bg-light rounded p-2 mr-3 text-center" style="width: 40px;">
                                        <i class="fas fa-truck text-muted"></i>
                                    </div>
                                    <div>
                                        @if($transaksi->pengiriman)
                                            <div class="font-weight-bold text-dark">{{ strtoupper($transaksi->pengiriman->kurir) }}</div>
                                            <div class="small text-muted">{{ $transaksi->pengiriman->layanan }}</div>
                                        @else
                                            <div class="text-muted">-</div>
                                        @endif
                                    </div>
                                </div>

                                @if($transaksi->pengiriman && $transaksi->pengiriman->resi)
                                <label class="small text-muted text-uppercase font-weight-bold">Nomor Resi</label>
                                <div class="bg-light p-3 rounded d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold text-primary font-monospace">{{ $transaksi->pengiriman->resi }}</span>
                                    <button class="btn btn-sm btn-link text-muted copy-text" data-text="{{ $transaksi->pengiriman->resi }}" title="Salin Resi">
                                        <i class="far fa-copy"></i>
                                    </button>
                                </div>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            onclick="trackShipment('{{ $transaksi->pengiriman->resi }}', '{{ $transaksi->pengiriman->kurir }}')">
                                        <i class="fas fa-truck mr-1"></i> Lacak Pesanan
                                    </button>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Payment Summary -->
            <div class="col-lg-5">
                <!-- Payment Summary -->
                <div class="card border-0 shadow-sm rounded-lg mb-4 sticky-summary" style="top: 100px; z-index: 90;" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0 font-weight-bold text-gelap">
                            <i class="fas fa-file-invoice-dollar mr-2 text-orange"></i>Rincian Pembayaran
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $subtotal = $transaksi->detailTransaksi->sum('subtotal');
                            $shippingCost = $transaksi->pengiriman ? $transaksi->pengiriman->biaya : 0;
                            $tax = $transaksi->total_harga - $subtotal - $shippingCost;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Harga ({{ $transaksi->detailTransaksi->sum('jumlah') }} barang)</span>
                            <span class="font-weight-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Ongkos Kirim</span>
                            <span>
                                @if($shippingCost > 0)
                                    Rp {{ number_format($shippingCost, 0, ',', '.') }}
                                @else
                                    <span class="text-success font-weight-bold">GRATIS</span>
                                @endif
                            </span>
                        </div>
                        
                        @if($tax > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Biaya Lain-lain</span>
                            <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        
                        <hr class="my-3">
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="h6 mb-0 font-weight-bold text-dark">Total Tagihan</span>
                            <span class="h4 mb-0 font-weight-bold text-orange">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                        </div>

                        @if($transaksi->pembayaran)
                        <div class="bg-light rounded p-3 mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small text-muted">Metode Pembayaran</span>
                                <span class="font-weight-bold text-dark">{{ $transaksi->pembayaran->metode }}</span>
                            </div>
                            
                            @if($transaksi->pembayaran->payment_code)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted">Kode Bayar</span>
                                <span class="badge bg-white border px-2 py-1 copy-text" data-text="{{ $transaksi->pembayaran->payment_code }}" style="cursor: pointer;">
                                    {{ $transaksi->pembayaran->payment_code }} <i class="far fa-copy ml-1 text-muted"></i>
                                </span>
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Status</span>
                                <span class="badge badge-soft-{{ $alertClass[$paymentStatus] ?? 'secondary' }}">
                                    {{ ucfirst($paymentStatus) }}
                                </span>
                            </div>
                        </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            @if($paymentStatus === 'pending' && !in_array($transactionStatus, ['batal', 'gagal', 'expired']))
                                <a href="{{ route('frontend.confirmation.show', $transaksi->id) }}" class="btn btn-warning btn-block font-weight-bold pulse-animation py-2 mb-2">
                                    <i class="fas fa-credit-card mr-2"></i> Bayar Sekarang
                                </a>
                            @endif
                            
                            @if($transactionStatus === 'dikirim')
                                <form action="{{ route('frontend.history.confirmReceipt', $transaksi->id) }}" method="POST" id="confirmReceiptForm">
                                    @csrf
                                    <button type="button" class="btn btn-primary btn-block py-2 mb-2" onclick="confirmReceipt()">
                                        <i class="fas fa-check-circle mr-2"></i> Konfirmasi Terima
                                    </button>
                                </form>
                            @endif

                            @if($transactionStatus === 'pending')
                                <form action="{{ route('frontend.history.cancel', $transaksi->id) }}" method="POST" id="cancelOrderForm">
                                    @csrf
                                    <button type="button" class="btn btn-outline-danger btn-block py-2 mb-2" onclick="confirmCancel()">
                                        <i class="fas fa-times-circle mr-2"></i> Batalkan Pesanan
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-outline-success btn-block py-2 mb-2">
                                <i class="fab fa-whatsapp mr-2"></i> Chat Penjual
                            </a>
                            
                            <button class="btn btn-link text-muted btn-block btn-sm" onclick="window.print()">
                                <i class="fas fa-print mr-2"></i> Cetak Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Tracking Modal -->
<div class="modal fade" id="trackingModal" tabindex="-1" role="dialog" aria-labelledby="trackingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="trackingModalLabel">
                    <i class="fas fa-truck mr-2"></i>Lacak Pengiriman
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="trackingLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Memuat...</span>
                    </div>
                    <p class="mt-3 text-muted">Sedang melacak pengiriman...</p>
                </div>
                
                <div id="trackingError" class="d-none">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span id="trackingErrorMessage"></span>
                    </div>
                </div>
                
                <div id="trackingResult" class="d-none">
                    <!-- Summary -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 mb-3 mb-md-0">
                                    <div class="small text-muted text-uppercase">Nomor Resi</div>
                                    <div class="font-weight-bold text-primary h5 mb-0" id="trackingAwb"></div>
                                </div>
                                <div class="col-md-4 text-md-right">
                                    <span class="badge badge-lg px-3 py-2" id="trackingStatus" style="font-size: 0.9rem;"></span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-6 col-md-3">
                                    <div class="small text-muted">Kurir</div>
                                    <div class="font-weight-bold" id="trackingCourier"></div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="small text-muted">Layanan</div>
                                    <div class="font-weight-bold" id="trackingService"></div>
                                </div>
                                <div class="col-6 col-md-3 mt-2 mt-md-0">
                                    <div class="small text-muted">Asal</div>
                                    <div id="trackingOrigin">-</div>
                                </div>
                                <div class="col-6 col-md-3 mt-2 mt-md-0">
                                    <div class="small text-muted">Tujuan</div>
                                    <div id="trackingDestination">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Manifest/History -->
                    <h6 class="font-weight-bold mb-3">
                        <i class="fas fa-history mr-2 text-primary"></i>Riwayat Pengiriman
                    </h6>
                    <div class="tracking-timeline" id="trackingManifest">
                        <!-- Will be populated by JavaScript -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Badge Styles */
    .badge-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #856404; }
    .badge-soft-success { background-color: rgba(40, 167, 69, 0.1); color: #155724; }
    .badge-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #721c24; }
    .badge-soft-info { background-color: rgba(23, 162, 184, 0.1); color: #0c5460; }
    .badge-soft-primary { background-color: rgba(0, 123, 255, 0.1); color: #004085; }
    .badge-soft-secondary { background-color: rgba(108, 117, 125, 0.1); color: #383d41; }
    
    .font-size-md { font-size: 0.9rem; }
    .font-monospace { font-family: 'Courier New', Courier, monospace; }
    
    .hover-orange:hover {
        color: #ffa500 !important;
        text-decoration: none;
    }
    
    /* Timeline */
    .timeline-steps {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 20px;
    }
    
    .timeline-steps .timeline-step {
        align-items: center;
        display: flex;
        flex-direction: column;
        position: relative;
        margin: 0 1rem;
        flex: 1;
        min-width: 80px;
    }
    
    @media (min-width: 768px) {
        .timeline-steps .timeline-step:not(:last-child):after {
            content: "";
            display: block;
            border-top: .25rem solid #e9ecef;
            width: 100%;
            position: absolute;
            left: 50%;
            top: .75rem;
        }
        
        .timeline-steps .timeline-step:not(:first-child):before {
            content: "";
            display: block;
            border-top: .25rem solid #e9ecef;
            width: 100%;
            position: absolute;
            right: 50%;
            top: .75rem;
        }
        
        .timeline-steps .timeline-step.active:not(:last-child):after,
        .timeline-steps .timeline-step.active:not(:first-child):before {
            border-color: #28a745;
        }
        
        .border-left-md {
            border-left: 1px solid #dee2e6;
        }
    }
    
    .timeline-steps .timeline-step .inner-circle {
        border-radius: 1.5rem;
        height: 1.5rem;
        width: 1.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #e9ecef;
        border: 4px solid #fff;
        z-index: 10;
        position: relative;
    }
    
    .timeline-steps .timeline-step.active .inner-circle {
        background-color: #28a745;
    }
    
    .timeline-steps .timeline-content {
        width: 100%;
        text-align: center;
    }
    
    /* Sticky Summary */
    .sticky-summary {
        position: sticky;
        top: 100px;
        z-index: 90;
    }
    
    /* Animation */
    .pulse-animation:hover {
        animation: pulse 1s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
    
    /* Print Styles */
    @media print {
        .btn, .breadcrumb, .sticky-summary { position: static; box-shadow: none; border: 1px solid #ddd; }
        .no-print { display: none; }
        body { background: white; }
    }
    
    @media (max-width: 991.98px) {
        .sticky-summary {
            position: static;
        }
    }
    
    /* Tracking Timeline Styles */
    .tracking-timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .tracking-timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .tracking-item {
        position: relative;
        padding-bottom: 20px;
    }
    
    .tracking-item:last-child {
        padding-bottom: 0;
    }
    
    .tracking-item::before {
        content: '';
        position: absolute;
        left: -24px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #6c757d;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #e9ecef;
    }
    
    .tracking-item.active::before {
        background: #28a745;
        box-shadow: 0 0 0 2px #28a745;
    }
    
    .tracking-item.first::before {
        background: #007bff;
        box-shadow: 0 0 0 2px #007bff;
    }
    
    .tracking-item .tracking-date {
        font-size: 0.75rem;
        color: #6c757d;
    }
    
    .tracking-item .tracking-desc {
        font-weight: 500;
        color: #343a40;
    }
    
    .tracking-item .tracking-location {
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .badge-lg {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Universal copy function
    $('.copy-text').click(function() {
        const text = $(this).data('text');
        const element = $(this);
        const originalContent = element.html();
        
        navigator.clipboard.writeText(text).then(function() {
            element.html('<i class="fas fa-check text-success"></i> Tersalin!');
            setTimeout(function() {
                element.html(originalContent);
            }, 2000);
        });
    });
});

function confirmReceipt() {
    Swal.fire({
        title: 'Konfirmasi Penerimaan',
        text: 'Apakah Anda yakin pesanan sudah diterima dengan baik?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Terima Pesanan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('confirmReceiptForm').submit();
        }
    });
}

function confirmCancel() {
    Swal.fire({
        title: 'Batalkan Pesanan?',
        text: 'Apakah Anda yakin ingin membatalkan pesanan ini? Tindakan ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Tidak'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('cancelOrderForm').submit();
        }
    });
}

function trackShipment(awb, courier) {
    // Show modal
    $('#trackingModal').modal('show');
    
    // Reset modal state
    $('#trackingLoading').removeClass('d-none');
    $('#trackingError').addClass('d-none');
    $('#trackingResult').addClass('d-none');
    
    // Make AJAX request to track
    $.ajax({
        url: '{{ route("shipping.track") }}',
        type: 'POST',
        data: {
            awb: awb,
            courier: courier,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('#trackingLoading').addClass('d-none');
            
            if (response.success && response.data) {
                displayTrackingResult(response.data, awb);
            } else {
                showTrackingError(response.message || 'Gagal melacak pengiriman');
            }
        },
        error: function(xhr) {
            $('#trackingLoading').addClass('d-none');
            
            let errorMsg = 'Terjadi kesalahan saat melacak pengiriman';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            showTrackingError(errorMsg);
        }
    });
}

function showTrackingError(message) {
    $('#trackingErrorMessage').text(message);
    $('#trackingError').removeClass('d-none');
}

function displayTrackingResult(data, awb) {
    // Show result container
    $('#trackingResult').removeClass('d-none');
    
    // Populate summary
    $('#trackingAwb').text(awb);
    
    // Set status badge
    const isDelivered = data.delivered;
    const status = data.summary?.status || (isDelivered ? 'DELIVERED' : 'IN TRANSIT');
    const statusClass = isDelivered ? 'badge-success' : 'badge-warning';
    $('#trackingStatus').removeClass('badge-success badge-warning badge-info badge-danger')
                        .addClass(statusClass)
                        .text(status);
    
    // Populate courier info
    if (data.summary) {
        $('#trackingCourier').text(data.summary.courier_name || data.summary.courier_code?.toUpperCase() || '-');
        $('#trackingService').text(data.summary.service_code || '-');
        $('#trackingOrigin').text(data.summary.origin || '-');
        $('#trackingDestination').text(data.summary.destination || '-');
    }
    
    // Populate manifest/history
    const manifestContainer = $('#trackingManifest');
    manifestContainer.empty();
    
    if (data.manifest && data.manifest.length > 0) {
        data.manifest.forEach(function(item, index) {
            const isFirst = index === 0;
            const isDeliveredItem = (item.manifest_description || '').toLowerCase().includes('delivered') || 
                                   (item.manifest_description || '').toLowerCase().includes('diterima');
            
            let itemClass = '';
            if (isFirst) itemClass = 'first';
            else if (isDeliveredItem) itemClass = 'active';
            
            const location = item.city_name || '';
            
            const html = `
                <div class="tracking-item ${itemClass}">
                    <div class="tracking-date">
                        ${item.manifest_date || ''} ${item.manifest_time || ''}
                    </div>
                    <div class="tracking-desc">
                        ${item.manifest_description || '-'}
                    </div>
                    ${location ? `<div class="tracking-location"><i class="fas fa-map-marker-alt mr-1"></i>${location}</div>` : ''}
                </div>
            `;
            manifestContainer.append(html);
        });
    } else {
        manifestContainer.html('<p class="text-muted">Belum ada riwayat pengiriman</p>');
    }
}
</script>
@endpush
