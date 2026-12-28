@extends('event.layout')

@section('contents')
	<section id="container">
		<article class="main-visual">
			<div class="main-visual-wrap js-main-visual">
				<div class="main-visual-con main-visual-con01">
					<div class="main-visual-text inner-layer fade-up">
						<h2 class="main-visual-tit">
							<picture>
								<source srcset="{{ asset('assets/event/image/main/img_mainvisual_text_m.png') }}" media="(max-width: 768px)">
								<img src="{{ asset('assets/event/image/main/img_mainvisual_text.png') }}" alt="{{ $conference->name ?? config('app.name') }}">
							</picture>
						</h2>
					</div>
				</div>
			</div>
			<ul class="main-quick-menu inner-layer fade-up">
				<li>
					<a href="{{ route('event.program', ['code' => $conference->code]) }}">
						<span class="tit">프로그램</span>
						<span class="icon"></span>
					</a>
				</li>
				@if($conference->abs_yn == 'Y')
				<li>
					<a href="{{ route('event.abstract', ['code' => $conference->code]) }}">
						<span class="tit">초록접수</span>
						<span class="icon"></span>
					</a>
				</li>
				@endif
				<li>
					<a href="{{ route('event.registration', ['code' => $conference->code]) }}">
						<span class="tit">사전등록</span>
						<span class="icon"></span>
					</a>
				</li>
				<li>
					<a href="{{ route('event.registration.search', ['code' => $conference->code]) }}">
						<span class="tit">사전등록 조회 및 <br>영수증 출력</span>
						<span class="icon"></span>
					</a>
				</li>
			</ul>
			<div class="dday-conbox">
				<span class="icon">
					<img src="/assets/event/image/main/ic_dday.png" alt="">
				</span>
				<strong class="dday">{{ $conference->ddayLabel($conference->event_start) }}</strong>
				<p>Today<br>{{ now()->format('Y.m.d') }}</p>
			</div>
		</article>
		<article class="main-contents">
			<div class="inner-layer">
				<div class="main-conbox fade-up">
					<div class="main-tit-wrap">
						<h3 class="main-tit">IMPORTANT <br>DATES</h3>
					</div>
					<ul class="main-date-list">
						<li>
							<div class="text-wrap">
								<span class="icon">
									<img src="/assets/event/image/main/ic_dates01.png" alt="">
								</span>
								<p>
									사전등록 마감일
									<strong>{{ $conference->untilText($conference->reg_end) }}</strong>
								</p>
							</div>
							<span class="dday">
								<strong>{{ $conference->ddayLabel($conference->reg_end) }}</strong>
							</span>
						</li>
						<li>
							<div class="text-wrap">
								<span class="icon">
									<img src="/assets/event/image/main/ic_dates02.png" alt="">
								</span>
								<p>
									초록접수 마감일
									<strong>{{ $conference->untilText($conference->abs_end) }}</strong>
								</p>
							</div>
							<span class="dday">
								<strong>{{ $conference->ddayLabel($conference->abs_end) }}</strong>
							</span>
						</li>
					</ul>
				</div>
			</div>
		</article>
	</section>
@endsection
