@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="signup-wrap">
				@include('auth.join.step-list', ['joinStep' => 'form'])

				<div class="write-form-wrap">
					<form id="register-frm" action="" method="post" onsubmit="return false;" data-sid="" data-case="join-create" data-skip="{{ $skipJoinCheck ?? '' }}">
						<fieldset>
							<legend class="hide">회원가입</legend>

							@include('auth.join.form.fields')

							<div class="btn-wrap text-center">
								<a href="{{ route('join') }}" class="btn btn-type1 color-type1">취소 <span class="icon ml-20"><i class="fa-solid fa-xmark"></i></span></a>
								<button type="button" id="join-submit" class="btn btn-type1 color-type2">가입하기 <span class="icon ml-20"><i class="fa-solid fa-chevron-right"></i></span></button>
							</div>
						</fieldset>
					</form>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/postcode/postcode.v2.js') }}"></script>
	<script>
		const form = '#register-frm';
		const dataUrl = '{{ route('auth.data') }}';

		const isRegularMember = () => {
			return ($('input[name="gubun"]:checked').val() || '').charAt(0) == 'A';
		};

		const checkedValue = (name) => {
			return $('input[name="' + name + '"]:checked').val() || '';
		};

		$(document).on('change', 'input[name=gubun]', function () {
			$('.js-special-mark').toggle(isRegularMember());
		});

		$(document).on('change', '#position', function () {
			const showEtc = $(this).val() == 'Z';
			$('#position_etc').toggle(showEtc);
			if (!showEtc) {
				$('#position_etc').val('');
			}
		});

		$(document).on('keyup', '#uid', function () {
			if ($(this).prop('readonly')) {
				return;
			}
			$(this).data('chk', 'N');
		});

		$(document).on('click', '#uid_chk', function () {
			const uid = $('#uid').val();
			if (isEmpty(uid)) {
				alert('아이디를 입력해주세요.');
				return;
			}
			callAjax(dataUrl, {
				'case': 'uid-check',
				'uid': uid
			});
		});

		$(document).on('keyup', '#captcha_input', function () {
			callNoneSpinnerAjax(dataUrl, {
				'case': 'captcha-compare',
				'captcha_input': $(this).val()
			});
		});

		const skipJoinCheck = ($(form).data('skip') || '').toString().split(',');

		$(document).on('click', '#join-submit', function () {
			const checks = [
				{ key: 'gubun', fail: isEmpty(checkedValue('gubun')), msg: '회원 구분을 선택해주세요.', focus: 'input[name="gubun"]' },
				{ key: 'uid', fail: isEmpty($('#uid').val()), msg: '아이디를 입력해주세요.', focus: '#uid' },
				{ key: 'uid_chk', fail: $('#uid').data('chk') != 'Y', msg: '아이디 중복확인을 해주세요.', focus: '#uid' },
				{ key: 'password', fail: isEmpty($('#password').val()), msg: '비밀번호를 입력해주세요.', focus: '#password' },
				{ key: 'password_confirmation', fail: isEmpty($('#password_confirmation').val()), msg: '비밀번호 확인을 입력해주세요.', focus: '#password_confirmation' },
				{ key: 'password_match', fail: $('#password').val() != $('#password_confirmation').val(), msg: '비밀번호가 일치하지 않습니다.', focus: '#password_confirmation' },
				{ key: 'name_kr', fail: isEmpty($('#name_kr').val()), msg: '이름 (한글)을 입력해주세요.', focus: '#name_kr' },
				{ key: 'name_eng', fail: isEmpty($('#name_eng').val()), msg: '이름 (영문)을 입력해주세요.', focus: '#name_eng' },
				{ key: 'birthday', fail: isEmpty($('#birthday').val()), msg: '생년월일을 입력해주세요.', focus: '#birthday' },
				{ key: 'sex', fail: isEmpty(checkedValue('sex')), msg: '성별을 선택해주세요.', focus: 'input[name="sex"]' },
				{ key: 'phone', fail: isEmpty($('#phone').val()), msg: '휴대폰 번호를 입력해주세요.', focus: '#phone' },
				{ key: 'email', fail: isEmpty($('#email').val()), msg: '이메일을 입력해주세요.', focus: '#email' },
				{ key: 'position', fail: isEmpty($('#position').val()), msg: '직책 구분을 선택해주세요.', focus: '#position' },
				{ key: 'position_etc', fail: $('#position').val() == 'Z' && isEmpty($('#position_etc').val()), msg: '직책 기타 내용을 입력해주세요.', focus: '#position_etc' },
				{ key: 'license_number', fail: isEmpty($('#license_number').val()), msg: '의사면허번호를 입력해주세요.', focus: '#license_number' },
				{ key: 'license_year', fail: isEmpty($('#license_year').val()), msg: '의사면허 취득년도를 입력해주세요.', focus: '#license_year' },
				{ key: 'special_number', fail: isRegularMember() && isEmpty($('#special_number').val()), msg: '전문의번호를 입력해주세요.', focus: '#special_number' },
				{ key: 'special_year', fail: isRegularMember() && isEmpty($('#special_year').val()), msg: '전문의 취득년도를 입력해주세요.', focus: '#special_year' },
				{ key: 'company', fail: isEmpty(checkedValue('company')), msg: '근무처를 선택해주세요.', focus: 'input[name="company"]' },
				{ key: 'company_name', fail: isEmpty($('#company_name').val()), msg: '근무처명을 입력해주세요.', focus: '#company_name' },
				{ key: 'company_zipcode', fail: isEmpty($('#company_zipcode').val()), msg: '근무처 주소를 입력해주세요.', focus: '#company_zipcode' },
				{ key: 'company_address', fail: isEmpty($('#company_address').val()), msg: '근무처 주소를 입력해주세요.', focus: '#company_address' },
				{ key: 'company_tel', fail: isEmpty($('#company_tel').val()), msg: '근무처 전화번호를 입력해주세요.', focus: '#company_tel' },
				{ key: 'mail_pickup', fail: isEmpty(checkedValue('mail_pickup')), msg: '우편물 수령지를 선택해주세요.', focus: 'input[name="mail_pickup"]' },
				{ key: 'origin_school', fail: isEmpty($('#origin_school').val()), msg: '출신교를 입력해주세요.', focus: '#origin_school' },
				{ key: 'final_degree', fail: isEmpty($('#final_degree').val()), msg: '최종 학위를 입력해주세요.', focus: '#final_degree' },
				{ key: 'major', fail: isEmpty($('#major').val()), msg: '전공을 입력해주세요.', focus: '#major' },
				{ key: 'sms_yn', fail: isEmpty(checkedValue('sms_yn')), msg: 'SMS 수신 여부를 선택해주세요.', focus: 'input[name="sms_yn"]' },
				{ key: 'mail_yn', fail: isEmpty(checkedValue('mail_yn')), msg: '안내 메일 수신 여부를 선택해주세요.', focus: 'input[name="mail_yn"]' },
				{ key: 'unique_yn', fail: isEmpty(checkedValue('unique_yn')), msg: '고유식별번호 동의 여부를 선택해주세요.', focus: 'input[name="unique_yn"]' },
				{ key: 'search_yn', fail: isEmpty(checkedValue('search_yn')), msg: '회원 검색 동의 여부를 선택해주세요.', focus: 'input[name="search_yn"]' },
				{ key: 'captcha_input', fail: isEmpty($('#captcha_input').val()), msg: '자동화 프로그램 입력 방지 문자를 입력해주세요.', focus: '#captcha_input' }
			];
			for (let i = 0; i < checks.length; i++) {
				if (skipJoinCheck.indexOf(checks[i].key) >= 0) {
					continue;
				}
				if (checks[i].fail) {
					alert(checks[i].msg);
					$(checks[i].focus).first().focus();
					return;
				}
			}

			callMultiAjax(dataUrl, newFormData(form));
		});
	</script>
@endsection
