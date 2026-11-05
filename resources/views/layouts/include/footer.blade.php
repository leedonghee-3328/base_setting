<footer id="footer">
	<button type="button" class="btn-top js-btn-top">
		<img src="{{ asset('assets/image/common/ic_top.png') }}" alt="">
		TOP
	</button>

	<div class="footer-wrap">
		<div class="inner-layer">
			<p class="footer-logo"><img src="{{ asset('assets/image/common/footer_logo.png') }}" alt=""></p>
			<div class="footer-con">
				<p class="footer-logo">대한청각학회</p>
				<p>{{ config('site.app.info.address') }}</p>
				<ul>
					<li><span class="fw-600">TEL :</span> <a href="tel:{{ config('site.app.info.tel') }}">{{ config('site.app.info.tel') }}</a></li>
					<li><span class="fw-600">FAX :</span> {{ config('site.app.info.fax') }}</li>
					<li><span class="fw-600">E-mail :</span> <a href="mailto:{{ config('site.app.info.email') }}">{{ config('site.app.info.email') }}</a></li>
				</ul>
				<div class="copy">copyright @ 2007 THE KOREAN AUDIOLOGICAL SOCIETY. All rights reserved</div>
			</div>
			<div class="btn-wrap mt-0">
				<a href="{{ $menuHref($menu['sub']['M8']['S3']) }}" class="btn btn-small btn-footer">개인정보취급방침</a>
				<a href="#popup-email" class="btn btn-small btn-footer js-pop-open">이메일주소 무단수집거부</a>
			</div>
		</div>
	</div>
</footer>

<div id="popup-email" class="popup-wrap type3 type-email" style="display: none;">
	<div class="popup-contents">
		<div class="popup-tit-wrap">
			<img src="{{ asset('assets/image/common/popup_logo.png') }}" alt="대한청각학회">
		</div>
		<div class="popup-conbox">
			<div class="popup-con text-center">
				<img src="{{ asset('assets/image/popup/ic_email.png') }}" alt="">
				<p class="tit"><strong>이메일 무단 수집 거부</strong></p>
				<p class="mt-20">
					대한청각학회는 정보통신망법 제 50조의 2, 50조의 7 등에 의거하여, 대한청각학회가 운영,
					관리하는 웹페이지상에서, 이메일 주소 수집 프로그램이나 그 밖의 기술적 장치 등을 이용하여
					이메일 주소를 무단으로 수집하는 행위를 거부합니다.
				</p>
				<p class="mt-20">게시일 2012년 10월 15일</p>
			</div>
			<div class="btn-wrap text-center">
				<a href="#n" class="btn btn-pop-link js-pop-close">닫기</a>
			</div>
		</div>
	</div>
</div>
