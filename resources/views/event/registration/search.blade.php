@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	<div class="write-form-wrap">
	<form method="post" onsubmit="return false;">
		<fieldset>
			<legend class="hide">사전등록 조회</legend>
			<div class="bg-box type-search">
				<img src="/assets/event/image/sub/ic_info.png" alt="">
				<div class="text-wrap">
					<ul>
						<li>
							<img src="/assets/event/image/sub/ic_check.png" alt="">
							<p>이름과 휴대폰 번호를 공백 없이 입력해주세요.</p>
						</li>
						<li>
							<img src="/assets/event/image/sub/ic_check.png" alt="">
							<p>조회가 되지 않는 경우 사무국으로 문의하시기 바랍니다. (<a href="mailto:{{ config('site.app.info.email') }}" class="link">{{ config('site.app.info.email') }}</a>)</p>
						</li>
					</ul>
				</div>
			</div>
			<div class="write-wrap type-search">
				<ul>
					<li>
						<div class="form-tit">
							<strong class="required">*</strong> 이름
						</div>
						<div class="form-con">
							<input type="text" id="name_kr" class="form-item" autocomplete="off">
						</div>
					</li>
					<li>
						<div class="form-tit">
							<strong class="required">*</strong> 휴대폰번호
						</div>
						<div class="form-con">
							<input type="text" id="phone" class="form-item" maxlength="13" autocomplete="off" phoneHyphen>
						</div>
					</li>
				</ul>
			</div>
			<div class="btn-wrap text-center">
				<button type="button" id="reg-find" class="btn btn-type1 color-type3">사전등록 조회하기 <span class="icon right">〉</span></button>
			</div>
		</fieldset>
	</form>
	</div>
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('event.registration.data', ['code' => $conference->code]) }}';
		$(document).on('click', '#reg-find', function () {
			const name = $('#name_kr').val();
			const phone = $('#phone').val();
			if (/\s/.test(name) || /\s/.test(phone) || name == '' || phone == '') {
				alert('입력하신 정보로 접수 된 내역이 없습니다.\n사전등록 시 입력하신 신청자 정보를 다시 확인해 주세요.');
				return;
			}
			callAjax(dataUrl, { case: 'search', name_kr: name, phone: phone });
		});
	</script>
@endsection
