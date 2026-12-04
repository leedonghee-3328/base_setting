@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	<div class="write-form-wrap">
	<form id="absSearch" method="post" onsubmit="return false;">
		<fieldset>
			<legend class="hide">초록접수 조회 및 수정</legend>
			<div class="bg-box type-search">
				<img src="{{ asset('assets/event/image/sub/ic_info.png') }}" alt="">
				<div class="text-wrap">
					<ul>
						<li>
							<img src="{{ asset('assets/event/image/sub/ic_check.png') }}" alt="">
							<p>접수 시 부여 받은 초록접수번호와 입력한 비밀번호를 공백 없이 입력해주세요.</p>
						</li>
						<li>
							<img src="{{ asset('assets/event/image/sub/ic_check.png') }}" alt="">
							<p>조회가 되지 않는 경우 사무국으로 문의하시기 바랍니다. (<a href="mailto:{{ config('site.app.info.email') }}" class="link">{{ config('site.app.info.email') }}</a>)</p>
						</li>
						<li>
							<img src="{{ asset('assets/event/image/sub/ic_check_red.png') }}" alt="">
							<p class="text-red">철회(삭제)한 초록은 조회가 되지 않습니다.</p>
						</li>
					</ul>
				</div>
			</div>
			<div class="write-wrap type-search">
				<ul>
					<li>
						<div class="form-tit"><strong class="required">*</strong> 초록접수번호</div>
						<div class="form-con"><input type="text" id="receipt_no" class="form-item" autocomplete="off"></div>
					</li>
					<li>
						<div class="form-tit"><strong class="required">*</strong> 비밀번호</div>
						<div class="form-con"><input type="password" id="password" class="form-item" autocomplete="off"></div>
					</li>
				</ul>
			</div>
			<div class="btn-wrap text-center">
				<button type="button" id="abs-find" class="btn btn-type1 color-type3">접수 초록 확인하기 <span class="icon right">〉</span></button>
			</div>
		</fieldset>
	</form>
	</div>
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('event.abstract.data', ['code' => $conference->code]) }}';
		$(document).on('click', '#abs-find', function () {
			const number = $('#receipt_no').val();
			const password = $('#password').val();
			if (/\s/.test(number) || /\s/.test(password) || number == '' || password == '') {
				alert('입력하신 정보로 접수 된 내역이 없습니다.\n초록접수 시 입력하신 신청자 정보를 다시 확인해 주세요.');
				return;
			}
			callAjax(dataUrl, { case: 'search', receipt_no: number, password: password });
		});
	</script>
@endsection
