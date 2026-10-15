@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="contact-wrap">
				<div class="map-conbox">
					<div id="daumRoughmapContainer1788315258170" class="root_daum_roughmap root_daum_roughmap_landing" style="width: 100%;"></div>
				</div>
				<div class="bg-box type-contact">
					<span class="tit">사무국 주소</span> <span>{{ config('site.app.info.address') }}</span>
				</div>
				<ul class="office-contact-list">
					<li class="tel">
						<strong>TEL</strong><br>
						{{ config('site.app.info.tel') }}
					</li>
					<li class="fax">
						<strong>FAX</strong><br>
						{{ config('site.app.info.fax') }}
					</li>
					<li class="email">
						<strong>E-mail</strong><br>
						<a href="mailto:{{ config('site.app.info.email') }}">{{ config('site.app.info.email') }}</a>
					</li>
				</ul>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script charset="UTF-8" class="daum_roughmap_loader_script" src="https://ssl.daumcdn.net/dmaps/map_js_init/roughmapLoader.js"></script>
	<script charset="UTF-8">
		new daum.roughmap.Lander({
			'timestamp': '1788315258170',
			'key': 'uzgj28r5pmn'
		}).render();
	</script>
@endsection
