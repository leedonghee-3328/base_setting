<?php

$code = 'faq';

return [
    'menu' => [
        'main' => 'M4',
        'sub' => 'S3',
    ],

    'code' => "{$code}",
    'skin' => 'accordion',
    'name' => '청각FAQ',
    'subject' => '제목',
    'directory' => "/board/{$code}",
    'paginate' => 10,

    'options' => [
        'hide' => ['N' => '공개', 'Y' => '비공개'],
        'main' => ['Y' => '노출', 'N' => '미노출'],
        'notice' => ['Y' => '사용', 'N' => '미사용'],
        'secret' => ['Y' => '사용', 'N' => '미사용'],
        'date_type' => ['D' => '하루', 'L' => '장기'],
        'popup_contents' => ['1' => '공지 내용과 동일', '2' => '팝업 내용 새로 작성'],
        'popup_detail' => ['N' => '설정안함', 'Y' => '설정함'],
        'popup_skin' => ['none' => '없음', 'A' => 'TYPE A', 'B' => 'TYPE B', 'C' => 'TYPE C'],
        'popup_yn' => ['N' => '미사용', 'Y' => '사용'],
    ],

    'permission' => [
        'list' => [],
        'view' => [],
        'write' => [],
    ],

    'use' => [
        'login' => false,
        'writer' => false,
        'main' => false,
        'notice' => false,
        'subject' => true,
        'link' => false,
        'hide' => true,
        'popup' => false,
        'secret' => false,
        'gubun' => false,
        'category' => true,
        'date' => false,
        'place' => false,
        'thumbnail' => false,
        'file' => false,
        'contents' => true,
        'plupload' => true,
        'heart' => false,
    ],

    'gubun' => [
        'name' => '구분',
        'type' => 'select',
        'item' => [],
    ],

    'category' => [
        'name' => '분류',
        'type' => 'radio',
        'item' => [
            '1' => '청각학회 질환',
            '2' => '신생아 및 유소아 난청',
            '3' => '보청기',
            '4' => '인공와우',
        ],
    ],

    'file' => [
        1 => [
            'name' => '파일1',
        ],
    ],

    'thumbnail' => [
        'name' => '썸네일',
    ],

    'date' => [
        'name' => '행사일정',
    ],

    'search' => [
        'subject/contents' => '제목+내용',
        'name' => '작성자',
        'subject' => '제목',
        'content' => '내용',
    ],
];
