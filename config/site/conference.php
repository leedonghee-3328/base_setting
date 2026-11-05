<?php

return [
    'kind' => [
        'reg' => 'R',
        'abs' => 'A',
    ],

    'member_type' => [
        'M' => '회원',
        'N' => '비회원',
        'S' => '학생',
        'D' => '전공의',
    ],

    'category' => [
        'E1' => '원로회원',
        'A1' => '교수(정회원)',
        'A2' => '전문의(정회원)',
        'B1' => '청각사(준회원)',
        'B2' => '언어치료사(준회원)',
        'N1' => '비회원',
        'H1' => '청각사',
        'H2' => '언어치료사',
        'U1' => '대학생',
        'U2' => '대학원생',
        'D1' => '전공의',
    ],

    'member_category' => ['E1', 'A1', 'A2', 'B1', 'B2'],

    'payment_status' => [
        'Y' => '결제완료',
        'N' => '미입금',
        'C' => '취소',
        'F' => '무료등록',
    ],

    'payment_status_color' => [
        'Y' => '#124f90',
        'F' => '#124f90',
        'N' => '#c62828',
        'C' => '#c62828',
    ],

    'paid_status' => ['Y', 'F'],

    'payment_method' => [
        'C' => '카드결제',
        'B' => '무통장입금',
        'F' => '무료등록',
    ],

    'page_size' => [20, 50, 100],

    'kcp_bill_url' => 'https://admin8.kcp.co.kr/assist/bill.BillActionNew.do?cmd=card_bill&tno=',
];
