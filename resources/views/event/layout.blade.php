<!DOCTYPE html>
<html lang="ko">
<head>
	@include('event.layouts.components.head')
</head>
<body>
<div class="wrap {{ $layout == 'main' ? 'main' : 'sub' }}">
	@include('event.layouts.include.header')
	@if($layout == 'main')
		@yield('contents')
	@else
		<section id="container">
			@include('event.layouts.include.sub-menu-wrap')
			<article class="sub-contents">
				<div class="page-tit-wrap">
					<h3 class="page-tit">{{ $pageTitle }}</h3>
				</div>
				<div class="sub-conbox inner-layer">
					@yield('contents')
				</div>
			</article>
		</section>
	@endif
	@include('event.layouts.include.footer')
</div>
@include('layouts.components.spinner')
@if(Session::has('msg') && !empty(Session::get('msg')))
	<script>
		alert(@json(Session::pull('msg')));
	</script>
@endif
@yield('popup')
@yield('addScript')
</body>
</html>
