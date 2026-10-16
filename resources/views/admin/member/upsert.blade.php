@extends('admin.layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
	<form id="register-frm" action="" method="post" onsubmit="return false;" data-sid="{{ $user->sid }}" data-case="user-update">
		<fieldset>
			<legend class="hide">회원정보 수정</legend>

			@include('auth.join.form.fields', ['adminEdit' => true])

			<div class="sub-tit-wrap">
				<h3 class="sub-tit">관리자 회원 관리</h3>
			</div>
			<ul class="write-wrap">
				<li>
					<div class="form-tit">회원 가입일 / 수정일</div>
					<div class="form-con">
						{{ empty($user->created_at) ? '' : $user->created_at->format('Y-m-d H:i:s') }}
						@if($user->hasEditedAt())
							/ {{ $user->updated_at->format('Y-m-d H:i:s') }}
						@endif
					</div>
				</li>
				<li>
					<div class="form-tit">승인여부</div>
					<div class="form-con">
						<select class="form-item" name="confirm">
							@foreach($userConfig['confirm'] as $key => $val)
								<option value="{{ $key }}" @selected(($user->confirm_yn ?? '') == $key)>{{ $val }}</option>
							@endforeach
						</select>
					</div>
				</li>
				<li>
					<div class="form-tit">회원등급</div>
					<div class="form-con">
						<select class="form-item" name="level">
							@foreach(['W', 'A', 'B', 'M'] as $key)
								<option value="{{ $key }}" @selected(($user->level ?? '') == $key)>{{ $userConfig['level'][$key] }}</option>
							@endforeach
							@if(!in_array($user->level, ['W', 'A', 'B', 'M'], true))
								<option value="{{ $user->level }}" selected>{{ $userConfig['level'][$user->level] ?? $user->level }}</option>
							@endif
						</select>
					</div>
				</li>
				<li>
					<div class="form-tit">관리자 메모</div>
					<div class="form-con">
						<textarea name="memo" id="memo" cols="30" rows="10" style="border: 1px solid #cbd3d9; resize: none; padding: 10px;">{{ $user->memo ?? '' }}</textarea>
					</div>
				</li>
			</ul>

			<div class="btn-wrap text-center">
				<a href="javascript:void(0);" class="btn btn-type1 color-type3 btn-upsert-cancel">취소</a>
				<button type="button" class="btn btn-type1 color-type6 modifyClass">수정</button>
			</div>
		</fieldset>
	</form>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/postcode/postcode.v2.js') }}"></script>
	<script>
		const form = '#register-frm';
		const dataUrl = '{{ route('member.data') }}';
		const listUrl = '{{ route('member') }}';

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

		$(document).on('click', '#pw-reset', function () {
			if (!confirm('비밀번호를 초기화 하시겠습니까? 초기화 비밀번호는 kas1234 입니다. 초기화가 정상적으로 되지 않았을 경우 버튼을 다시 한번 눌러주세요.')) {
				return;
			}
			callAjax(dataUrl, {
				'case': 'pw-reset',
				'sid': $(form).data('sid'),
			});
		});

		$(document).on('click', '.btn-upsert-cancel', function () {
			if (!confirm('페이지를 벗어날 경우 수정 내용이 반영 되지 않습니다.')) {
				return;
			}
			if (window.opener && !window.opener.closed) {
				window.opener.location.href = listUrl;
				window.close();
				return;
			}
			location.href = listUrl;
		});

		$(document).on('click', '.modifyClass', function () {
			if (!confirm('회원 정보를 수정 하시겠습니까?')) {
				return;
			}

			const checks = [
				{ fail: isEmpty(checkedValue('gubun')), msg: '회원 구분을 선택해주세요.', focus: 'input[name="gubun"]' },
				{ fail: isEmpty($('#name_kr').val()), msg: '이름 (한글)을 입력해주세요.', focus: '#name_kr' },
				{ fail: isEmpty($('#name_eng').val()), msg: '이름 (영문)을 입력해주세요.', focus: '#name_eng' },
				{ fail: isEmpty($('#birthday').val()), msg: '생년월일을 입력해주세요.', focus: '#birthday' },
				{ fail: isEmpty(checkedValue('sex')), msg: '성별을 선택해주세요.', focus: 'input[name="sex"]' },
				{ fail: isEmpty($('#phone').val()), msg: '휴대폰 번호를 입력해주세요.', focus: '#phone' },
				{ fail: isEmpty($('#email').val()), msg: '이메일을 입력해주세요.', focus: '#email' },
				{ fail: isEmpty($('#position').val()), msg: '직책 구분을 선택해주세요.', focus: '#position' },
				{ fail: $('#position').val() == 'Z' && isEmpty($('#position_etc').val()), msg: '직책 기타 내용을 입력해주세요.', focus: '#position_etc' },
				{ fail: isEmpty($('#license_number').val()), msg: '의사면허번호를 입력해주세요.', focus: '#license_number' },
				{ fail: isEmpty($('#license_year').val()), msg: '의사면허 취득년도를 입력해주세요.', focus: '#license_year' },
				{ fail: isRegularMember() && isEmpty($('#special_number').val()), msg: '전문의번호를 입력해주세요.', focus: '#special_number' },
				{ fail: isRegularMember() && isEmpty($('#special_year').val()), msg: '전문의 취득년도를 입력해주세요.', focus: '#special_year' },
				{ fail: isEmpty(checkedValue('company')), msg: '근무처를 선택해주세요.', focus: 'input[name="company"]' },
				{ fail: isEmpty($('#company_name').val()), msg: '근무처명을 입력해주세요.', focus: '#company_name' },
				{ fail: isEmpty($('#company_zipcode').val()), msg: '근무처 주소를 입력해주세요.', focus: '#company_zipcode' },
				{ fail: isEmpty($('#company_address').val()), msg: '근무처 주소를 입력해주세요.', focus: '#company_address' },
				{ fail: isEmpty($('#company_tel').val()), msg: '근무처 전화번호를 입력해주세요.', focus: '#company_tel' },
				{ fail: isEmpty(checkedValue('mail_pickup')), msg: '우편물 수령지를 선택해주세요.', focus: 'input[name="mail_pickup"]' },
				{ fail: isEmpty($('#origin_school').val()), msg: '출신교를 입력해주세요.', focus: '#origin_school' },
				{ fail: isEmpty($('#final_degree').val()), msg: '최종 학위를 입력해주세요.', focus: '#final_degree' },
				{ fail: isEmpty($('#major').val()), msg: '전공을 입력해주세요.', focus: '#major' },
				{ fail: isEmpty(checkedValue('sms_yn')), msg: 'SMS 수신 여부를 선택해주세요.', focus: 'input[name="sms_yn"]' },
				{ fail: isEmpty(checkedValue('mail_yn')), msg: '안내 메일 수신 여부를 선택해주세요.', focus: 'input[name="mail_yn"]' },
				{ fail: isEmpty(checkedValue('unique_yn')), msg: '고유식별번호 동의 여부를 선택해주세요.', focus: 'input[name="unique_yn"]' },
				{ fail: isEmpty(checkedValue('search_yn')), msg: '회원 검색 동의 여부를 선택해주세요.', focus: 'input[name="search_yn"]' }
			];

			for (let i = 0; i < checks.length; i++) {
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
