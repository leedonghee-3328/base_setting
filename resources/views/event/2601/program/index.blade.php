@extends('event.layout')

@section('contents')
	<div class="sub-tab-wrap">
		<ul class="sub-tab-menu n2">
			<li class="on"><a href="{{ route('event.program', ['code' => $conference->code]) }}">Program Detail</a></li>
			<li><a href="{{ route('event.registration', ['code' => $conference->code]) }}">사전등록 바로가기</a></li>
		</ul>
	</div>
	<div class="ready-wrap">
		<img src="{{ asset('/assets/event/image/sub/img_ready.png') }}" alt="">
		<p class="tit">페이지 <strong>준비중</strong> 입니다.</p>
		<p class="desc">
			이용에 불편을 드려 대단히 죄송합니다. <br>
			빠른 시일내에 준비하여 찾아뵙겠습니다.
		</p>
	</div>
@endsection
