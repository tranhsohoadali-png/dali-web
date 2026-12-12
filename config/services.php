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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Trợ lý viết mô tả sản phẩm (Anthropic Claude). Để trống key -> dùng bản mẫu (không AI).
    'anthropic' => [
        'key'   => env('ANTHROPIC_API_KEY'),
        'model' => env('ANTHROPIC_MODEL', 'claude-opus-5'),
    ],

    // App "thay tên mẫu" (FastAPI nội bộ) — sinh 3MF in tên từ đơn Đi-đơn-hộ.
    'thayten' => [
        'url'  => env('THAYTEN_URL', 'http://127.0.0.1:8021'),
        'khoa' => env('THAYTEN_KHOA'),
    ],

    // Binance USDⓈ-M Futures (đồng bộ nhật ký Futures bằng khóa chỉ đọc)
    'binance' => [
        'fapi' => env('BINANCE_FAPI_URL', 'https://fapi.binance.com'),
        'sapi' => env('BINANCE_SAPI_URL', 'https://api.binance.com'),
    ],

];
