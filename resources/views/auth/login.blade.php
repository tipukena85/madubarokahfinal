@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="d-flex flex-column h-100 justify-content-center">
    <div class="mb-4 text-center">
        <div class="icon-circle bg-orange-light text-orange mx-auto mb-3" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-user-circle fa-3x"></i>
        </div>
        <h2 class="font-weight-bold text-gelap">Selamat Datang</h2>
        <p class="text-muted">Masuk untuk mengelola pesanan Anda</p>
    </div>

    <form id="loginForm" class="user">
        @csrf
        <div class="form-group mb-4">
            <label for="username" class="font-weight-bold small text-uppercase text-muted">Username</label>
            <div class="input-group input-group-lg">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 rounded-left text-muted">
                        <i class="fas fa-user"></i>
                    </span>
                </div>
                <input type="text" class="form-control bg-light border-left-0 rounded-right @error('username') is-invalid @enderror"
                    id="username" name="username" placeholder="Masukkan username anda" required>
            </div>
            @error('username')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="font-weight-bold small text-uppercase text-muted mb-0">Password</label>
                {{-- <a href="#" class="small text-orange font-weight-bold text-decoration-none" tabindex="-1">Lupa Password?</a> --}}
            </div>
            <div class="input-group input-group-lg mt-2">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0 rounded-left text-muted">
                        <i class="fas fa-lock"></i>
                    </span>
                </div>
                <input type="password" class="form-control bg-light border-left-0 border-right-0 @error('password') is-invalid @enderror"
                    id="password" name="password" placeholder="Masukkan password anda" required>
                <div class="input-group-append">
                    <button class="btn btn-light border-left-0 rounded-right text-muted" type="button" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group mb-4">
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="rememberMe" name="remember">
                <label class="custom-control-label text-muted" for="rememberMe">Ingat saya di perangkat ini</label>
            </div>
        </div>
        
        <button type="submit" class="btn btn-orange btn-block btn-lg shadow-sm font-weight-bold mb-4" id="submitBtn">
            <span id="submitBtnText">MASUK SEKARANG</span>
        </button>

        <div class="text-center text-muted">
            Belum punya akun? <a href="{{ route('register') }}" class="text-orange font-weight-bold text-decoration-none">Daftar Sekarang</a>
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
    
    // Login form submission
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        const $submitBtn = $('#submitBtn');
        const $submitBtnText = $('#submitBtnText');
        
        // Disable submit button
        $submitBtn.prop('disabled', true);
        $submitBtnText.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
        
        $.ajax({
            url: '{{ route("login") }}',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true
                    }).then(function() {
                        window.location.href = response.redirect_url || '/';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: response.message,
                        confirmButtonColor: '#F59E0B'
                    });
                }
            },
            error: function(xhr) {
                let errorMessage = 'Terjadi kesalahan saat login.';
                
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
                $submitBtnText.text('MASUK SEKARANG');
            }
        });
    });
});
</script>
@endpush
