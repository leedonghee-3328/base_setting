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

							<div class="sub-tit-wrap mt-0">
								<h3 class="sub-contit">회원 구분 선택</h3>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit">정회원</div>
										<div class="form-con">
											<div class="radio-wrap cst full">
												@foreach($userConfig['gubun']['A'] as $key => $text)
													<label class="radio-group" for="gubun_A{{ $key }}"><input type="radio" name="gubun" id="gubun_A{{ $key }}" value="A{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
											<ul class="list-type list-type-check mt-10 text-red">
												<li>평생회비({{ $feeGuide['A']['lifetime'] }}) 또는 입회비({{ $feeGuide['A']['entrance'] }})+연회비({{ $feeGuide['A']['annual'] }}) : {{ $feeGuide['A']['total'] }}</li>
											</ul>
										</div>
									</li>
									<li>
										<div class="form-tit">준회원</div>
										<div class="form-con">
											<div class="radio-wrap cst full">
												@foreach($userConfig['gubun']['B'] as $key => $text)
													<label class="radio-group" for="gubun_B{{ $key }}"><input type="radio" name="gubun" id="gubun_B{{ $key }}" value="B{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
											<ul class="list-type list-type-check mt-10 text-red">
												<li>입회비({{ $feeGuide['B']['entrance'] }})+연회비({{ $feeGuide['B']['annual'] }}) : {{ $feeGuide['B']['total'] }}</li>
											</ul>
										</div>
									</li>
								</ul>
							</div>

							<div class="sub-tit-wrap">
								<h3 class="sub-contit">회원 기본정보</h3>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 아이디</div>
										<div class="form-con">
											<div class="form-group has-btn">
												<input type="text" class="form-item" name="uid" id="uid" maxlength="14" data-chk="N" noneSpace>
												<button type="button" id="uid_chk" class="btn btn-small color-type3">중복확인</button>
											</div>
											<div class="help-text mt-5 text-red">5~14자 이내의 영문 소문자와 숫자/기호 중 두가지 이상 혼합하여 입력 해주세요.</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 비밀번호</div>
										<div class="form-con">
											<input type="password" name="password" id="password" class="form-item" maxlength="14">
											<div class="help-text mt-5 text-red">8~14자 이내의 영문 소문자와 숫자/기호 중 두가지 이상 혼합하여 입력 해주세요.</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 비밀번호 확인</div>
										<div class="form-con">
											<input type="password" name="password_confirmation" id="password_confirmation" class="form-item" maxlength="14">
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 이름 (한글)</div>
										<div class="form-con"><input type="text" name="name_kr" id="name_kr" class="form-item" onlyKo noneSpace></div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 이름 (영문)</div>
										<div class="form-con"><input type="text" name="name_eng" id="name_eng" class="form-item" placeholder="예) Hong, Gil Dong" enname></div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 생년월일</div>
										<div class="form-con"><input type="text" name="birthday" id="birthday" class="form-item" placeholder="예) 2000-01-01" maxlength="10" autocomplete="off" datepicker birthHyphen></div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 성별</div>
										<div class="form-con">
											<div class="radio-wrap cst">
												@foreach($userConfig['sex'] as $key => $text)
													<label class="radio-group" for="sex_{{ $key }}"><input type="radio" name="sex" id="sex_{{ $key }}" value="{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 휴대폰 번호</div>
										<div class="form-con"><input type="text" name="phone" id="phone" class="form-item" maxlength="13" phoneHyphen></div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 이메일</div>
										<div class="form-con"><input type="text" name="email" id="email" class="form-item"></div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 직책 구분</div>
										<div class="form-con">
											<div class="form-group form-group-text">
												<select name="position" id="position" class="form-item">
													<option value="">선택</option>
													@foreach($userConfig['position'] as $key => $text)
														<option value="{{ $key }}">{{ $text }}</option>
													@endforeach
												</select>
												<input type="text" name="position_etc" id="position_etc" class="form-item" placeholder="기타 입력" style="display: none;">
											</div>
										</div>
									</li>
									<li class="n2">
										<div class="form-tit"><strong class="required">*</strong> 의사면허번호</div>
										<div class="form-con"><input type="text" name="license_number" id="license_number" class="form-item"></div>
										<div class="form-tit"><strong class="required">*</strong> 취득년도</div>
										<div class="form-con"><input type="text" name="license_year" id="license_year" class="form-item" maxlength="4"></div>
									</li>
									<li class="n2">
										<div class="form-tit"><strong class="required js-special-mark" style="display: none;">*</strong> 전문의번호</div>
										<div class="form-con"><input type="text" name="special_number" id="special_number" class="form-item"></div>
										<div class="form-tit"><strong class="required js-special-mark" style="display: none;">*</strong> 취득년도</div>
										<div class="form-con"><input type="text" name="special_year" id="special_year" class="form-item" maxlength="4"></div>
									</li>
								</ul>
							</div>

							<div class="sub-tit-wrap">
								<h3 class="sub-contit">근무처 및 자택 정보</h3>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 근무처</div>
										<div class="form-con">
											<div class="radio-wrap cst">
												@foreach($userConfig['company'] as $key => $text)
													<label class="radio-group" for="company_{{ $key }}"><input type="radio" name="company" id="company_{{ $key }}" value="{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 근무처명</div>
										<div class="form-con"><input type="text" name="company_name" id="company_name" class="form-item"></div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 근무처 주소</div>
										<div class="form-con">
											<div class="form-group has-btn">
												<input type="text" name="company_zipcode" id="company_zipcode" onclick="callPostCode('company_'); return false;" class="form-item w-40p" readonly>
												<button type="button" class="btn btn-small color-type3" onclick="callPostCode('company_'); return false;">우편번호 찾기</button>
											</div>
											<div class="form-group mt-10">
												<input type="text" name="company_address" id="company_address" class="form-item">
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 근무처 전화번호</div>
										<div class="form-con"><input type="text" name="company_tel" id="company_tel" class="form-item" maxlength="13" phoneHyphen></div>
									</li>
									<li>
										<div class="form-tit">근무처 팩스번호</div>
										<div class="form-con"><input type="text" name="company_fax" id="company_fax" class="form-item" numberHyphen></div>
									</li>
									<li>
										<div class="form-tit">자택 주소</div>
										<div class="form-con">
											<div class="form-group has-btn">
												<input type="text" name="home_zipcode" id="home_zipcode" onclick="callPostCode('home_'); return false;" class="form-item w-40p" readonly>
												<button type="button" class="btn btn-small color-type3" onclick="callPostCode('home_'); return false;">우편번호 찾기</button>
											</div>
											<div class="form-group mt-10">
												<input type="text" name="home_address" id="home_address" class="form-item">
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit">자택 전화번호</div>
										<div class="form-con"><input type="text" name="home_tel" id="home_tel" class="form-item" numberHyphen></div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 우편물 수령지</div>
										<div class="form-con">
											<div class="radio-wrap cst">
												@foreach($userConfig['mail_pickup'] as $key => $text)
													<label class="radio-group" for="mail_pickup_{{ $key }}"><input type="radio" name="mail_pickup" id="mail_pickup_{{ $key }}" value="{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
										</div>
									</li>
								</ul>
							</div>

							<div class="sub-tit-wrap">
								<h3 class="sub-contit">학력 정보</h3>
							</div>
							<div class="table-wrap scroll-x touch-help">
								<table class="cst-table">
									<caption class="hide">학력 정보</caption>
									<colgroup>
										<col style="width: 20%;">
										<col>
										<col>
										<col style="width: 20%;">
										<col style="width: 12%; min-width: 140px;">
									</colgroup>
									<thead>
										<tr>
											<th scope="col">구분</th>
											<th scope="col">대학교</th>
											<th scope="col">학과</th>
											<th scope="col">수료여부</th>
											<th scope="col">학년</th>
										</tr>
									</thead>
									<tbody>
										@foreach($userConfig['education'] as $code => $education)
											<tr>
												<th>{{ $education['text'] }}</th>
												<td><input type="text" name="{{ $code }}_university" class="form-item w-100p"></td>
												<td><input type="text" name="{{ $code }}_depart" class="form-item w-100p"></td>
												<td>
													<div class="radio-wrap cst text-center">
														@foreach($education['status'] as $key => $text)
															<label class="radio-group"><input type="radio" name="{{ $code }}_status" value="{{ $key }}">{{ $text }}</label>
														@endforeach
													</div>
												</td>
												<td>
													<div class="form-group form-group-text n2 text-center">
														<input type="text" name="{{ $code }}_year" class="form-item w-10p" maxlength="4" onlyNumber>
														<span class="text">년</span>
													</div>
												</td>
											</tr>
										@endforeach
										<tr>
											<th><strong class="required">*</strong> 출신교</th>
											<td colspan="4"><input type="text" name="origin_school" id="origin_school" class="form-item w-100p"></td>
										</tr>
										<tr>
											<th><strong class="required">*</strong> 최종 학위</th>
											<td colspan="4"><input type="text" name="final_degree" id="final_degree" class="form-item w-100p"></td>
										</tr>
										<tr>
											<th><strong class="required">*</strong> 전공</th>
											<td colspan="4"><input type="text" name="major" id="major" class="form-item w-100p"></td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="sub-tit-wrap">
								<h3 class="sub-contit">경력 정보</h3>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit">경력</div>
										<div class="form-con"><textarea name="experience" id="experience" class="form-item"></textarea></div>
									</li>
									<li>
										<div class="form-tit">관심 분야</div>
										<div class="form-con"><textarea name="interest" id="interest" class="form-item"></textarea></div>
									</li>
								</ul>
							</div>

							<div class="sub-tit-wrap">
								<h3 class="sub-contit">동의 여부</h3>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit"><strong class="required">*</strong> SMS 수신</div>
										<div class="form-con">
											<div class="mb-10">학회모임 및 사전등록 결과 안내 등 학회 공지사항 발송. 거부 가능하며 거부 시 학회에서 발송하는 SMS를 받을 수 없음.</div>
											<div class="radio-wrap cst">
												@foreach($userConfig['sms_yn'] as $key => $text)
													<label class="radio-group"><input type="radio" name="sms_yn" value="{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 안내 메일 수신</div>
										<div class="form-con">
											<div class="mb-10">학회 및 관련 학회, 병원의 설문, 학술정보 등 소식을 발송합니다. 거부 가능하며 거부 시 학술정보를 받을 수 없습니다.</div>
											<div class="radio-wrap cst">
												@foreach($userConfig['mail_yn'] as $key => $text)
													<label class="radio-group"><input type="radio" name="mail_yn" value="{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 고유식별번호 동의</div>
										<div class="form-con">
											<div class="mb-10">의사면허번호, 전문의 번호는 평점 부여, 본인확인과 개인식별 등 안내를 위해 수집합니다. 의사면허번호, 전문의 번호 제공에 동의하십니까?</div>
											<div class="radio-wrap cst">
												@foreach($userConfig['unique_yn'] as $key => $text)
													<label class="radio-group"><input type="radio" name="unique_yn" value="{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 회원 검색 동의</div>
										<div class="form-con">
											<div class="mb-10">회원 검색에 공개되는 정보는 성명, 소속, 이메일입니다. 본인의 정보가 공개되는 것에 동의합니다.</div>
											<div class="radio-wrap cst">
												@foreach($userConfig['search_yn'] as $key => $text)
													<label class="radio-group"><input type="radio" name="search_yn" value="{{ $key }}">{{ $text }}</label>
												@endforeach
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 자동화 프로그램 입력 방지</div>
										<div class="form-con">
											<div class="help-text text-red mb-10">정보 보안을 위해 아래 적힌 문자를 입력하신 후 회원 가입이 가능합니다.</div>
											@include('components.captcha')
										</div>
									</li>
								</ul>
							</div>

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
