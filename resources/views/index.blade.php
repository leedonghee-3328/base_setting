@extends('layouts.web-layout')

@section('contents')
	<article class="sub-contents">
		<div class="sub-conbox inner-layer text-center">
			<h1>{{ config('app.name') }}</h1>
		</div>
	</article>
@endsection

@section('popup')
	@include('common.board.popup.rolling-popup', ['list' => $boardPopupList ?? collect()])
@endsection
