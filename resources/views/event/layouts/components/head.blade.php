<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=0,maximum-scale=10,user-scalable=yes,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="crypto-passphrase" content="{{ config('site.app.crypto_passphrase') }}">
<title>{{ $conference->name ?? config('app.name') }}</title>
<link rel="icon" href="/assets/event/favicon.ico">
<link rel="stylesheet" href="/assets/event/css/jquery-ui.min.css">
<link rel="stylesheet" href="/assets/event/css/slick.css">
<link rel="stylesheet" href="/assets/event/css/common.css">
<script src="/assets/event/js/jquery-3.7.1.min.js"></script>
<script src="/assets/event/js/jquery-ui.min.js"></script>
<script src="/assets/event/js/slick.min.js"></script>
<script src="/assets/event/js/jquery.rwdImageMaps.js"></script>
<script src="/assets/event/js/common.js"></script>
<script src="{{ asset('plugins/crypto-js/crypto-js.min.js') }}"></script>
<script src="{{ asset('script/app/app.common.js') }}?v={{ config('site.app.asset_version') }}"></script>
@yield('addStyle')
