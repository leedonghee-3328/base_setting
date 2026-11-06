<?php

return [
	'mode' => env('KCP_MODE', 'test'),

	'test' => [
		'site_cd' => env('KCP_TEST_SITE_CD', 'T0000'),
		'site_name' => env('KCP_TEST_SITE_NAME', 'TEST SITE'),
		'js_url' => 'https://testspay.kcp.co.kr/plugin/kcp_spay_hub.js',
		'api_url' => 'https://stg-spl.kcp.co.kr/gw/enc/v1/payment',
		'trade_url' => 'https://testsmpay.kcp.co.kr/trade/register.do',
	],

	'live' => [
		'site_cd' => env('KCP_SITE_CD', ''),
		'site_name' => env('KCP_SITE_NAME', ''),
		'js_url' => 'https://spay.kcp.co.kr/plugin/kcp_spay_hub.js',
		'api_url' => 'https://spl.kcp.co.kr/gw/enc/v1/payment',
		'trade_url' => 'https://smpay.kcp.co.kr/trade/register.do',
	],

	'pay_type' => 'PACA',
	'cert_info' => env('KCP_CERT_INFO', ''),
];
