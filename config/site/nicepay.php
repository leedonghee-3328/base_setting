<?php

return [
	'mode' => env('NICEPAY_MODE', 'test'),
	'js_url' => 'https://pg-web.nicepay.co.kr/v3/common/js/nicepay-pgweb.js',
	'cancel_url' => 'https://pg-api.nicepay.co.kr/webapi/cancel_process.jsp',

	'test' => [
		'mid' => env('NICEPAY_MID_TEST', ''),
		'merchant_key' => env('NICEPAY_MERCHANTKEY_TEST', ''),
	],

	'live' => [
		'mid' => env('NICEPAY_MID_LIVE', ''),
		'merchant_key' => env('NICEPAY_MERCHANTKEY_LIVE', ''),
	],
];
