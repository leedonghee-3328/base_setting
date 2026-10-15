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
				<a href="{{ $menuHref($menu['sub']['M8']['S5']) }}" class="btn btn-small btn-footer">이메일주소 무단수집거부</a>
			</div>
		</div>
	</div>
</footer>
