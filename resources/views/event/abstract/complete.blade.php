@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	<div class="complete-wrap">
		<div class="img-wrap">
			<img src="{{ asset('assets/event/image/sub/img_complete.png') }}" class="ani1-01" alt="">
		</div>
		<p class="tit">
			초록 등록이 완료 되었습니다. <br>
			<strong>초록 접수 번호 : {{ $entry->receipt_no }}</strong>
		</p>
		<p class="desc">
			접수하신 내용은 이메일로 발송되며, 초록 수정 및 철회는 초록 조회 후 가능합니다. <br>
			기타 문의사항은 준비사무국으로 연락 주시기 바랍니다.
		</p>
		<ul class="contact-list">
			<li>
				<strong class="info">TEL. <a href="tel:{{ config('site.app.info.tel') }}">{{ config('site.app.info.tel') }}</a></strong>
			</li>
			<li>
				<strong class="info">E-mail. <a href="mailto:{{ config('site.app.info.email') }}" class="link">{{ config('site.app.info.email') }}</a></strong>
			</li>
		</ul>
		<div class="btn-wrap text-center">
			<a href="{{ route('event.abstract.search', ['code' => $conference->code]) }}" class="btn btn-type1 color-type3">초록접수 조회 및 수정 바로가기 <span class="icon right">〉</span></a>
		</div>
	</div>
@endsection
