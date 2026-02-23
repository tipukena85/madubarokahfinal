@extends('layouts.app')

@section('title', 'Pengaturan Toko')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Toko</h1>
        <p class="text-gray-500 mt-2 mb-0">Kelola informasi dan pengaturan dasar toko Anda</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-cogs mr-2"></i>Pengaturan Toko
                </h6>
            </div>
            <div class="card-body">
                @if (session('success'))
                <script>
                    $(document).ready(function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: '{{ session('success') }}',
                            showConfirmButton: false,
                            timer: 3000,
                            toast: true,
                            position: 'top-end',
                            timerProgressBar: true
                        });
                    });
                </script>
                @endif

                @if (session('warning'))
                <script>
                    $(document).ready(function() {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Peringatan!',
                            text: '{{ session('warning') }}',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#ffc107'
                        });
                    });
                </script>
                @endif

                @if ($errors->any())
                <script>
                    $(document).ready(function() {
                        let errorMessages = '';
                        @foreach ($errors->all() as $error)
                            errorMessages += '{{ $error }}\n';
                        @endforeach
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessages,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545'
                        });
                    });
                </script>
                @endif

                <form action="{{ route('admin.settings.shop.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Informasi Toko -->
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-store mr-2"></i>Informasi Toko
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nama Toko <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $settings['name']) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tagline">Tagline/Slogan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tagline" name="tagline"
                                    value="{{ old('tagline', $settings['tagline']) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="address">Alamat Toko <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="address" name="address" rows="2" required>{{ old('address', $settings['address']) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phone">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                    value="{{ old('phone', $settings['phone']) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email Toko <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email', $settings['email']) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="logo">Logo Toko</label>
                                <input type="file" class="form-control-file" id="logo" name="logo" accept="image/*">
                                @if(isset($settings['logo']) && $settings['logo'])
                                <small class="text-muted">Logo saat ini: {{ $settings['logo'] }}</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Sosial Media -->
                    {{-- <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-share-alt mr-2"></i>Sosial Media & Kontak
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="whatsapp">WhatsApp (dengan kode negara)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fab fa-whatsapp text-success"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                        value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" placeholder="628123456789">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="instagram">Instagram</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fab fa-instagram text-danger"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" id="instagram" name="instagram"
                                        value="{{ old('instagram', $settings['instagram'] ?? '') }}" placeholder="@username">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="facebook">Facebook</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fab fa-facebook text-primary"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" id="facebook" name="facebook"
                                        value="{{ old('facebook', $settings['facebook'] ?? '') }}" placeholder="username">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4"> --}}

                    <!-- Pengaturan Pengiriman -->
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-shipping-fast mr-2"></i>Pengaturan Pengiriman
                            </h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="warehouse_city_id">Kota Gudang/Origin <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="warehouse_city_id" name="warehouse_city_id"
                                    value="{{ old('warehouse_city_id', $settings['warehouse_city_id']) }}" required>
                                <small class="text-muted">ID kota sesuai RajaOngkir (209 = Kota Kudus)</small>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Simpan Pengaturan
                            </button>
                            <button type="reset" class="btn btn-secondary ml-2">
                                <i class="fas fa-undo mr-2"></i>Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Notification Settings Card -->
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bell mr-2"></i>Pengaturan Notifikasi
                </h6>
                @if(isset($notificationStatus))
                <span class="badge badge-{{ $notificationStatus['success'] ? 'success' : 'danger' }}">
                    <i class="fas fa-{{ $notificationStatus['success'] ? 'check' : 'times' }} mr-1"></i>
                    {{ ucfirst($notificationSettings['driver'] ?? 'log') }}
                    {{ $notificationStatus['success'] ? 'Connected' : 'Disconnected' }}
                </span>
                @endif
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.notification.update') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Mode Notifikasi:</strong>
                                <ul class="mb-0 mt-2">
                                    <li><strong>Log</strong> - Development, hanya mencatat ke log file</li>
                                    <li><strong>Telegram</strong> - Testing, kirim ke bot Telegram Anda</li>
                                    {{-- <li><strong>Fonnte</strong> - Production, kirim via WhatsApp (perlu API token)</li> --}}
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="notification_driver">Driver Notifikasi <span class="text-danger">*</span></label>
                                <select class="form-control" id="notification_driver" name="notification_driver" required>
                                    <option value="log" {{ ($notificationSettings['driver'] ?? 'log') === 'log' ? 'selected' : '' }}>
                                        Log (Development)
                                    </option>
                                    <option value="telegram" {{ ($notificationSettings['driver'] ?? '') === 'telegram' ? 'selected' : '' }}>
                                        Telegram (Testing)
                                    </option>
                                    {{-- <option value="fonnte" {{ ($notificationSettings['driver'] ?? '') === 'fonnte' ? 'selected' : '' }}>
                                        Fonnte WhatsApp (Production)
                                    </option> --}}
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status Notifikasi</label>
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="notification_enabled" name="notification_enabled" value="1"
                                        {{ ($notificationSettings['enabled'] ?? true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="notification_enabled">Aktifkan Notifikasi</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Test Notifikasi</label>
                                <button type="button" class="btn btn-outline-info btn-block" onclick="testNotification()">
                                    <i class="fas fa-paper-plane mr-2"></i>Kirim Test
                                </button>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Telegram Settings -->
                    <div class="row" id="telegram-settings">
                        <div class="col-md-12">
                            <h6 class="text-info mb-3">
                                <i class="fab fa-telegram mr-2"></i>Pengaturan Telegram
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="telegram_bot_token">Bot Token</label>
                                <input type="text" class="form-control" id="telegram_bot_token" name="telegram_bot_token"
                                    value="{{ $notificationSettings['telegram_bot_token'] ?? '' }}"
                                    placeholder="123456789:ABCDefGHI...">
                                <small class="text-muted">Dapatkan dari @BotFather di Telegram</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="telegram_chat_id">Chat ID</label>
                                <input type="text" class="form-control" id="telegram_chat_id" name="telegram_chat_id"
                                    value="{{ $notificationSettings['telegram_chat_id'] ?? '' }}"
                                    placeholder="123456789">
                                <small class="text-muted">Kirim pesan ke bot, lalu ambil chat_id dari getUpdates</small>
                            </div>
                        </div>
                    </div>

                    <!-- Fonnte Settings -->
                    {{-- <div class="row" id="fonnte-settings">
                        <div class="col-md-12">
                            <h6 class="text-success mb-3">
                                <i class="fab fa-whatsapp mr-2"></i>Pengaturan Fonnte (WhatsApp)
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fonnte_api_token">API Token</label>
                                <input type="text" class="form-control" id="fonnte_api_token" name="fonnte_api_token"
                                    value="{{ $notificationSettings['fonnte_api_token'] ?? '' }}"
                                    placeholder="Masukkan Fonnte API Token">
                                <small class="text-muted">Daftar di <a href="https://fonnte.com" target="_blank">fonnte.com</a> (Gratis 1000 pesan/bulan)</small>
                            </div>
                        </div>
                    </div> --}}

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Simpan Pengaturan Notifikasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Info Card -->
<div class="row">
    <div class="col-lg-12">
        <div class="card border-left-info shadow mb-4">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Informasi Pengaturan
                        </div>
                        <div class="text-dark">
                            <small>
                                <strong>Tips:</strong><br>
                                • Pastikan informasi kontak selalu update<br>
                                • WhatsApp dengan format: 628123456789 (gunakan 62 untuk Indonesia)<br>
                                • Warehouse City ID harus sesuai dengan data RajaOngkir<br>
                                • Logo yang direkomendasikan: 500x500px, format PNG/JPG, maksimal 2MB
                            </small>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-info-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- SweetAlert2 CDN (jika belum ada di layout) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function testNotification() {
        Swal.fire({
            title: 'Kirim Test Notifikasi?',
            text: 'Akan mengirim pesan test ke driver yang aktif',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Kirim Test',
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return fetch('{{ route('admin.settings.notification.test') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        throw new Error(data.message || 'Test gagal');
                    }
                    return data;
                })
                .catch(error => {
                    Swal.showValidationMessage(`Error: ${error.message}`);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: result.value.message || 'Test notifikasi berhasil dikirim',
                    timer: 3000
                });
            }
        });
    }

    $(document).ready(function() {
        // Format phone number inputs
        $('#phone, #whatsapp').on('input', function() {
            // Remove non-numeric characters
            this.value = this.value.replace(/\D/g, '');
        });

        // Preview logo before upload
        $('#logo').change(function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add image preview here if needed
                    console.log('Logo selected:', file.name);
                };
                reader.readAsDataURL(file);
            }
        });

        // Validate minimum order vs free shipping
        $('#minimum_order, #free_shipping_minimum').on('input', function() {
            const minOrder = parseFloat($('#minimum_order').val()) || 0;
            const freeShipping = parseFloat($('#free_shipping_minimum').val()) || 0;

            if (freeShipping > 0 && freeShipping < minOrder) {
                $(this).addClass('border-warning');
                if (!$('#shipping-warning').length) {
                    $(this).after('<small id="shipping-warning" class="text-warning">Nilai gratis ongkir sebaiknya lebih besar dari minimum order</small>');
                }
            } else {
                $(this).removeClass('border-warning');
                $('#shipping-warning').remove();
            }
        });
        
        // Form submission confirmation
        $('form').on('submit', function(e) {
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            
            // Add loading state
            submitBtn.prop('disabled', true)
                     .html('<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...');
            
            // Reset button after delay if form doesn't redirect
            setTimeout(() => {
                submitBtn.prop('disabled', false).html(originalText);
            }, 5000);
        });
    });
</script>
@endpush