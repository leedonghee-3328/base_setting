<footer id="footer">
	<button type="button" class="btn-top js-btn-top">
		<img src="/assets/event/image/common/ic_top.png" alt="">
		TOP
	</button>
	<div class="footer-wrap">
		<div class="inner-layer">
			<div class="footer-con">
				<p>{{ config('site.app.info.address') }}</p>
				<ul>
					<li>TEL : <a href="tel:{{ config('site.app.info.tel') }}">{{ config('site.app.info.tel') }}</a></li>
					<li>FAX : {{ config('site.app.info.fax') }}</li>
					<li>E-mail : <a href="mailto:{{ config('site.app.info.email') }}">{{ config('site.app.info.email') }}</a></li>
				</ul>
			</div>
			<p class="copy">copyright @ 2007 THE KOREAN AUDIOLOGICAL SOCIETY. All rights reserved.</p>
		</div>
	</div>
</footer>
