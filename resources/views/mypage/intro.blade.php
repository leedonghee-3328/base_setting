@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<ul class="mypage-menu">
				<li>
					<a href="{{ route('mypage.pwCheck') }}">
						<div>
							개인정보 관리 <br>
							<svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 34 34" fill="none">
								<path d="M7.08301 17H26.9163" stroke="black" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M17 7.08325L26.9167 16.9999L17 26.9166" stroke="black" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</div>
						<span class="icon"><img src="{{ asset('assets/image/sub/ic_mypage01.png') }}" alt=""></span>
					</a>
				</li>
				<li>
					<a href="{{ route('mypage.fee') }}">
						<div>
							회비 납부 현황 <br>
							<svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 34 34" fill="none">
								<path d="M7.08301 17H26.9163" stroke="black" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M17 7.08325L26.9167 16.9999L17 26.9166" stroke="black" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</div>
						<span class="icon"><img src="{{ asset('assets/image/sub/ic_mypage02.png') }}" alt=""></span>
					</a>
				</li>
				<li>
					<a href="{{ route('mypage.password') }}">
						<div>
							비밀번호 변경 <br>
							<svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 34 34" fill="none">
								<path d="M7.08301 17H26.9163" stroke="black" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M17 7.08325L26.9167 16.9999L17 26.9166" stroke="black" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</div>
						<span class="icon"><img src="{{ asset('assets/image/sub/ic_mypage03.png') }}" alt=""></span>
					</a>
				</li>
			</ul>
		</div>
	</article>
@endsection
