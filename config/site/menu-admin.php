<?php

return [
	// ================= admin menu =================
	'main' => [
		'M1' => [
			'name' => '회원관리',
			'route' => null,
			'param' => [],
			'url' => 'javascript:void(0);',
			'dev' => false,
			'continue' => false,
		],

		'M2' => [
			'name' => '회비관리',
			'route' => null,
			'param' => [],
			'url' => 'javascript:void(0);',
			'dev' => false,
			'continue' => false,
		],

		'M5' => [
			'name' => '임원관리',
			'route' => null,
			'param' => [],
			'url' => 'javascript:void(0);',
			'dev' => false,
			'continue' => false,
		],

		'M3' => [
			'name' => '학술대회 관리',
			'route' => null,
			'param' => [],
			'url' => 'javascript:void(0);',
			'dev' => false,
			'continue' => false,
		],
		'M4' => [
			'name' => '설문조사',
			'route' => null,
			'param' => [],
			'url' => 'javascript:void(0);',
			'dev' => false,
			'continue' => false,
		],
		'mail' => [
			'name' => '메일발송',
			'route' => null,
			'param' => [],
			'url' => 'javascript:void(0);',
			'dev' => false,
			'continue' => false,
		],
		'stat' => [
			'name' => '로그분석',
			'route' => null,
			'param' => [],
			'url' => 'javascript:void(0);',
			'dev' => false,
			'continue' => false,
		],
	],

	'sub' => [
		'M1' => [
			'S1' => [
				'name' => '전체회원',
				'route' => 'member',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
			'S2' => [
				'name' => '탈퇴회원',
				'route' => 'member',
				'param' => ['case' => 'out'],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
		],

		'M2' => [
			'S1' => [
				'name' => '회비관리',
				'route' => 'fee',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
		],

		'M5' => [
			'S1' => [
				'name' => '임원진',
				'route' => 'officer',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
			'S2' => [
				'name' => '위원회',
				'route' => 'officer',
				'param' => ['case' => 'committee'],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
		],

		'M3' => [
			'S1' => [
				'name' => '학술대회관리',
				'route' => 'conference',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
		],
		
		'M4' => [
			'S1' => [
				'name' => '설문조사관리',
				'route' => 'poll',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
		],

		'mail' => [
			'S1' => [
				'name' => '메일발송',
				'route' => 'mail',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],

			'S2' => [
				'name' => '주소록관리',
				'route' => 'mail.address',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
		],

		'stat' => [
			'S1' => [
				'name' => '접속 통계',
				'route' => 'stat',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
			'S2' => [
				'name' => '접속 경로',
				'route' => 'stat.referer',
				'param' => [],
				'url' => null,
				'dev' => false,
				'continue' => false,
			],
		],
	]
];
