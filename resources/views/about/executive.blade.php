@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include('about.tab')

			<ul class="executive-list col3">
				<li class="president">
					<div class="img-wrap">
						<img src="{{ asset('assets/image/sub/img_no_member.png') }}" alt="">
					</div>
					<div class="text-wrap">
						<div class="position">
							<span>회장</span>
						</div>
						<div class="detail">
							<span class="name">이름</span>
							<span>소속</span>
						</div>
					</div>
				</li>
				<li>
					<div class="img-wrap">
						<img src="{{ asset('assets/image/sub/img_no_member.png') }}" alt="">
					</div>
					<div class="text-wrap">
						<div class="position">
							<span>차기회장</span>
						</div>
						<div class="detail">
							<span class="name">이름</span>
							<span>소속</span>
						</div>
					</div>
				</li>
				<li>
					<div class="img-wrap">
						<img src="{{ asset('assets/image/sub/img_no_member.png') }}" alt="">
					</div>
					<div class="text-wrap">
						<div class="position">
							<span>부회장</span>
						</div>
						<div class="detail">
							<span class="name">이름</span>
							<span>소속</span>
						</div>
					</div>
				</li>
			</ul>

			<ul class="executive-list">
				@for($i = 0; $i < 7; $i++)
					<li>
						<div class="img-wrap">
							<img src="{{ asset('assets/image/sub/img_no_member.png') }}" alt="">
						</div>
						<div class="text-wrap">
							<div class="position">
								<span>학술위원장</span>
							</div>
							<div class="detail">
								<span class="name">이름</span>
								<span>소속</span>
							</div>
						</div>
					</li>
				@endfor
			</ul>
		</div>
	</article>
@endsection
