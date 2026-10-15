@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="signup-wrap">
				<div class="signup-complete-wrap">
					<img src="{{ asset('assets/image/sub/ic_signup_complete.png') }}" alt="">
					<div class="tit">{{ config('app.name') }} <br><span class="text-skyblue">회원가입이 정상적으로 완료</span> 되었습니다.</div>
					<span class="highlights">{{ $joinName }}님 회원가입을 축하드립니다.</span>
					<p>
						학회에서 회원가입에 대한 승인 절차를 거쳐 E-mail을 통해 알려 드리겠습니다. <br>
						회원가입에 대한 승인은 1~2일 정도 소요되며, 승인 메일을 받으신 후 로그인이 가능합니다. <br>
						감사합니다.
					</p>
					<ul>
						<li>Tel: <a href="tel:{{ config('site.app.info.tel') }}">{{ config('site.app.info.tel') }}</a></li>
						<li>E: <a href="mailto:{{ config('site.app.info.email') }}">{{ config('site.app.info.email') }}</a></li>
					</ul>
					<div class="btn-wrap text-center">
						<a href="{{ route('login') }}" class="btn btn-type1 color-type2">로그인 바로가기 <span class="icon ml-20"><i class="fa-solid fa-arrow-right-to-bracket"></i></span></a>
					</div>
				</div>
			</div>
		</div>
	</article>
@endsection
