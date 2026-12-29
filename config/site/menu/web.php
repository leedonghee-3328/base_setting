<?php

return [
    // ================= web menu =================
    'main' => [
        'M1' => [
            'name' => '학회소개',
            'route' => 'about.greeting',
            'param' => [],
            'url' => '',
            'dev' => false,
            'continue' => false,
            'blank'=>false,
            'isLogined' => false,
        ],
        'M2' => [
            'name' => '학술행사',
            'route' => 'board',
            'param' => ['code' => 'event-schedule'],
            'url' => '',
            'dev' => false,
            'continue' => false,
            'blank'=>false,
            'isLogined' => false,
        ],
        'M3' => [
            'name' => '회원공간',
            'route' => 'board',
            'param' => ['code' => 'notice'],
            'url' => '',
            'dev' => false,
            'continue' => false,
            'blank'=>false,
            'isLogined' => false,
        ],
        'M4' => [
            'name' => 'Membership',
            'route' => '',
            'param' => [],
            'url' => 'javascript:;',
            'dev' => false,
            'continue' => false,
            'blank'=>false,
            'isLogined' => false,
        ],
        'MYPAGE' => [
            'name' => 'MYPAGE',
            'route' => 'mypage.intro',
            'param' => [],
            'url' => '',
            'dev' => false,
            'continue' => false,
            'blank'=>false,
            'isLogined' => false,
        ],
    ],

    'sub' => [
        'M1' => [ // 학회소개
            'S1' => ['name' => '인사말', 'route' => 'about.greeting', 'param' => [], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
        ],
        'M2' => [ // 학술행사
            'S1' => ['name' => '행사일정', 'route' => 'board', 'param' => ['code' => 'event-schedule'], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S2' => ['name' => '역대학술대회', 'route' => 'conference.past', 'param' => [], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S3' => ['name' => '진행중인 학술대회', 'route' => 'conference.current', 'param' => [], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S4' => ['name' => '포토갤러리', 'route' => 'board', 'param' => ['code' => 'photo'], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
        ],
        'M3' => [ // 회원공간
            'S1' => ['name' => '뉴스레터', 'route' => 'prepare', 'param' => ['page' => 'M3-S1'], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S2' => ['name' => '회원검색', 'route' => 'prepare', 'param' => ['page' => 'M3-S2'], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S3' => ['name' => '공지사항', 'route' => 'board', 'param' => ['code' => 'notice'], 'url' => '', 'continue' => false, 'blank'=>false, 'isLogined' => false],
        ],
        'M4' => [ // Membership
            'S1' => ['name' => '로그인', 'route' => 'login', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S2' => ['name' => '아이디 / 비밀번호 찾기', 'route' => 'findId', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S3' => ['name' => '회원가입 안내', 'route' => 'join.intro', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S4' => ['name' => '개인정보취급방침', 'route' => 'privacy', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S5' => ['name' => '이메일 수집 거부', 'route' => null, 'param' => [], 'url' => 'javascript:;', 'continue' => false, 'blank'=>false, 'isLogined' => false],
        ],
        'MYPAGE' => [ // 마이페이지
            'S1' => ['name' => '개인정보 수정', 'route' => 'mypage.pwCheck', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S2' => ['name' => '비밀번호 변경', 'route' => 'mypage.password', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S3' => ['name' => '회비납부 현황 조회', 'route' => 'mypage.fee', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S4' => ['name' => '학술대회 참석현황', 'route' => 'mypage.certi', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S5' => ['name' => '책갈피', 'route' => 'mypage.bookmark', 'param' => ['code'=>'event-schedule'], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S6' => ['name' => '회원탈퇴', 'route' => 'mypage.withdraw', 'param' => [], 'url' => null, 'continue' => false, 'blank'=>false, 'isLogined' => false],
            'S9' => ['name' => 'Intro', 'route' => null, 'param' => [], 'url' => 'javascript', 'continue' => true, 'blank'=>false, 'isLogined' => false],
        ],
    ],
];
