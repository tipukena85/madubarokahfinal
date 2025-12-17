@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
<div class="d-flex flex-column h-100 justify-content-center py-4">
    <div class="mb-4 text-center">
        <div class="icon-circle bg-orange-light text-orange mx-auto mb-3" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-user-plus fa-3x"></i>
        </div>
        <h2 class="font-weight-bold text-gelap">Buat Akun Baru</h2>
        <p class="text-muted">Bergabung dan nikmati kemudahan berbelanja</p>
    </div>

    <form id="registerForm" class="user">
        @csrf
        <div class="form-group mb-3">
            <label for="nama" class="font-weight-bold small text-uppercase text-muted">Nama Lengkap</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 rounded-left text-muted">
                        <i class="fas fa-id-card"></i>
                    </span>
                </div>
                <input type="text" class="form-control bg-light border-left-0 rounded-right" id="nama" name="nama"
                    placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
        </div>
        
        <div class="form-group mb-3">
            <label for="username" class="font-weight-bold small text-uppercase text-muted">Username</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 rounded-left text-muted">
                        <i class="fas fa-user"></i>
                    </span>
                </div>
                <input type="text" class="form-control bg-light border-left-0 rounded-right" id="username" name="username"
                    placeholder="Buat username anda" required>
            </div>
            <div class="invalid-feedback">Username wajib diisi.</div>
        </div>

        <div class="form-group mb-3">
            <label for="nohp" class="font-weight-bold small text-uppercase text-muted">Nomor WhatsApp / HP</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 rounded-left text-muted">
                        <i class="fas fa-phone"></i>
                    </span>
                </div>
                <input type="tel" class="form-control bg-light border-left-0 rounded-right" id="nohp" name="nohp"
                    placeholder="Contoh: 08123456789" required>
            </div>
            <div class="invalid-feedback">No HP wajib diisi.</div>
        </div>
        
        <div class="form-group mb-3">
            <label for="password" class="font-weight-bold small text-uppercase text-muted">Password</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 rounded-left text-muted">
                        <i class="fas fa-lock"></i>
                    </span>
                </div>
                <input type="password" class="form-control bg-light border-left-0 border-right-0" id="password" name="password"
                    placeholder="Buat password (min. 6 karakter)" required>
                <div class="input-group-append">
                    <button class="btn btn-light border-left-0 rounded-right text-muted" type="button" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="invalid-feedback">Password wajib diisi.</div>
        </div>

        <div class="form-group mb-4">
            <label for="alamat" class="font-weight-bold small text-uppercase text-muted">Alamat Lengkap</label>
            <textarea class="form-control bg-light" id="alamat" name="alamat" rows="2" 
                placeholder="Masukkan alamat lengkap pengiriman" required></textarea>
            <div class="invalid-feedback">Alamat wajib diisi.</div>
        </div>
        
        <button type="submit" class="btn btn-orange btn-block btn-lg shadow-sm font-weight-bold mb-3" id="submitBtn">
            <span id="submitBtnText">DAFTAR SEKARANG</span>
        </button>

        <div class="text-center text-muted small">
            Dengan mendaftar, Anda menyetujui <a href="#" class="text-orange text-decoration-none">Syarat & Ketentuan</a> kami.
        </div>
        
        <hr class="my-4">
        
        <div class="text-center text-muted">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-orange font-weight-bold text-decoration-none">Masuk Disini</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Toggle password visibility
    $('#togglePassword').click(function() {
        const passwordInput = $('#password');
        const icon = $(this).find('i');
        
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordInput.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
    
    // Register form submission
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();
        
        const $submitBtn = $('#submitBtn');
        const $submitBtnText = $('#submitBtnText');
        
        // Disable submit button
        $submitBtn.prop('disabled', true);
        $submitBtnText.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
        
        $.ajax({
            url: '{{ route("register") }}',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registrasi Berhasil!',
                        text: response.message,
                        showConfirmButton: true,
                        confirmButtonText: 'Login Sekarang',
                        confirmButtonColor: '#F59E0B'
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            window.location.href = '{{ route("login") }}';
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Registrasi Gagal',
                        text: response.message,
                        confirmButtonColor: '#F59E0B'
                    });
                }
            },
            error: function(xhr) {
                let errorMessage = 'Terjadi kesalahan saat registrasi.';
                
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        errorMessage = errors.join(', ');
                    }
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: errorMessage,
                    confirmButtonColor: '#F59E0B'
                });
            },
            complete: function() {
                // Re-enable submit button
                $submitBtn.prop('disabled', false);
                $submitBtnText.text('DAFTAR SEKARANG');
            }
        });
    });
    
    // Validate phone number format
    $('#nohp').on('input', function() {
        let value = $(this).val();
        // Remove non-numeric characters
        value = value.replace(/\D/g, '');
        // Limit to reasonable phone number length
        if (value.length > 15) {
            value = value.substring(0, 15);
        }
        $(this).val(value);
    });
});
</script>
@endpush
