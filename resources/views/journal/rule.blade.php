@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="bg-box type-journal">
				<div class="img-wrap"><img src="{{ asset('assets/image/sub/img_journal01.png') }}" alt=""></div>
				<div class="text-box">
					<p class="tit">Journal of <strong>Audiology & Otology</strong> (JAO)</p>
					<p>대한청각학회지 논문투고 규정은 아래 사이트에서 확인 가능합니다.</p>
					<div class="btn-wrap">
						<a href="https://www.ejao.org/authors/authors.php" target="_blank" rel="noopener" class="btn btn-type1 color-type2">Go to JAO <span class="icon ml-20"><i class="fa-solid fa-arrow-right"></i></span></a>
						<a href="https://submit.ejao.org/" target="_blank" rel="noopener" class="btn btn-type1 color-type4">E-Submission <span class="icon ml-20"><i class="fa-solid fa-arrow-right"></i></span></a>
					</div>
				</div>
			</div>

			<div class="bg-box type-journal-info">
				<div class="tit">논문 접수 문의</div>
				<div class="text-box">
					<p>(137-701) <br class="m-show">서울시 서초구 반포동 505 서울성모병원 이비인후과 <br class="m-show">대한청각학회 간행위원회 박 경 호</p>
					<ul>
						<li>TEL : (02)2258-6213</li>
						<li>FAX : (02)595-1354</li>
						<li>E-mail : <a href="mailto:khpent@catholic.ac.kr">khpent@catholic.ac.kr</a></li>
					</ul>
				</div>
			</div>
		</div>
	</article>
@endsection
