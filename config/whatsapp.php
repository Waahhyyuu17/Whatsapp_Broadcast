<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Gateway Provider
    |--------------------------------------------------------------------------
    | Supported: "fonnte", "wablas", "mpedia", "woowa", "dripsender", "custom"
    */
    'gateway' => env('WA_GATEWAY', 'fonnte'),

    'gateways' => [
        'fonnte' => [
            'url'   => env('FONNTE_API_URL', 'https://api.fonnte.com/send'),
            'token' => env('FONNTE_TOKEN', ''),
        ],
        'wablas' => [
            'url'   => env('WABLAS_API_URL', 'https://pedia.cloud/api/send-message'),
            'token' => env('WABLAS_TOKEN', ''),
        ],
        'custom' => [
            'url'    => env('CUSTOM_API_URL', ''),
            'token'  => env('CUSTOM_API_TOKEN', ''),
            'method' => env('CUSTOM_API_METHOD', 'POST'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Anti-Ban Configuration
    |--------------------------------------------------------------------------
    */
    'anti_ban' => [
        // Random delay antar pesan (detik)
        'delay_min' => (int) env('WA_DELAY_MIN', 8),
        'delay_max' => (int) env('WA_DELAY_MAX', 25),

        // Batch settings
        'batch_size'      => (int) env('WA_BATCH_SIZE', 15),
        'batch_delay_min' => (int) env('WA_BATCH_DELAY_MIN', 120),
        'batch_delay_max' => (int) env('WA_BATCH_DELAY_MAX', 300),

        // Limit harian
        'daily_limit' => (int) env('WA_DAILY_LIMIT', 200),

        // Variasi pesan otomatis
        'auto_variation' => env('WA_AUTO_VARIATION', true),

        // Jam operasional (legacy, sudah tidak dipakai untuk membatasi pengiriman -
        // lihat active_sessions di bawah. Tetap disimpan untuk kompatibilitas.)
        'operating_hours' => [
            'start' => (int) env('WA_OPERATING_HOUR_START', 8),
            'end'   => (int) env('WA_OPERATING_HOUR_END', 17),
        ],

        // Operasional 24 jam, terbagi 4 sesi: pagi (04.00-11.00), siang (11.00-15.00),
        // sore (15.00-18.00), malam (18.00-04.00). Hapus salah satu nama sesi dari daftar
        // ini (via env WA_ACTIVE_SESSIONS, dipisah koma) untuk menonaktifkan sesi tersebut.
        'active_sessions' => array_filter(array_map('trim', explode(',', env('WA_ACTIVE_SESSIONS', 'pagi,siang,sore,malam')))),
    ],
];
