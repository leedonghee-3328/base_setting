@extends('event.layout')

@section('contents')
	<div class="welcome-wrap">
		<div class="text-wrap">
			<p class="tit">{{ $conference->name ?? config('app.name') }}에 오신 것을 환영합니다.</p>
			<p>학술대회 일정, 사전등록, 초록접수 안내는 각 메뉴에서 확인하실 수 있습니다.</p>
			<p>자세한 내용은 사무국으로 문의해 주시기 바랍니다.</p>
			<p>감사합니다.</p>
		</div>
		<div class="sign-wrap text-right">
			<div class="name-box">
				<p class="name">{{ config('app.name') }}</p>
			</div>
		</div>
	</div>
@endsection
