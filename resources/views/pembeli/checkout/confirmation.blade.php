@extends('layouts.frontend')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="cart-container">
    <div class="container pb-5">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent px-0 mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" class="text-muted hover-orange">Beranda</a></li>
                        <li class="breadcrumb-item active text-gelap" aria-current="page">Konfirmasi Pembayaran</li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="font-weight-bold text-gelap mb-0">Selesaikan Pembayaran</h2>
                        <p class="text-muted mb-0">Lakukan pembayaran sebelum batas waktu berakhir</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Payment Instructions -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <!-- Timer Card -->
                <div class="card border-0 shadow-sm rounded-lg mb-4 bg-soft-warning" data-aos="fade-up">
                    <div class="card-body p-4 text-center">
                        <div class="mb-2 text-warning font-weight-bold text-uppercase small">Sisa Waktu Pembayaran</div>
                        <div class="h3 font-weight-bold text-dark mb-2" id="countdown-timer">
                            --:--:--
                        </div>
                        <div class="small text-muted">
                            Batas Akhir: {{ $transaksi->expired_time->format('d F Y, H:i') }} WIB
                        </div>
                    </div>
                </div>

                <!-- Payment Method Card -->
                <div class="card border-0 shadow-sm rounded-lg mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0 font-weight-bold text-gelap">
                            <i class="fas fa-wallet mr-2 text-orange"></i>Instruksi Pembayaran
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-lg">
                            <div class="mr-3">
                                @if($paymentChannel && $paymentChannel->icon_url)
                                    <img src="{{ $paymentChannel->icon_url }}" alt="{{ $paymentChannel->name }}" style="height: 40px;">
                                @else
                                    <div class="icon-box bg-white shadow-sm rounded p-2 text-center" style="width: 50px;">
                                        <i class="fas fa-university text-muted fa-lg"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="small text-muted text-uppercase font-weight-bold">Metode Pembayaran</div>
                                <div class="font-weight-bold text-dark">{{ $transaksi->pembayaran->metode ?? 'Transfer Manual' }}</div>
                            </div>
                        </div>

                        <!-- Payment Code / VA -->
                        @if($transaksi->pembayaran && $transaksi->pembayaran->payment_code)
                        <div class="text-center mb-4">
                            <div class="small text-muted mb-2">Kode Pembayaran / Virtual Account</div>
                            <div class="d-flex justify-content-center align-items-center">
                                <div class="h2 font-weight-bold text-primary mb-0 mr-3 letter-spacing-1">{{ $transaksi->pembayaran->payment_code }}</div>
                                <button class="btn btn-outline-primary btn-sm rounded-circle copy-text" data-text="{{ $transaksi->pembayaran->payment_code }}" title="Salin Kode">
                                    <i class="far fa-copy"></i>
                                </button>
                            </div>
                        </div>
                        @endif

                        <!-- QR Code -->
                        @if($transaksi->pembayaran && ($transaksi->pembayaran->qr_string || $transaksi->pembayaran->qr_url))
                        <div class="text-center mb-4">
                            <div class="small text-muted mb-3">Scan QR Code untuk membayar</div>
                            <div class="d-inline-block p-2 border rounded bg-white">
                                @if($transaksi->pembayaran->qr_url)
                                    <img src="{{ $transaksi->pembayaran->qr_url }}" alt="QR Code" class="img-fluid" style="max-width: 200px;">
                                @else
                                    <div id="qrcode"></div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Manual Instructions -->
                        @if(!empty($paymentInstructions))
                        <div class="accordion" id="paymentInstructions">
                            @foreach($paymentInstructions as $index => $instruction)
                            <div class="card border-0 mb-2">
                                <div class="card-header bg-light p-0 border-0" id="heading{{ $index }}">
                                    <h2 class="mb-0">
                                        <button class="btn btn-link btn-block text-left text-dark font-weight-bold p-3 d-flex justify-content-between align-items-center text-decoration-none" type="button" data-toggle="collapse" data-target="#collapse{{ $index }}" aria-expanded="true">
                                            {{ $instruction['title'] ?? 'Langkah Pembayaran' }}
                                            <i class="fas fa-chevron-down small text-muted"></i>
                                        </button>
                                    </h2>
                                </div>
                                <div id="collapse{{ $index }}" class="collapse {{ $index === 0 ? 'show' : '' }}" data-parent="#paymentInstructions">
                                    <div class="card-body bg-white border-top-0 pt-0 pl-4 pr-4 pb-3">
                                        <ol class="pl-3 mb-0 text-muted small">
                                            @foreach($instruction['steps'] as $step)
                                            <li class="mb-2">{{ $step }}</li>
                                            @endforeach
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="alert alert-info border-0 bg-soft-info small">
                            <i class="fas fa-info-circle mr-2"></i> Silakan lakukan transfer sesuai nominal yang tertera dan simpan bukti pembayaran Anda.
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-lg mb-4 sticky-summary" style="top: 100px; z-index: 90;" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0 font-weight-bold text-gelap">
                            <i class="fas fa-receipt mr-2 text-orange"></i>Ringkasan Pesanan
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small text-uppercase">No. Pesanan</span>
                            <span class="font-weight-bold text-dark copy-text" data-text="{{ $transaksi->merchant_ref }}" style="cursor: pointer;">
                                {{ $transaksi->merchant_ref }} <i class="far fa-copy small ml-1 text-muted"></i>
                            </span>
                        </div>

                        <hr class="my-3">

                        @php
                            $subtotal = $transaksi->detailTransaksi->sum('subtotal');
                            $shippingCost = $transaksi->pengiriman ? $transaksi->pengiriman->biaya : 0;
                            $tax = $transaksi->total_harga - $subtotal - $shippingCost;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Harga</span>
                            <span class="font-weight-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Ongkos Kirim</span>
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
                            <span class="text-muted">Biaya Lain</span>
                            <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        <div class="total-box bg-soft-orange p-3 rounded-lg mt-3 mb-4">
                            <div class="text-center">
                                <div class="small text-muted text-uppercase mb-1">Total Tagihan</div>
                                <div class="h3 font-weight-bold text-orange mb-0 copy-text" data-text="{{ $transaksi->total_harga }}" style="cursor: pointer;">
                                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                    <i class="far fa-copy small ml-2" style="font-size: 0.5em; vertical-align: middle;"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-block mb-3 py-2" onclick="checkPaymentStatus()">
                                <i class="fas fa-sync-alt mr-2"></i> Cek Status Pembayaran
                            </button>
                            
                            <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success btn-block mb-3 py-2">
                                <i class="fab fa-whatsapp mr-2"></i> Konfirmasi ke Penjual
                            </a>
                            
                            <a href="{{ route('frontend.home') }}" class="btn btn-outline-secondary btn-block py-2">
                                <i class="fas fa-home mr-2"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-soft-warning { background-color: #fff8e1; border: 1px solid #ffe0b2; }
    .bg-soft-info { background-color: #e3f2fd; }
    .bg-soft-orange { background-color: rgba(255, 165, 0, 0.1); }
    
    .text-warning { color: #ff9800 !important; }
    .text-orange { color: #cc8400 !important; }
    
    .letter-spacing-1 { letter-spacing: 1px; }
    
    .hover-orange:hover {
        color: #ffa500 !important;
        text-decoration: none;
    }
    
    .sticky-summary {
        position: sticky;
        top: 100px;
        z-index: 90;
    }
    
    @media (max-width: 991.98px) {
        .sticky-summary {
            position: static;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
$(document).ready(function() {
    // Generate QR Code if string exists
    @if($transaksi->pembayaran && $transaksi->pembayaran->qr_string && !$transaksi->pembayaran->qr_url)
        var qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "{{ $transaksi->pembayaran->qr_string }}",
            width: 180,
            height: 180,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });
    @endif

    // Countdown Timer
    const expiredTime = new Date("{{ $transaksi->expired_time->format('Y-m-d H:i:s') }}").getTime();
    
    const timerInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = expiredTime - now;
        
        if (distance < 0) {
            clearInterval(timerInterval);
            document.getElementById("countdown-timer").innerHTML = "<span class='text-danger'>WAKTU HABIS</span>";
            return;
        }
        
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById("countdown-timer").innerHTML = 
            (hours < 10 ? "0" + hours : hours) + ":" + 
            (minutes < 10 ? "0" + minutes : minutes) + ":" + 
            (seconds < 10 ? "0" + seconds : seconds);
    }, 1000);

    // Copy Text Function
    $('.copy-text').click(function() {
        const text = $(this).data('text');
        const element = $(this);
        
        navigator.clipboard.writeText(text).then(function() {
            const originalHtml = element.html();
            
            // Show feedback based on element type
            if(element.hasClass('btn')) {
                element.html('<i class="fas fa-check"></i>');
            } else {
                // For text elements, show toast or tooltip
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil disalin',
                    showConfirmButton: false,
                    timer: 1500
                });
            }
            
            setTimeout(function() {
                element.html(originalHtml);
            }, 2000);
        });
    });
});

function checkPaymentStatus() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengecek...';
    btn.disabled = true;

    $.ajax({
        url: window.location.href + '?check_status=1',
        method: 'GET',
        success: function(response) {
            if(response.status === 'berhasil' || response.status === 'dibayar') {
                Swal.fire({
                    icon: 'success',
                    title: 'Pembayaran Berhasil!',
                    text: 'Terima kasih, pembayaran Anda telah kami terima.',
                    confirmButtonText: 'Lihat Detail',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('frontend.history.detail', $transaksi->id) }}";
                    }
                });
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'Belum Terbayar',
                    text: 'Pembayaran belum terdeteksi. Mohon tunggu beberapa saat setelah transfer.',
                    confirmButtonColor: '#cc8400'
                });
            }
        },
        complete: function() {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });
}
</script>
@endpush
