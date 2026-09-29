<?php

return [
    // ================== asset version ==================
    'asset_version' => '20250605',

    // ajax 암복호화 키. .env CRYPTO_PASSPHRASE 와 프론트 스크립트가 같은 값을 쓴다.
    'crypto_passphrase' => env('CRYPTO_PASSPHRASE', ''),

    // ================== master ip (password 체크 무시) ==================
    'masterIp' => [
        '218.235.94.219',
    ],

    // ================== debug ip (debugbar 노출) ==================
    'debugIp' => [
        '218.235.94.219',
    ],

    // ================== dev ip (error 페이지 노출) ==================
    'devIp' => [
        '218.235.94.219',
    ],

    // ================= api =================
    'api' => [
        'url' => rtrim((string) env('APP_URL'), '/').'/api',
    ],

    // ================= web =================
    'web' => [
        'app_name' => env('APP_NAME'),
        'url' => rtrim((string) env('APP_URL'), '/'),
    ],
    
    // ================= admin =================
    'admin' => [
        'app_name' => '관리자 | ' . env('APP_NAME'),
        'url' => rtrim((string) env('APP_URL'), '/').'/admin',
    ],

    'info' => [
        'address' => '',
        'email' => '',
        'tel' => '',
        'fax' => '',
    ],
];
