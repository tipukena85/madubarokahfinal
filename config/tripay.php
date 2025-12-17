<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tripay Payment Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi dengan Tripay Payment Gateway.
    | Pastikan semua kredensial diisi di file .env
    |
    | Dokumentasi: https://tripay.co.id/developer
    |
    */

    // API Key dari dashboard Tripay (wajib diisi di .env)
    'api_key' => env('TRIPAY_API_KEY', ''),

    // Private Key untuk signature (wajib diisi di .env)
    'private_key' => env('TRIPAY_PRIVATE_KEY', ''),

    // Merchant Code dari dashboard Tripay (wajib diisi di .env)
    'merchant_code' => env('TRIPAY_MERCHANT_CODE', ''),

    // Base URL API (sandbox untuk testing, production untuk live)
    // Sandbox: https://tripay.co.id/api-sandbox
    // Production: https://tripay.co.id/api
    'base_url' => env('TRIPAY_BASE_URL', 'https://tripay.co.id/api-sandbox'),

    // URL untuk menerima callback dari Tripay
    'callback_url' => env('TRIPAY_CALLBACK_URL'),

    // URL redirect setelah pembayaran
    'return_url' => env('TRIPAY_RETURN_URL'),
];
