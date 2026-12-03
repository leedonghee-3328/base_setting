@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="sub-tit-wrap">
				<h3 class="sub-tit">회원 구분</h3>
			</div>
			<ul class="write-wrap">
				<li>
					<div class="form-tit">
						정회원
					</div>
					<div class="form-con">
						<ul class="list-type list-type-bar">
							<li>순환기학의 연구에 종사하는 대한심장학회 정회원에 해당하는 자 또는 운영위원회의 인준을 받은 자</li>
							<li>대한의사협회 산하 학회의 정회원으로서 본 회의 설립에 찬동하고 소정의 입회 절차를 마친 자</li>
							<li>본 회의의 발전에 기여할 과학자로서 운영위원회의 승인을 받은자</li>
						</ul>
					</div>
				</li>
				<li>
					<div class="form-tit">
						준회원
					</div>
					<div class="form-con">
						<ul class="list-type list-type-bar">
							<li>수련과정의 의사나 순환기학의 연구에 종사하는 자로서 본회의 목적에 찬동하는 자</li>
						</ul>
					</div>
				</li>
			</ul>
			<p class="help-text text-red mt-10">* 회원 등급은 온라인 회원 가입 후 학회 최종 승인을 거쳐 부여됩니다.</p>

			<div class="sub-tit-wrap">
				<h3 class="sub-tit">회원가입 문의</h3>
			</div>
			<ul class="list-type list-type-bar">
				<li>심근경색학회 사무국</li>
				<li>Tel : <a href="tel:{{ config('site.app.info.tel') }}">{{ config('site.app.info.tel') }}</a></li>
				<li>E-mail : <a href="mailto:{{ config('site.app.info.email') }}">{{ config('site.app.info.email') }}</a></li>
			</ul>
		</div>
	</article>
@endsection

@section('addScript')
@endsection
