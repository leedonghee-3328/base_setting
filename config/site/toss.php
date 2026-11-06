<?php

return [
	'mode' => env('TOSS_MODE', 'test'),
	'api_url' => 'https://api.tosspayments.com/v1/payments/',

	'test' => [
		'client_key' => env('TOSS_CLIENT_KEY_TEST', ''),
		'secret_key' => env('TOSS_SECRET_KEY_TEST', ''),
	],

	'live' => [
		'client_key' => env('TOSS_CLIENT_KEY_LIVE', ''),
		'secret_key' => env('TOSS_SECRET_KEY_LIVE', ''),
	],
];
