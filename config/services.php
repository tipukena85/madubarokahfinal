<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'rajaongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY'),
        'type' => env('RAJAONGKIR_TYPE', 'starter'),
        'use_fallback' => env('RAJAONGKIR_USE_FALLBACK', false),
    ],

    'binderbyte' => [
        'api_key' => env('BINDERBYTE_API_KEY'),
    ],

    'fonnte' => [
        'api_token' => env('FONNTE_API_TOKEN'),
    ],

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
    ],

    'notification' => [
        // Driver options: 'fonnte' (WhatsApp), 'telegram', 'log' (development)
        'driver' => env('NOTIFICATION_DRIVER', 'log'),
        'enabled' => env('NOTIFICATION_ENABLED', true),
    ],
];
