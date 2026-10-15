@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="ready-wrap">
				<img src="{{ asset('assets/image/sub/ic_login_guide.png') }}" alt="">
				<p class="tit">로그인이 필요한 페이지 입니다.</p>
				<p>대한청각학회 회원 전용 서비스입니다. <br>로그인 후 이용해 주세요.</p>
				<div class="btn-wrap text-center mt-30">
					<a href="{{ route('login') }}" class="btn btn-type1 color-type2">홈페이지 로그인 바로가기 <span class="icon ml-20"><i class="fa-solid fa-arrow-right"></i></span></a>
				</div>
			</div>
		</div>
	</article>
@endsection
