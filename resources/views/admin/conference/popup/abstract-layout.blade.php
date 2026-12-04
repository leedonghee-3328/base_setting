<!DOCTYPE html>
<html lang="ko">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="crypto-passphrase" content="{{ config('site.app.crypto_passphrase') }}">
	<title>초록 수정</title>
	<link rel="stylesheet" href="/assets/event/css/common.css">
	<script src="/assets/js/jquery-3.7.1.min.js"></script>
	<script src="{{ asset('plugins/crypto-js/crypto-js.min.js') }}"></script>
	<script src="{{ asset('script/app/app.common.js') }}?v={{ config('site.app.asset_version') }}"></script>
	<style>
		body { background: #fff; }
		.admin-abs { max-width: 1100px; margin: 0 auto; padding: 24px 20px 48px; }
		.admin-abs .sub-tit-wrap:first-child { margin-top: 0; }
	</style>
</head>
<body>
	@include('layouts.components.spinner')
	<div class="admin-abs">
		@yield('contents')
	</div>
	@yield('addScript')
</body>
</html>
