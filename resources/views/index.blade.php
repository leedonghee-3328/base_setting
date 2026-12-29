@extends('layouts.web-layout')

@section('contents')
	<article class="main-visual">
		<div class="main-visual-wrap inner-layer">
			<div class="main-visual-text">
				<h2 class="main-visual-tit">{{ config('app.name') }}</h2>
				<p>기본 템플릿입니다.</p>
			</div>
		</div>
	</article>

	<article class="sub-contents">
		<div class="sub-conbox inner-layer text-center">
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
