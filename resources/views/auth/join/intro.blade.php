@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="signup-intro-wrap">
				<div class="em-text text-center">
					<p><strong class="highlight">회원은 정회원과 준회원으로 구성되며, 가입신청 후 학회에서 심의 평가 후 회원 자격이 주어집니다.</strong></p>
					<p>회원가입 상세 자격과 혜택 등은 아래 내용을 참조하시길 부탁 드립니다.</p>
				</div>
				<div class="signup-intro-info">
					<div class="conbox info-type1">
						<p class="tit">정회원</p>
						<ul class="list-type list-type-decimal">
							@foreach($userConfig['gubun']['A'] as $text)
								<li>{{ $text }}</li>
							@endforeach
						</ul>
						<p class="mt-20"><strong>회비 안내</strong></p>
						<p>평생회비({{ $feeGuide['A']['lifetime'] }}) 또는 입회비({{ $feeGuide['A']['entrance'] }})+연회비({{ $feeGuide['A']['annual'] }}) : <span class="text-red">{{ $feeGuide['A']['total'] }}</span></p>
					</div>
					<div class="conbox info-type2">
						<p class="tit">준회원</p>
						<ul class="list-type list-type-decimal">
							@foreach($userConfig['gubun']['B'] as $text)
								<li>{{ $text }}</li>
							@endforeach
						</ul>
						<p class="mt-20"><strong>회비 안내</strong></p>
						<p>입회비({{ $feeGuide['B']['entrance'] }})+연회비({{ $feeGuide['B']['annual'] }}) : <span class="text-red">{{ $feeGuide['B']['total'] }}</span></p>
					</div>
				</div>
				<div class="bg-box type-signup text-center">
					<div>
						<span class="tit">회비 입금 안내</span> <strong>{{ $feeGuide['bank'] }}</strong>
					</div>
					<p class="desc">송금시 반드시 본인의 성명(의사면허번호)으로 입금해주시기 바랍니다.</p>
				</div>
				<div class="btn-wrap text-center">
					<a href="{{ route('join.agree') }}" class="btn btn-type1 color-type2"><span class="icon mr-10"><i class="fa-solid fa-user-plus"></i></span> 회원가입</a>
				</div>
			</div>
		</div>
	</article>
@endsection
