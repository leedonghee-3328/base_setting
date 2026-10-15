@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="write-form-wrap">
				<form id="forget-frm" action="" method="post" onsubmit="return false;" data-case="change-pw">
					<input type="hidden" name="user_sid" value="{{ $user->sid ?? 0 }}" readonly>
					<fieldset>
						<legend class="hide">비밀번호 변경</legend>
						<div class="change-pw-form">
							<div class="bg-box bg-img-box">
								<img src="{{ asset('assets/image/sub/ic_mypage03.png') }}" alt="">
								<div class="text-wrap">
									<ul class="list-type list-type-dot">
										<li><strong>{{ $user->name_kr ?? '' }}</strong> 회원님의 개인정보보호를 위하여 6개월 이상 비밀번호를 변경하지 않은 경우 비밀번호 변경 안내를 하고 있습니다.</li>
										<li>비밀번호 변경을 원하지 않을 경우 [ 다음에 변경하기 ] 버튼 클릭으로 1개월 동안 안내를 받지 않을 수 있습니다.</li>
										<li>비밀번호는 숫자, 영문 소문자, 특수문자를 조합하여 사용하시는 것이 안전하며, 주기적(최소 6개월)으로 변경 하시기 바랍니다.</li>
										<li>아이디와 주민등록번호, 생일, 전화번호 등 개인정보와 관련된 숫자, 연속된 숫자, 반복되는 문자 등 다른 사람이 쉽게 알아 낼 수 있는 비밀번호는 개인정보 유출의 위험이 높으므로 사용을 자제해 주시기 바랍니다.</li>
									</ul>
								</div>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit">현재 비밀번호</div>
										<div class="form-con">
											<input type="password" name="user_passwd" id="user_passwd" class="form-item">
										</div>
									</li>
									<li>
										<div class="form-tit">새로운 비밀번호</div>
										<div class="form-con">
											<input type="password" name="new_password" id="new_password" class="form-item" maxlength="14">
											<div class="help-text text-pink mt-5">영문 소문자, 숫자 조합 8~14자리로 입력하십시오.</div>
										</div>
									</li>
									<li>
										<div class="form-tit">비밀번호 확인</div>
										<div class="form-con">
											<input type="password" name="re_password" id="re_password" class="form-item" maxlength="14">
											<div class="help-text text-pink mt-5">재확인을 위해서 입력하신 비밀번호를 다시 한번 입력해 주세요.</div>
										</div>
									</li>
								</ul>
							</div>
							<div class="btn-wrap text-center">
								<a href="javascript:;" id="next_check" class="btn btn-type1 color-type1">다음에 변경하기</a>
								<button type="submit" class="btn btn-type1 color-type3">확인</button>
							</div>
						</div>
					</fieldset>
				</form>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script>
		const frm = '#forget-frm';
		const dataUrl = '{{ route('mypage.data') }}';

		$(document).on('click', '#next_check', function () {
			callNoneSpinnerAjax(dataUrl, {
				'case': 'change-pw-next',
				'user_sid': $("input[name='user_sid']").val()
			});
		});

		$(document).on('submit', frm, function () {
			if (isEmpty($('#user_passwd').val())) {
				alert('현재 비밀번호를 입력해주세요.');
				$('#user_passwd').focus();
				return false;
			}
			if (isEmpty($('#new_password').val())) {
				alert('새로운 비밀번호를 입력해주세요.');
				$('#new_password').focus();
				return false;
			}
			if ($('#new_password').val().length < 8 || $('#new_password').val().length > 14) {
				alert('새로운 비밀번호는 8~14자리로 입력해주세요.');
				$('#new_password').focus();
				return false;
			}
			if ($('#new_password').val() != $('#re_password').val()) {
				alert('비밀번호 확인이 일치하지 않습니다.');
				$('#re_password').focus();
				return false;
			}
			callMultiAjax(dataUrl, newFormData(frm));
			return false;
		});
	</script>
@endsection
