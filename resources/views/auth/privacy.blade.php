@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')
	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="privacy-wrap">
				<p>
					{{ config('app.name') }}는 회원님의 개인정보를 중요시하며, "정보통신망 이용촉진 및 정보보호"에 관한 법률을 준수하고 있습니다. <br>
					{{ config('app.name') }}는 개인정보취급방침을 통하여 회원님께서 제공하시는 개인정보가 어떠한 용도와 방식으로 이용되고 있으며, 개인정보보호를 위해 어떠한 조치가 취해지고 있는지 알려드립니다. <br><br>
					<strong>본 방침은 2013년 10월 18일 부터 시행됩니다.</strong>
				</p>
				<div class="rule-move-wrap">
					<button type="button" class="btn btn-arrow btn-prev js-prev"><span class="hide">이전</span></button>
					<div class="rule-move js-privacy">
						<a href="#privacy01" class="current"><span>1. 개인정보의 수집 및 이용 목적</span></a>
						<a href="#privacy02"><span>2. 수집하는 개인정보 항목 및 수집방법</span></a>
						<a href="#privacy03"><span>3. 개인정보의 제공 및 공유</span></a>
						<a href="#privacy04"><span>4. 개인정보 자동 수집 장치의 설치ㆍ운영 및 거부에 관한 사항</span></a>
						<a href="#privacy05"><span>5. 개인정보의 열람, 수정, 철회 방법</span></a>
						<a href="#privacy06"><span>6. 개인정보의 보유 및 폐기</span></a>
						<a href="#privacy07"><span>7. 개인정보의 취급위탁</span></a>
						<a href="#privacy08"><span>8. 개인정보보호를 위한 기술적, 관리적 방안</span></a>
						<a href="#privacy09"><span>9. 개인정보관리책임자 및 상담ㆍ신고</span></a>
						<a href="#privacy10"><span>10. 개인정보 보호를 위한 안전성 확보조치</span></a>
						<a href="#privacy11"><span>11. 개인정보처리방침 변경에 따른 고지</span></a>
					</div>
					<button type="button" class="btn btn-arrow btn-next js-next">
						<span class="hide">다음</span>
					</button>
				</div>
				@include('auth.include.privacy-terms')
			</div>
		</div>
	</article>
@endsection

@section('addScript')
@endsection
