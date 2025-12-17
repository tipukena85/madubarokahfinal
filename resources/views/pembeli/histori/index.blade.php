@extends('layouts.frontend')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="cart-container">
    <div class="container pb-5">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent px-0 mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" class="text-muted hover-orange">Beranda</a></li>
                        <li class="breadcrumb-item active text-gelap" aria-current="page">Riwayat Transaksi</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="font-weight-bold text-gelap mb-0">Riwayat Pesanan</h2>
                        <p class="text-muted mb-0">Daftar transaksi yang pernah Anda lakukan</p>
                    </div>
                    <a href="{{ route('frontend.home') }}" class="btn btn-outline-secondary rounded-pill d-none d-md-inline-flex align-items-center">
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

        <div class="row">
            <div class="col-12">
                @if($transaksi->count() > 0)
                    <!-- Transaction List -->
                    @foreach($transaksi as $t)
                    @php
                    // Determine unified status
                    $transactionStatus = $t->status;
                    
                    $unifiedStatus = 'pending';
                    $statusLabel = 'Menunggu Pembayaran';
                    $statusColor = 'warning';
                    $statusIcon = 'clock';
                    $badgeClass = 'badge-soft-warning';
                    
                    if (in_array($transactionStatus, ['batal', 'gagal', 'expired'])) {
                        $unifiedStatus = 'canceled';
                        $statusLabel = 'Dibatalkan';
                        $statusColor = 'danger';
                        $statusIcon = 'times-circle';
                        $badgeClass = 'badge-soft-danger';
                    } elseif ($transactionStatus === 'selesai') {
                        $unifiedStatus = 'completed';
                        $statusLabel = 'Selesai';
                        $statusColor = 'success';
                        $statusIcon = 'check-circle';
                        $badgeClass = 'badge-soft-success';
                    } elseif ($transactionStatus === 'dikirim') {
                        $unifiedStatus = 'shipped';
                        $statusLabel = 'Sedang Dikirim';
                        $statusColor = 'primary';
                        $statusIcon = 'truck';
                        $badgeClass = 'badge-soft-primary';
                    } elseif (in_array($transactionStatus, ['dibayar', 'berhasil'])) {
                        $unifiedStatus = 'processing';
                        $statusLabel = 'Sedang Diproses';
                        $statusColor = 'info';
                        $statusIcon = 'box';
                        $badgeClass = 'badge-soft-info';
                    }
                    
                    $hasResi = $t->pengiriman && $t->pengiriman->resi;
                    @endphp

                    <div class="card border-0 shadow-sm rounded-lg mb-4 overflow-hidden transaction-card" data-aos="fade-up">
                        <!-- Card Header -->
                        <div class="card-header bg-white border-bottom p-3 p-md-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                <div class="d-flex align-items-center mb-2 mb-md-0">
                                    <div class="icon-box bg-light text-gelap rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <div class="small text-muted">No. Pesanan</div>
                                        <div class="font-weight-bold text-dark">{{ $t->merchant_ref }}</div>
                                    </div>
                                    <div class="mx-3 border-left h-100 d-none d-md-block" style="height: 30px;"></div>
                                    <div class="d-none d-md-block">
                                        <div class="small text-muted">Tanggal</div>
                                        <div class="text-dark">{{ $t->tanggal_transaksi->format('d M Y, H:i') }}</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="d-md-none text-muted small mr-2">{{ $t->tanggal_transaksi->format('d M Y') }}</span>
                                    <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill d-flex align-items-center">
                                        <i class="fas fa-{{ $statusIcon }} mr-2"></i> {{ $statusLabel }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-0">
                            <div class="row no-gutters">
                                <!-- Product Section -->
                                <div class="col-lg-8 border-right-lg">
                                    <div class="p-3 p-md-4">
                                        @php
                                            $totalItems = $t->detailTransaksi->sum('jumlah');
                                            $firstItem = $t->detailTransaksi->first();
                                        @endphp
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0 mr-3">
                                                @if($firstItem && $firstItem->produk && $firstItem->produk->gambar)
                                                    <img src="{{ asset('storage/' . $firstItem->produk->gambar) }}" 
                                                         alt="{{ $firstItem->produk->nama_produk }}" 
                                                         class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 80px; height: 80px;">
                                                        <i class="fas fa-image fa-2x"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="font-weight-bold text-dark mb-1">
                                                    {{ $firstItem && $firstItem->produk ? $firstItem->produk->nama_produk : 'Produk tidak tersedia' }}
                                                </h6>
                                                <div class="text-muted small mb-2">
                                                    {{ $firstItem->jumlah }} x Rp {{ number_format($firstItem->harga_satuan, 0, ',', '.') }}
                                                </div>
                                                @if($t->detailTransaksi->count() > 1)
                                                    <div class="text-muted small">
                                                        <i class="fas fa-plus-circle text-orange mr-1"></i>
                                                        {{ $t->detailTransaksi->count() - 1 }} produk lainnya
                                                    </div>
                                                @endif
                                                
                                                <!-- Action Buttons for Mobile -->
                                                <div class="d-lg-none mt-3 pt-3 border-top">
                                                    <div class="d-flex flex-column gap-2">
                                                        <a href="{{ route('frontend.history.detail', $t->id) }}" class="btn btn-outline-secondary btn-sm btn-block">
                                                            Detail Transaksi
                                                        </a>
                                                        @if($unifiedStatus === 'pending')
                                                            <a href="{{ route('frontend.confirmation.show', $t->id) }}" class="btn btn-orange btn-sm btn-block">
                                                                Bayar Sekarang
                                                            </a>
                                                        @elseif($unifiedStatus === 'shipped')
                                                            <button type="button" class="btn btn-success btn-sm btn-block" onclick="confirmReceipt({{ $t->id }})">
                                                                Pesanan Diterima
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Timeline Section (Desktop only) -->
                                    <div class="d-none d-lg-block px-4 pb-4">
                                        <div class="timeline-steps">
                                            <div class="timeline-step {{ $unifiedStatus != 'canceled' ? 'active' : 'canceled' }}">
                                                <div class="timeline-content">
                                                    <div class="inner-circle"></div>
                                                    <p class="h6 mt-3 mb-1">Pesanan Dibuat</p>
                                                    <p class="h6 text-muted mb-0 mb-lg-0">{{ $t->created_at->format('d/m H:i') }}</p>
                                                </div>
                                            </div>
                                            <div class="timeline-step {{ in_array($unifiedStatus, ['processing', 'shipped', 'completed']) ? 'active' : '' }}">
                                                <div class="timeline-content">
                                                    <div class="inner-circle"></div>
                                                    <p class="h6 mt-3 mb-1">Dibayar</p>
                                                    <p class="h6 text-muted mb-0 mb-lg-0">
                                                        {{ $t->pembayaran && $t->pembayaran->waktu_bayar ? $t->pembayaran->waktu_bayar->format('d/m H:i') : '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="timeline-step {{ in_array($unifiedStatus, ['shipped', 'completed']) ? 'active' : '' }}">
                                                <div class="timeline-content">
                                                    <div class="inner-circle"></div>
                                                    <p class="h6 mt-3 mb-1">Dikirim</p>
                                                    <p class="h6 text-muted mb-0 mb-lg-0">
                                                        {{ $hasResi ? 'Resi: ' . \Illuminate\Support\Str::limit($t->pengiriman->resi, 10) : '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="timeline-step {{ $unifiedStatus === 'completed' ? 'active' : '' }}">
                                                <div class="timeline-content">
                                                    <div class="inner-circle"></div>
                                                    <p class="h6 mt-3 mb-1">Selesai</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary & Actions Column -->
                                <div class="col-lg-4 bg-light-subtle">
                                    <div class="p-3 p-md-4 h-100 d-flex flex-column justify-content-center border-left-lg">
                                        <div class="mb-3">
                                            <div class="small text-muted mb-1">Total Belanja</div>
                                            <div class="h4 font-weight-bold text-orange mb-0">
                                                Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                                            </div>
                                        </div>
                                        
                                        @if($t->pengiriman)
                                        <div class="mb-4">
                                            <div class="small text-muted mb-1">Pengiriman</div>
                                            <div class="font-weight-bold text-dark d-flex align-items-center">
                                                <i class="fas fa-truck text-muted mr-2"></i>
                                                {{ $t->pengiriman->kurir }} - {{ $t->pengiriman->layanan }}
                                            </div>
                                        </div>
                                        @endif

                                        <div class="d-none d-lg-block">
                                            <div class="d-grid gap-2">
                                                <a href="{{ route('frontend.history.detail', $t->id) }}" class="btn btn-outline-secondary btn-block">
                                                    Detail Transaksi
                                                </a>
                                                
                                                @if($unifiedStatus === 'pending')
                                                    <a href="{{ route('frontend.confirmation.show', $t->id) }}" class="btn btn-orange btn-block pulse-animation">
                                                        Bayar Sekarang
                                                    </a>
                                                @elseif($unifiedStatus === 'shipped')
                                                    <form action="{{ route('frontend.history.confirmReceipt', $t->id) }}" method="POST" id="confirmReceiptForm-{{ $t->id }}">
                                                        @csrf
                                                        <button type="button" class="btn btn-success btn-block" onclick="confirmReceipt({{ $t->id }})">
                                                            Pesanan Diterima
                                                        </button>
                                                    </form>
                                                @endif

                                                <a href="https://wa.me/{{ config('shop.whatsapp') }}?text=Halo, saya ingin bertanya tentang pesanan {{ $t->merchant_ref }}" 
                                                   target="_blank" class="btn btn-success btn-block">
                                                    <i class="fab fa-whatsapp mr-1"></i> Chat Penjual
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    @if($transaksi->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $transaksi->links() }}
                    </div>
                    @endif
                @else
                    <!-- Empty State -->
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <div class="icon-circle bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 120px; height: 120px;">
                                <i class="fas fa-receipt fa-4x text-muted opacity-50"></i>
                            </div>
                        </div>
                        <h4 class="font-weight-bold text-gelap mb-3">Belum Ada Transaksi</h4>
                        <p class="text-muted mb-4 lead">Anda belum melakukan pembelian apapun.<br>Yuk mulai belanja madu berkualitas!</p>
                        <a href="{{ route('frontend.home') }}" class="btn btn-orange btn-lg rounded-pill px-5 shadow-orange">
                            <i class="fas fa-shopping-bag mr-2"></i> Mulai Berbelanja
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Styling Helpers */
    .hover-orange:hover {
        color: #ffa500 !important;
        text-decoration: none;
    }
    
    .bg-light-subtle {
        background-color: #f8f9fa;
    }
    
    /* Badge Styles */
    .badge-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #856404; border: 1px solid rgba(255, 193, 7, 0.2); }
    .badge-soft-success { background-color: rgba(40, 167, 69, 0.1); color: #155724; border: 1px solid rgba(40, 167, 69, 0.2); }
    .badge-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #721c24; border: 1px solid rgba(220, 53, 69, 0.2); }
    .badge-soft-info { background-color: rgba(23, 162, 184, 0.1); color: #0c5460; border: 1px solid rgba(23, 162, 184, 0.2); }
    .badge-soft-primary { background-color: rgba(0, 123, 255, 0.1); color: #004085; border: 1px solid rgba(0, 123, 255, 0.2); }

    /* Card & Layout */
    .transaction-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .transaction-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important;
    }

    /* Timeline Horizontal Steps */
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
    }
    
    @media (min-width: 992px) {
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
    
    .timeline-steps .timeline-step.canceled .inner-circle {
        background-color: #dc3545;
    }
    
    .timeline-steps .timeline-content {
        width: 10rem;
        text-align: center;
    }

    /* Utilities */
    .gap-2 { gap: 0.5rem; }
    .d-grid { display: grid; }
    
    .shadow-orange {
        box-shadow: 0 4px 15px rgba(255, 165, 0, 0.3);
    }

    /* Responsive Borders */
    @media (min-width: 992px) {
        .border-right-lg {
            border-right: 1px solid #dee2e6;
        }
        .border-left-lg {
            border-left: 1px solid #dee2e6;
        }
    }

    /* Pagination Styling */
    .pagination {
        justify-content: center;
        margin-bottom: 0;
    }
    
    .page-link {
        color: #cc8400;
        border-color: #dee2e6;
        padding: 0.5rem 0.75rem;
        margin: 0 2px;
        border-radius: 6px;
    }
    
    .page-link:hover {
        color: #b8790a;
        background-color: rgba(204, 132, 0, 0.1);
        border-color: #cc8400;
    }
    
    .page-item.active .page-link {
        background-color: #cc8400;
        border-color: #cc8400;
        color: white;
    }
    
    .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
    }
</style>
@endpush

@push('scripts')
<script>
    function confirmReceipt(transaksiId) {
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
                document.getElementById('confirmReceiptForm-' + transaksiId).submit();
            }
        });
    }
</script>
@endpush
