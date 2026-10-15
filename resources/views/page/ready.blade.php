@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="ready-wrap">
				<img src="{{ asset('assets/image/sub/img_ready.png') }}" alt="">
				<p class="tit">현재 페이지 준비중입니다.</p>
			</div>
		</div>
	</article>
@endsection
