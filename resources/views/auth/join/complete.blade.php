<div class="signup-complete-wrap">
	<span class="icon">
		<img src="/assets/image/sub/img_signup_comp_tit.png" alt="">
	</span>
	<div class="tit"><span class="text-gray">{{ config('app.name') }}</span> <br> 회원가입이 정상적으로 <span class="text-blue">완료</span> 되었습니다.</div>
	<p>
		{{ $user->name_kr ?? '' }}님 회원가입을 축하 드립니다.
	</p>
	<p>
		* 회원 등급은 학회 최종 승인을 거쳐 부여됩니다. <br>
		* 문의 사항은 학회 사무국으로 연락 주십시오.
	</p>
	<ul>
		<li>
			회원가입 관련 문의 : E-MAIL: <a href="mailto:{{ config('site.app.info.email') }}" target="_blank"> {{ config('site.app.info.email') }}</a>
		</li>
	</ul>
	<div class="btn-wrap mt-0 text-center">
		<a href="{{ route('login') }}" class="btn btn-type1 color-type1">
			로그인 바로가기
			<span class="icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
					<path d="M4.16699 10H15.8337M10.8337 15L15.8337 10L10.8337 5" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
				</svg>
			</span>
		</a>
	</div>
</div>
