<!-- Footer -->
<footer class="bg-white border-top py-5 mt-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h4 class="font-weight-bold text-gelap mb-3">Toko Madu Barokah</h4>
                <p class="text-muted text-justify pr-lg-3">
                    Kami menyediakan madu murni berkualitas tinggi yang diperoleh langsung dari peternak terpercaya dan hutan alami. Komitmen kami adalah menjaga keaslian dan kemurnian madu untuk kesehatan keluarga Anda.
                </p>
                <div class="mt-4">
                    <a href="#" class="text-secondary mr-3"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-secondary mr-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-secondary mr-3"><i class="fab fa-whatsapp fa-lg"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                <h6 class="font-weight-bold text-gelap mb-3">Tautan</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('frontend.home') }}" class="text-muted text-decoration-none">Beranda</a></li>
                    <li class="mb-2"><a href="#produk" class="text-muted text-decoration-none">Produk</a></li>
                    <li class="mb-2"><a href="#sejarah" class="text-muted text-decoration-none">Tentang Kami</a></li>
                    <li class="mb-2"><a href="#kontak" class="text-muted text-decoration-none">Kontak</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                <h6 class="font-weight-bold text-gelap mb-3">Bantuan</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Cara Pemesanan</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Pengiriman</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Kebijakan Privasi</a></li>
                    <li class="mb-2"><a href="#" class="text-muted text-decoration-none">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-4">
                <h6 class="font-weight-bold text-gelap mb-3">Kontak Kami</h6>
                <ul class="list-unstyled">
                    <li class="d-flex mb-3 text-muted">
                        <i class="fas fa-map-marker-alt mt-1 mr-3 text-orange"></i>
                        <span>{{ shop_setting('address', 'Jl. Cut Nyak Dien, Mlati Kidul, Kota Kudus') }}</span>
                    </li>
                    <li class="d-flex mb-3 text-muted">
                        <i class="fas fa-phone mt-1 mr-3 text-orange"></i>
                        <a href="https://wa.me/{{ shop_setting('whatsapp', '628977136172') }}" class="text-muted text-decoration-none">
                            {{ shop_setting('phone', '08977136172') }}
                        </a>
                    </li>
                    <li class="d-flex mb-3 text-muted">
                        <i class="fas fa-envelope mt-1 mr-3 text-orange"></i>
                        <span>{{ shop_setting('email', 'info@tokomadubarokah.com') }}</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <hr class="my-4">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
                <p class="small text-muted mb-0">
                    &copy; {{ date('Y') }} <strong>Toko Madu Barokah</strong>. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <span class="mr-2 text-muted small">Metode Pembayaran:</span>
                <i class="fas fa-university fa-lg text-muted mx-1" data-toggle="tooltip" title="Transfer Bank (BCA, BRI, Mandiri, dll)"></i>
                <i class="fas fa-wallet fa-lg text-muted mx-1" data-toggle="tooltip" title="E-Wallet (GoPay, OVO, Dana)"></i>
                <i class="fas fa-hand-holding-usd fa-lg text-muted mx-1" data-toggle="tooltip" title="COD (Bayar di Tempat)"></i>
            </div>
        </div>
    </div>
</footer>
