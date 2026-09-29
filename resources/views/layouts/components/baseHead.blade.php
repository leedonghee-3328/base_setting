<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=0,maximum-scale=10,user-scalable=yes,viewport-fit=cover">
<meta name="format-detection" content="telephone=no, address=no, email=no">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="Author" content="{{ config('app.name') }}">
<meta name="Keywords" content="{{ config('app.name') }}">
<meta name="description" content="{{ config('app.name') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="crypto-passphrase" content="{{ config('site.app.crypto_passphrase') }}">

<title>{{ getAppName() }}@yield('addTitle')</title>
<link rel="icon" href="/assets/image/favicon.ico">

@include('layouts.components.baseStyle')
@include('layouts.components.baseScript')
