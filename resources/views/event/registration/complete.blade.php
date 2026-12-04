@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	<div class="complete-wrap">
		<div class="img-wrap">
			<img src="/assets/event/image/sub/img_complete.png" class="ani1-01" alt="">
		</div>
		<p class="tit">
			{{ $conference->name }} <br>
			<strong>사전등록이 완료되었습니다.</strong>
		</p>
		<p class="desc">
			제출하신 접수 내용은 등록하신 이메일로 자동 발송됩니다. <br>
			영수증은 입금이 완료된 경우에 한하여, 사전등록 조회 페이지에서 출력하실 수 있습니다.
		</p>
		<ul class="contact-list">
			<li><strong class="info">TEL. <a href="tel:{{ config('site.app.info.tel') }}">{{ config('site.app.info.tel') }}</a></strong></li>
			<li><strong class="info">E-mail. <a href="mailto:{{ config('site.app.info.email') }}" class="link">{{ config('site.app.info.email') }}</a></strong></li>
		</ul>
		<div class="btn-wrap text-center">
			<a href="{{ route('event.registration.search', ['code' => $conference->code]) }}" class="btn btn-type1 color-type3">사전등록 조회 <span class="icon right">〉</span></a>
		</div>
	</div>
@endsection
