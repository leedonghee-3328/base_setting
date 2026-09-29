<?php

return [
    // 실결제 상점 정보
    'mid' => env('INICIS_MID', ''),
    'sign_key' => env('INICIS_SIGNKEY', ''),

    // masterIp 에서 결제할 때 사용하는 테스트 상점 정보
    'test_mid' => env('INICIS_TEST_MID', 'INIpayTest'),
    'test_sign_key' => env('INICIS_TEST_SIGNKEY', ''),
];
