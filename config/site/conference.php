<?php

return [
    'kind' => [
        'reg' => 'R',
        'abs' => 'A',
    ],

    // 상태·수단·회원 그룹이 쓰는 코드
    'code' => [
        'draft' => 'W',
        'submitted' => 'Y',
        'unpaid' => 'N',
        'paid' => 'Y',
        'cancel' => 'C',
        'free' => 'F',
        'card' => 'C',
        'bank' => 'B',
        'member' => 'M',
    ],

    'password' => [
        'pattern' => '^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]{4,8}$',
        'message' => '비밀번호는 영문+숫자 4~8자리로 입력해주세요.',
        'help' => '비밀번호는 영문+숫자(4~8자리)로 입력해주세요. 접수와 수정 때마다 다시 입력해야 합니다.',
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

    'submit_status' => [
        'W' => '작성중',
        'Y' => '제출 완료',
    ],

    'submit_status_color' => [
        'W' => '#c62828',
        'Y' => '#124f90',
    ],

    'paid_status' => ['Y', 'F'],

    'payment_method' => [
        'C' => '카드결제',
        'B' => '무통장입금',
        'F' => '무료등록',
    ],

    'page_size' => [20, 50, 100],

	'kcp_bill_url' => 'https://admin8.kcp.co.kr/assist/bill.BillActionNew.do?cmd=card_bill&tno=',

	'present_type' => [
        'P' => '포스터',
    ],

    'content_max' => 250,

    'person_max' => 15,

    'content_section' => [
        '1' => '목적',
        '2' => '방법',
        '3' => '결과',
        '4' => '결론',
    ],

    'group' => [
        'M' => '회원',
        'N' => '비회원',
        'C' => '학생(학부)/전공의',
    ],

    'stat_detail' => [
        'M' => ['label' => '회원', 'categories' => ['E1', 'A1', 'A2', 'B1', 'B2']],
        'N' => ['label' => '비회원', 'categories' => ['N1', 'H1', 'H2']],
        'C' => ['label' => '학생/전공의', 'categories' => ['U1', 'U2', 'D1']],
    ],

    'lunch' => [
        'Y' => '참석',
        'N' => '미참석',
    ],

    'bank_name' => 'KEB 하나은행',
    'bank_account' => 'KEB 하나 253-890029-75004 대한청각학회',
    'bank_guide' => '253-890029-75004 (예금주: 대한청각학회)',

    'mail_sender_name' => '대한청각학회',
    'mail_sender_email' => 'kaudio2009@naver.com',

    'registration_fields' => [
        'privacy' => true,
        'group' => true,
        'member_auth' => true,
        'license' => true,
        'company' => true,
        'email' => true,
        'phone' => true,
        'lunch' => true,
        'payment' => true,
    ],

    'registration_field_label' => [
        'privacy' => '개인정보 동의',
        'group' => '구분',
        'member_auth' => '회원인증',
        'license' => '의사면허번호',
        'company' => '소속',
        'email' => '이메일',
        'phone' => '휴대폰번호',
        'lunch' => '점심식사 참석 여부',
        'payment' => '결제',
    ],

    // pre/onsite 는 사전·현장. fee_split 이면 미납 금액을 쓴다.
    'price' => [
        'E1' => ['pre' => 0, 'onsite' => 0, 'group' => 'M', 'member_type' => 'M'],
        'A1' => ['pre' => 40000, 'onsite' => 50000, 'pre_unpaid' => 70000, 'onsite_unpaid' => 100000, 'fee_split' => true, 'group' => 'M', 'member_type' => 'M'],
        'A2' => ['pre' => 40000, 'onsite' => 50000, 'pre_unpaid' => 70000, 'onsite_unpaid' => 100000, 'fee_split' => true, 'group' => 'M', 'member_type' => 'M'],
        'B1' => ['pre' => 30000, 'onsite' => 40000, 'pre_unpaid' => 70000, 'onsite_unpaid' => 100000, 'fee_split' => true, 'group' => 'M', 'member_type' => 'M'],
        'B2' => ['pre' => 30000, 'onsite' => 40000, 'pre_unpaid' => 70000, 'onsite_unpaid' => 100000, 'fee_split' => true, 'group' => 'M', 'member_type' => 'M'],
        'N1' => ['pre' => 100000, 'onsite' => 150000, 'group' => 'N', 'member_type' => 'N'],
        'U1' => ['pre' => 30000, 'onsite' => 50000, 'group' => 'C', 'member_type' => 'S'],
        'D1' => ['pre' => 30000, 'onsite' => 50000, 'group' => 'C', 'member_type' => 'D'],
    ],

    'guide' => [
        ['label' => '원로회원', 'category' => 'E1'],
        ['label' => '교수, 전문의, 회원', 'category' => 'A1'],
        ['label' => '청각사, 언어치료사, 회원', 'category' => 'B1'],
        ['label' => '학생(학부), 전공의', 'category' => 'U1'],
        ['label' => '비회원', 'category' => 'N1'],
    ],
];
