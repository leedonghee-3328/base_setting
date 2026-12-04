@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	@include('event.partial.deadline')
	<div class="btn-wrap text-center">
		<a href="{{ route('event.registration.form', ['code' => $conference->code]) }}" id="reg-go" class="btn btn-type1 color-type3">사전등록 바로가기 <span class="icon right">〉</span></a>
	</div>
	<div class="sub-tit-wrap">
		<h4 class="sub-tit">사전등록 안내</h4>
	</div>
	<ul class="list-type list-type-dot pl-10">
		<li>원활한 행사 준비를 위해, 등록 시 <span class="text-red">점심식사 여부를 반드시 체크</span> 부탁드립니다.</li>
		<li class="text-red">WCA 참석자 분들은 무료등록이나 행사 준비를 위해 온라인 등록을 반드시 해주시고, 점심식사 여부도 체크해 주시면 감사하겠습니다.</li>
	</ul>
	<div class="sub-tit-wrap">
		<h4 class="sub-tit">등록비 결제방법 안내</h4>
	</div>
	<div class="bg-box type-bank mb-0">
		<strong class="tit text-skyblue">{{ $config['bank_name'] }}</strong>
		{{ $config['bank_guide'] }}
	</div>
	<div class="text-red mt-10">* 반드시 등록자 성함으로 송금하여 주시고, 성함이 다르거나 단체로 송금하셨을 경우에는 아래 문의처로 확인 부탁드립니다.</div>
	<div class="sub-tit-wrap">
		<h4 class="sub-tit">평점 (예정)</h4>
	</div>
	<ul class="list-type list-type-dot pl-10">
		<li>전문의 5점, 전공의 1점</li>
	</ul>
	<div class="sub-tit-wrap"><h4 class="sub-tit">등록비 안내</h4></div>
	<div class="table-wrap scroll-x">
		<table class="cst-table">
			<caption class="hide">사전등록 등록비 안내</caption>
			<colgroup>
				<col style="width: 25%;">
				<col style="width: 25%;">
				<col style="width: 25%;">
				<col style="width: 25%;">
			</colgroup>
			<thead>
				<tr>
					<th scope="col" colspan="2">구분</th>
					<th scope="col">사전등록</th>
					<th scope="col">현장등록</th>
				</tr>
			</thead>
			<tbody>
				@foreach($guideRows as $row)
					@if($row['split'])
						<tr>
							<th rowspan="2">{{ $row['label'] }}</th>
							<th>연회비 완납</th>
							<td>{{ $row['pre'] }}</td>
							<td>{{ $row['onsite'] }}</td>
						</tr>
						<tr>
							<th>연회비 미납</th>
							<td>{{ $row['pre_unpaid'] }}</td>
							<td>{{ $row['onsite_unpaid'] }}</td>
						</tr>
					@else
						<tr>
							<th scope="row" colspan="2">{{ $row['label'] }}</th>
							<td>{{ $row['pre'] }}</td>
							<td>{{ $row['onsite'] }}</td>
						</tr>
					@endif
				@endforeach
			</tbody>
		</table>
	</div>
	<div class="sub-tit-wrap">
		<h4 class="sub-tit">회원가입 안내</h4>
	</div>
	<p>회원은 정회원과 준회원으로 구성되며, 가입신청 후 학회에서 심의 평가 후 회원 자격이 주어집니다.</p>
	<ul class="list-type list-type-check mt-10">
		<li>
			<span class="cate cate01">정회원</span>
			<p>이비인후과 전문의이거나 청각학 관련분야의 석사학위 이상 소지자</p>
		</li>
		<li class="mt-10">
			<span class="cate cate02">준회원</span>
			<p>이비인후과 전문의, 청각학연구 및 청각학 관련분야에 종사하며 학사이상 소지자이거나 대한이비인후과학회 정회원 연수과정을 수료한 자로 평의원 1인 이상의 추천으로 평의회의 인준을 얻은 자</p>
		</li>
	</ul>
	<div class="sub-tit-wrap">
		<h4 class="sub-tit">문의</h4>
	</div>
	<div class="bg-box type-inqury">
		<strong class="tit">
			<img src="/assets/event/image/sub/ic_inqury.png" alt=""> 문의처 · <strong class="text-skyblue">대한청각학회</strong>
		</strong>
		<ul>
			<li>Tel. <a href="tel:{{ config('site.app.info.tel') }}">{{ config('site.app.info.tel') }}</a></li>
			<li>E-mail. <a href="mailto:{{ config('site.app.info.email') }}" class="link">{{ config('site.app.info.email') }}</a></li>
		</ul>
	</div>
@endsection

@section('addScript')
	<script>
		const regOpen = {{ $open ? 'true' : 'false' }};
		$(document).on('click', '#reg-go', function (e) {
			if (!regOpen) {
				e.preventDefault();
				alert('사전 등록 기간이 아닙니다.');
			}
		});
	</script>
@endsection
