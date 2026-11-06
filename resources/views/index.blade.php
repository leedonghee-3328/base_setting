@extends('layouts.web-layout')

@section('contents')
	<article class="sub-contents">
		<div class="sub-conbox inner-layer text-center">
			<h1>{{ config('app.name') }}</h1>
			<p>기본 템플릿입니다. 이 화면을 프로젝트에 맞게 교체하세요.</p>
			@if (!empty($notice) && $notice->count())
				<ul class="main-notice">
					@foreach ($notice as $row)
						<li><a href="{{ route('board.view', ['code' => 'notice', 'sid' => $row->sid]) }}">{{ $row->subject }}</a></li>
					@endforeach
				</ul>
			@endif
		</div>
	</article>
@endsection
