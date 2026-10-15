@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="mission-wrap">
				<div class="mission-visual-conbox">
					<div class="text-box">
						<p class="tit ani2-02">MISSION</p>
						<p class="ani1-03">청각질환의 극복과 청각학문의 발전을 통해 <br>인류건강에 이바지한다.</p>
					</div>
				</div>

				<div class="sub-tit-wrap text-center">
					<h3 class="mission-tit ani2-03">VISION</h3>
				</div>
				<div class="img-wrap text-center ani1-03">
					<picture>
						<source srcset="{{ asset('assets/image/sub/img_mission_m.png') }}" media="(max-width: 768px)">
						<img src="{{ asset('assets/image/sub/img_mission_w.png') }}" alt="">
					</picture>
				</div>
			</div>
		</div>
	</article>
@endsection
