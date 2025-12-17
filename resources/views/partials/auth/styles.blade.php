
{{-- SB Admin CSS --}}
<link href="{{ asset('assets/sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
{{-- Font Awesome --}}
<link href="{{ asset('assets/sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
{{-- Font Awesome CDN sebagai fallback --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

{{-- Google Fonts: Plus Jakarta Sans --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-orange: #F59E0B; /* Amber 500 */
        --dark-orange: #D97706;    /* Amber 600 */
        --light-orange: #FEF3C7;   /* Amber 100 */
        --dark-text: #1F2937;      /* Gray 800 */
    }

    body,
    html {
        height: 100%;
        margin: 0;
        overflow: hidden;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }
    
    /* Utility Classes */
    .text-orange { color: var(--primary-orange) !important; }
    .bg-orange { background-color: var(--primary-orange) !important; }
    .bg-orange-light { background-color: var(--light-orange) !important; }
    .text-gelap { color: var(--dark-text) !important; }

    .btn-orange {
        background-color: var(--primary-orange);
        border-color: var(--primary-orange);
        color: white;
        transition: all 0.3s;
    }
    .btn-orange:hover {
        background-color: var(--dark-orange);
        border-color: var(--dark-orange);
        color: white;
        transform: translateY(-2px);
    }

    .background-container {
        background-image: url('{{ asset("assets/landingpage/images/photo-1473973266408-ed4e27abdd47.jpg") }}');
        background-size: cover;
        background-position: center;
        height: 100vh;
        width: 100%;
        position: absolute;
        top: 0;
        left: 0;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
    }

    .auth-container {
        position: absolute;
        top: 0;
        right: 0;
        width: 400px;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 30px;
        overflow-y: auto;
        box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
    }

    .card {
        border: none;
        background: transparent;
        box-shadow: none;
    }

    .card-header {
        background-color: #FFA500;
        color: white;
        text-align: center;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
    }

    .card-header p {
        text-align: left;
    }

    .btn-primary {
        background-color: #FFA500;
        border-color: #FFA500;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #FF8C00;
        border-color: #FF8C00;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
        transform: translateY(-1px);
    }

    .form-control:focus {
        border-color: #FFA500;
        box-shadow: 0 0 0 0.2rem rgba(255, 165, 0, 0.25);
    }

    .honey-icon {
        font-size: 48px;
        margin-bottom: 10px;
    }

    .brand-name {
        position: absolute;
        top: 30px;
        left: 50px;
        color: white;
        font-size: 2.5rem;
        font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .brand-name:hover {
        transform: scale(1.05);
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.7);
    }

    .form-control {
        transition: all 0.3s ease;
    }

    .form-control:focus {
        transform: translateY(-1px);
    }

    .input-group-text {
        background-color: #f8f9fa;
        border-color: #ced4da;
    }

    /* Icon Circle */
    .icon-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    /* Form Label */
    .form-label-sm {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #6c757d;
        margin-bottom: 0.3rem;
        display: block;
    }

    @media (max-width: 768px) {
        .auth-container {
            width: 100%;
            position: relative;
            height: auto;
            min-height: 100vh;
            padding: 20px;
        }

        .brand-name {
            display: none;
        }

        .background-container {
            display: none;
        }

        body {
            background: linear-gradient(135deg, #FFA500, #FF8C00);
            overflow-y: auto;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
    }
</style>