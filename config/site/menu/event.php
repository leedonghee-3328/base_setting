<?php

return [
    'main' => [
        'greeting' => [
            'name' => '인사말',
            'route' => 'event.greeting',
            'param' => [],
            'url' => null,
            'continue' => false,
        ],
        'program' => [
            'name' => '프로그램',
            'route' => 'event.program',
            'param' => [],
            'url' => null,
            'continue' => false,
        ],
        'abstract' => [
            'name' => '초록접수',
            'route' => 'event.abstract',
            'param' => [],
            'url' => null,
            'continue' => false,
        ],
        'registration' => [
            'name' => '사전등록',
            'route' => 'event.registration',
            'param' => [],
            'url' => null,
            'continue' => false,
        ],
        'search' => [
            'name' => '등록조회',
            'route' => 'event.registration.search',
            'param' => [],
            'url' => null,
            'continue' => false,
        ],
        'map' => [
            'name' => '오시는 길',
            'route' => 'event.map',
            'param' => [],
            'url' => null,
            'continue' => false,
        ],
    ],

    'sub' => [
        'greeting' => [
            'greeting' => [
                'name' => '인사말',
                'route' => 'event.greeting',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
        ],
        'program' => [
            'detail' => [
                'name' => 'Program Detail',
                'route' => 'event.program',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
        ],
        'abstract' => [
            'guide' => [
                'name' => '초록접수 안내',
                'route' => 'event.abstract',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
            'form' => [
                'name' => '초록접수',
                'route' => 'event.abstract.form',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
            'search' => [
                'name' => '조회 및 수정',
                'route' => 'event.abstract.search',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
        ],
        'registration' => [
            'guide' => [
                'name' => '사전등록 안내',
                'route' => 'event.registration',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
            'form' => [
                'name' => '사전등록',
                'route' => 'event.registration.form',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
        ],
        'search' => [
            'search' => [
                'name' => '사전등록 조회',
                'route' => 'event.registration.search',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
        ],
        'map' => [
            'map' => [
                'name' => '오시는 길',
                'route' => 'event.map',
                'param' => [],
                'url' => null,
                'continue' => false,
            ],
        ],
    ],
];
