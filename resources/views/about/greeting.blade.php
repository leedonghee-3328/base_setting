@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include('layouts.include.sub-tit-wrap')

			<div class="intro-wrap">
				<p class="intro-tit">{{ config('app.name') }} 홈페이지를 찾아주셔서 감사합니다.</p>
				<p>
					{{ config('app.name') }}는 관련 분야의 학술 교류와 연구 발전을 위해 설립되었습니다.
					회원 여러분의 참여와 협력을 바탕으로 학술대회, 교육, 정보 공유를 이어가고 있습니다.
				</p>
				<p>
					앞으로도 학문적 성과를 나누고, 회원과 함께 성장하는 학회가 되도록 노력하겠습니다.
					홈페이지를 통해 학회 소식과 행사 안내를 확인하실 수 있습니다.
				</p>
				<p>감사합니다.</p>
				<p class="intro-sign">{{ config('app.name') }} {{ config('site.app.info.ceo') }}</p>
			</div>
		</div>
	</article>
@endsection
