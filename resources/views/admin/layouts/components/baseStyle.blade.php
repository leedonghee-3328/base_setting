{{-- assets_admin --}}
<link rel="icon" href="/assets/image/favicon.ico">
<link rel="stylesheet" href="{{ asset('assets_admin/css/admin.css') }}?v={{ config('site.app.asset_version') }}">
<link rel="stylesheet" href="{{ asset('plugins/flatpickr/css/flatpickr.min.css') }}">

{{-- addCss --}}
@yield('addStyle')
