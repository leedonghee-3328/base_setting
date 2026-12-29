<div class="write-form-wrap">
	@if($wrapForm ?? true)
	<form id="register-frm" action="" method="post" onsubmit="return false;" data-sid="{{ $user->sid ?? '' }}" data-case="{{ $formCase ?? (!empty($user->sid) ? 'user-modify' : 'join-step2') }}">
		<fieldset>
			<legend class="hide">회원가입 정보입력</legend>
	@endif
			<input type="hidden" name="sid" value="{{ $user->sid ?? '' }}" readonly>
			@if(($formCase ?? '') == 'join-step2')
				<input type="hidden" name="step" value="2">
			@endif
			<ul class="write-wrap">
				<li class="write-tit">기본정보 입력</li>
				@if(in_array(($formCase ?? ''), ['user-modify', 'user-update']))
					<li>
						<div class="form-tit">
							<strong class="required">*</strong> 회원구분
						</div>
						<div class="form-con">
							<div class="radio-wrap cst">
								@foreach($userConfig['member_type'] as $key => $val)
									<label for="member_type_{{ $key }}" class="radio-group">
										<input type="radio" name="member_type" id="member_type_{{ $key }}" class="js-member-type" value="{{ $key }}" @checked(($user->member_type ?? '') == $key)>{{ $val }}
									</label>
								@endforeach
							</div>
						</div>
					</li>
					<li class="js-member-detail-wrap">
						<div class="form-tit">
							<strong class="required">*</strong> 세부 구분
						</div>
						<div class="form-con">
							<div class="radio-wrap cst">
								@foreach($userConfig['member_detail'] as $type => $details)
									@foreach($details as $key => $val)
										<label for="member_detail_{{ $type }}_{{ $key }}" class="radio-group js-member-detail" data-type="{{ $type }}">
											<input type="radio" name="member_detail" id="member_detail_{{ $type }}_{{ $key }}" value="{{ $key }}" @checked(($user->member_type ?? '') == $type && ($user->member_detail ?? '') == $key)>{{ $val }}
										</label>
									@endforeach
								@endforeach
							</div>
						</div>
					</li>
				@endif
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 아이디
					</div>
					<div class="form-con">
						@if(!empty($user->sid))
							{{ $user->uid ?? '' }}
						@else
							<div class="form-group has-btn">
								<input type="text" class="form-item" name="uid" id="uid" maxlength="20" data-chk="N" onlyEnNum>
								<a href="javascript:;" id="uid_chk" class="btn btn-small color-type1">중복확인</a>
							</div>
							<p class="help-text mt-10">* 영문자, 숫자만 입력 가능. 최소 3자이상 입력하세요.</p>
						@endif
					</div>
				</li>
				@if(empty($user->sid))
					<li>
						<div class="form-tit">
							<strong class="required">*</strong> 비밀번호
						</div>
						<div class="form-con">
							<input type="password" name="password" id="password" class="form-item" onlyEnNum>
							<p class="help-text mt-10">* 비밀번호는 6~14자 영문, 숫자를 조합하여 입력하세요.</p>
						</div>
					</li>
					<li>
						<div class="form-tit">
							<strong class="required">*</strong> 비밀번호 확인
						</div>
						<div class="form-con">
							<input type="password" name="repassword" id="repassword" class="form-item" onlyEnNum>
						</div>
					</li>
				@endif
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 성명 (한글)
					</div>
					<div class="form-con">
						@if(!empty($user->sid))
							{{ $user->name_kr ?? '' }}
						@else
							<input type="text" name="name_kr" id="name_kr" class="form-item" onlyKo>
						@endif
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 성명 (영문)
					</div>
					<div class="form-con">
						<input type="text" name="name_en" id="name_en" class="form-item" value="{{ $user->name_en ?? '' }}" ennameAlert>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 생년월일
					</div>
					<div class="form-con">
						<input type="text" name="birth_date" id="birth_date" class="form-item" value="{{ $user->birth_date ?? '' }}" maxlength="10" birthDateAlert>
						<p class="help-text mt-10">ex) 20100101</p>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 성별
					</div>
					<div class="form-con">
						<div class="radio-wrap cst">
							@foreach($userConfig['gender'] as $key => $val)
								<label for="gender_{{ $key }}" class="radio-group"><input type="radio" name="gender" id="gender_{{ $key }}" value="{{ $key }}" @checked(($user->gender ?? '') == $key)>{{ $val }}</label>
							@endforeach
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 휴대폰 번호
					</div>
					<div class="form-con">
						<input type="text" name="phone" id="phone" class="form-item" value="{{ $user->phone ?? '' }}" phoneHyphen maxlength="13">
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 이메일
					</div>
					<div class="form-con">
						<div class="form-group has-btn">
							<input type="text" class="form-item emailOnly emailCharAlert" name="email" id="email" value="{{ $user->email ?? '' }}" data-chk="{{ !empty($user->email) ? 'Y' : 'N' }}" data-origin="{{ $user->email ?? '' }}">
							<a href="javascript:;" id="email_chk" class="btn btn-small color-type1">중복확인</a>
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 자격분야
					</div>
					<div class="form-con">
						<div class="radio-wrap cst">
							@foreach($userConfig['qualification'] as $key => $val)
								<label for="qualification_{{ $key }}" class="radio-group">
									<input type="radio" name="qualification" id="qualification_{{ $key }}" value="{{ $key }}" class="js-etc-radio" data-etc-target="qualification_etc_input" @checked(($user->qualification ?? '') == $key)>
									{{ $val }}
								</label>
								@if($key == 'etc')
									<input type="text" name="qualification_etc" id="qualification_etc_input" class="form-item" value="{{ $user->qualification_etc ?? '' }}" @disabled(($user->qualification ?? '') != 'etc')>
								@endif
							@endforeach
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 학력
					</div>
					<div class="form-con">
						<div class="form-group-text">
							<input type="text" name="school" id="school" class="form-item small" value="{{ $user->school ?? '' }}">
							<span class="text">(졸업 년도</span>
							<input type="text" name="graduate_year" id="graduate_year" class="form-item small" value="{{ $user->graduate_year ?? '' }}" maxlength="4" year4>
							<span class="text">)</span>
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit">
						의사면허번호
					</div>
					<div class="form-con">
						<div class="form-group-text">
							<input type="text" name="license_number" id="license_number" class="form-item small" value="{{ $user->license_number ?? '' }}" onlyNumber>
							<span class="text">(취득 년도</span>
							<input type="text" name="license_year" id="license_year" class="form-item small" value="{{ $user->license_year ?? '' }}" maxlength="4" year4>
							<span class="text">)</span>
						</div>
					</div>
				</li>
			</ul>

			<ul class="write-wrap">
				<li class="write-tit">근무처 및 자택 정보</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 근무처
					</div>
					<div class="form-con">
						<div class="radio-wrap cst">
							@foreach($userConfig['workplace'] as $key => $val)
								<label for="workplace_{{ $key }}" class="radio-group">
									<input type="radio" name="workplace" id="workplace_{{ $key }}" value="{{ $key }}" class="js-etc-radio" data-etc-target="workplace_etc_input" @checked(($user->workplace ?? '') == $key)>
									{{ $val }}
								</label>
								@if($key == 'etc')
									<input type="text" name="workplace_etc" id="workplace_etc_input" class="form-item" value="{{ $user->workplace_etc ?? '' }}" @disabled(($user->workplace ?? '') != 'etc')>
								@endif
							@endforeach
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 전문 진료 분야
					</div>
					<div class="form-con">
						<div class="radio-wrap cst">
							@foreach($userConfig['specialty'] as $key => $val)
								<label for="specialty_{{ $key }}" class="radio-group">
									<input type="radio" name="specialty" id="specialty_{{ $key }}" value="{{ $key }}" class="js-etc-radio" data-etc-target="specialty_etc_input" @checked(($user->specialty ?? '') == $key)>
									{{ $val }}
								</label>
								@if($key == 'etc')
									<input type="text" name="specialty_etc" id="specialty_etc_input" class="form-item" value="{{ $user->specialty_etc ?? '' }}" @disabled(($user->specialty ?? '') != 'etc')>
								@endif
							@endforeach
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 근무처 명
					</div>
					<div class="form-con">
						<input type="text" name="company_kr" id="company_kr" class="form-item" value="{{ $user->company_kr ?? '' }}">
					</div>
				</li>
				<li>
					<div class="form-tit">
						근무처 주소
					</div>
					<div class="form-con">
						<div class="form-group has-btn">
							<input type="text" name="company_zipcode" id="company_zipcode" class="form-item" value="{{ $user->company_zipcode ?? '' }}" readonly>
							<a href="javascript:;" class="btn btn-small color-type1" onclick="openDaumPostcode('company'); return false;">우편번호 찾기</a>
						</div>
						<input type="text" name="company_address" id="company_address" class="form-item mt-10" value="{{ $user->company_address ?? '' }}" readonly>
						<input type="text" name="company_address2" id="company_address2" class="form-item mt-10" value="{{ $user->company_address2 ?? '' }}">
					</div>
				</li>
			</ul>

			<ul class="write-wrap">
				<li class="write-tit">동의여부</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 고유식별번호동의
					</div>
					<div class="form-con">
						<p>
							입력하신 의사면허번호, 전문의번호는 본인확인과 개인식별 등 각종 안내의 원활한 제공을 위하여 아래와 같은 최소한의 개인정보로 수집하고 있습니다.
							<br> 모든 내용을 확인하신 후에 동의하여 주시기 바랍니다.
							<br> 의사면허번호, 전문의번호 제공에 동의하십니까?
						</p>
						<div class="radio-wrap cst mt-10">
							@foreach($userConfig['agree'] as $key => $val)
								<label for="unique_agree_{{ $key }}" class="radio-group"><input type="radio" name="unique_agree" id="unique_agree_{{ $key }}" value="{{ $key }}" @checked(($user->unique_agree ?? '') == $key)>{{ $val }}</label>
							@endforeach
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit">
						<strong class="required">*</strong> 회원 검색 시 정보 공개 동의
					</div>
					<div class="form-con">
						<p>
							회원 서비스 메뉴 중 회원 검색에서 공개되는 개인 정보는 성명, 소속, 이메일입니다. <br>
							회원 검색에 공개되는 정보를 확인했으며 회원 검색 시 본인의 정보가 공개되는 것에 동의합니다.
						</p>
						<div class="radio-wrap cst mt-10">
							@foreach($userConfig['agree'] as $key => $val)
								<label for="search_open_agree_{{ $key }}" class="radio-group"><input type="radio" name="search_open_agree" id="search_open_agree_{{ $key }}" value="{{ $key }}" @checked(($user->search_open_agree ?? '') == $key)>{{ $val }}</label>
							@endforeach
						</div>
					</div>
				</li>
			</ul>

			@if(checkUrl() != 'admin')
				<ul class="write-wrap">
					<li class="write-tit">자동화 프로그램 입력 방지</li>
					<li>
						<div class="form-con">
							<p class="help-text text-red">* 정보 보안을 위해 아래 적힌 문자를 입력하신 후 등록 가능합니다.</p>
							<div class="mt-10">
								@include('components.captcha')
							</div>
						</div>
					</li>
				</ul>
			@endif
	@if($wrapForm ?? true)
		</fieldset>
	</form>
</div>
<div class="btn-wrap text-center">
	<button type="button" class="btn btn-type1 color-type1 btn-submit-member">{{ !empty($user->sid) ? '수정' : '가입 완료' }}</button>
	<a href="javascript:;" class="btn btn-type1 btn-line color-type1 btn-cancel-member">취소</a>
</div>
	@else
</div>
	@endif

@push('member-form-script')
	<script>
		function birthDateMessage(value) {
			return /^\d{8}$/.test(value) ? '' : '생년월일은 숫자 8자리로 입력해주세요.';
		}

		const isEdit = {{ !empty($user->sid) ? 'true' : 'false' }};
		const showCaptcha = {{ checkUrl() != 'admin' ? 'true' : 'false' }};
		const isAdminPage = {{ checkUrl() == 'admin' ? 'true' : 'false' }};
		const mainUrl = '{{ route('main') }}';
		const cancelUrl = '{{ ($formCase ?? '') == 'user-modify' ? route('mypage.intro') : route('main') }}';

		$(document).on('click', '#uid_chk', function () {
			const uid = $('input[name=uid]').val();
			if (isEmpty(uid)) {
				alert('아이디를 입력해주세요.');
				$('#uid').focus();
				return;
			}
			if (uid.length < 3) {
				alert('아이디는 최소 3자이상 입력하세요.');
				$('#uid').focus();
				return;
			}
			callAjax(dataUrl, {
				'case': 'uid-check',
				'uid': uid,
			});
		});

		$(document).on('keyup', 'input[name=uid]', function () {
			$(this).data('chk', 'N');
		});

		$(document).on('click', '#email_chk', function () {
			const email = $.trim($('#email').val());
			if (isEmpty(email)) {
				alert('이메일을 입력해주세요.');
				$('#email').focus();
				return;
			}
			if (!isCorrectEmail(email)) {
				alert('이메일 형식으로 입력해주세요.');
				$('#email').val('').focus();
				return;
			}
			callAjax(dataUrl, {
				'case': 'email-check',
				'email': email,
				'sid': $('input[name=sid]').val(),
			});
		});

		$(document).on('keyup change', '#email', function () {
			const origin = $(this).data('origin') || '';
			$(this).data('chk', ($.trim($(this).val()) == origin && origin != '') ? 'Y' : 'N');
		});

		$(document).on('change', '.js-etc-radio', function () {
			const target = $(this).data('etc-target');
			const name = $(this).attr('name');
			const isEtc = $('input[name=\'' + name + '\']:checked').val() == 'etc';
			$('#' + target).prop('disabled', !isEtc);
			if (!isEtc) {
				$('#' + target).val('');
			}
		});

		$(document).on('keyup', '#captcha_input', function () {
			callNoneSpinnerAjax(dataUrl, {
				'case': 'captcha-compare',
				'captcha_input': $(this).val(),
			});
		});

		$(document).on('click', '.btn-cancel-member', function () {
			$('#register-frm')[0].reset();
			if (isAdminPage) {
				window.close();
				return;
			}
			location.href = cancelUrl;
		});

		const syncMemberDetail = () => {
			if (!$('.js-member-type').length) {
				return;
			}
			const type = $('input[name=member_type]:checked').val();
			const hasDetail = type == 'regular' || type == 'associate';
			$('.js-member-detail-wrap').toggle(hasDetail);
			$('.js-member-detail').each(function () {
				const show = $(this).data('type') == type;
				$(this).toggle(show);
				if (!show) {
					$(this).find('input').prop('checked', false);
				}
			});
		};

		syncMemberDetail();
		$(document).on('change', '.js-member-type', syncMemberDetail);

		$(document).on('click', '.btn-submit-member', function () {
			if (!isEdit) {
				if (isEmpty($('#uid').val())) {
					alert('아이디를 입력해주세요.');
					$('#uid').focus();
					return false;
				}
				if ($('#uid').val().length < 3) {
					alert('아이디는 최소 3자이상 입력하세요.');
					$('#uid').focus();
					return false;
				}
				if ($('#uid').data('chk') == 'N') {
					alert('아이디 중복확인을 해주세요.');
					$('#uid').focus();
					return false;
				}
				if (isEmpty($('#password').val())) {
					alert('비밀번호를 입력해주세요.');
					$('#password').focus();
					return false;
				}
				if ($('#password').val().length < 6 || $('#password').val().length > 14 || isValidPassword($('#password').val()) === false) {
					alert('비밀번호는 6~14자 영문, 숫자를 조합하여 입력하세요.');
					$('#password').focus();
					return false;
				}
				if (isEmpty($('#repassword').val())) {
					alert('비밀번호 확인을 입력해주세요.');
					$('#repassword').focus();
					return false;
				}
				if ($('#password').val() != $('#repassword').val()) {
					alert('입력하신 비밀번호와 동일하게 입력해주세요.');
					$('#repassword').focus();
					return false;
				}
				if (isEmpty($('#name_kr').val())) {
					alert('성명 (한글)을 입력해주세요.');
					$('#name_kr').focus();
					return false;
				}
			}

			if (isEmpty($('#name_en').val())) {
				alert('성명 (영문)을 입력해주세요.');
				$('#name_en').focus();
				return false;
			}
			if (isEmpty($('#birth_date').val())) {
				alert('생년월일을 입력해주세요.');
				$('#birth_date').focus();
				return false;
			}
			const birthMessage = birthDateMessage($('#birth_date').val());
			if (birthMessage) {
				alert(birthMessage);
				$('#birth_date').val('').focus();
				return false;
			}
			if ($('input[name=gender]:checked').length < 1) {
				alert('성별을 선택해주세요.');
				$('input[name=gender]').focus();
				return false;
			}
			if (isEmpty($('#phone').val())) {
				alert('휴대폰 번호를 입력해주세요.');
				$('#phone').focus();
				return false;
			}
			if (isEmpty($('#email').val())) {
				alert('이메일을 입력해주세요.');
				$('#email').focus();
				return false;
			}
			if (!isCorrectEmail($('#email').val())) {
				alert('이메일 형식으로 입력해주세요.');
				$('#email').val('').focus();
				return false;
			}
			if ($('#email').data('chk') == 'N') {
				alert('이메일 중복확인을 해주세요.');
				$('#email').focus();
				return false;
			}
			if ($('input[name=qualification]:checked').length < 1) {
				alert('자격분야를 선택해주세요.');
				$('input[name=qualification]').focus();
				return false;
			}
			if ($('input[name=qualification]:checked').val() == 'etc' && isEmpty($('#qualification_etc_input').val())) {
				alert('자격분야 기타를 입력해주세요.');
				$('#qualification_etc_input').focus();
				return false;
			}
			if (isEmpty($('#school').val())) {
				alert('학력을 입력해주세요.');
				$('#school').focus();
				return false;
			}
			if (isEmpty($('#graduate_year').val()) || $('#graduate_year').val().length != 4) {
				alert('숫자 4자리만 입력 가능 합니다.');
				$('#graduate_year').val('').focus();
				return false;
			}
			if ($('input[name=workplace]:checked').length < 1) {
				alert('근무처를 선택해주세요.');
				$('input[name=workplace]').focus();
				return false;
			}
			if ($('input[name=workplace]:checked').val() == 'etc' && isEmpty($('#workplace_etc_input').val())) {
				alert('근무처 기타를 입력해주세요.');
				$('#workplace_etc_input').focus();
				return false;
			}
			if ($('input[name=specialty]:checked').length < 1) {
				alert('전문 진료 분야를 선택해주세요.');
				$('input[name=specialty]').focus();
				return false;
			}
			if ($('input[name=specialty]:checked').val() == 'etc' && isEmpty($('#specialty_etc_input').val())) {
				alert('전문 진료 분야 기타를 입력해주세요.');
				$('#specialty_etc_input').focus();
				return false;
			}
			if (isEmpty($('#company_kr').val())) {
				alert('근무처 명을 입력해주세요.');
				$('#company_kr').focus();
				return false;
			}
			if ($('input[name=unique_agree]:checked').length < 1) {
				alert('고유식별번호동의 여부를 선택해주세요.');
				$('input[name=unique_agree]').focus();
				return false;
			}
			if ($('input[name=search_open_agree]:checked').length < 1) {
				alert('회원 검색 시 정보 공개 동의를 선택해주세요.');
				$('input[name=search_open_agree]').focus();
				return false;
			}
			if ($('.js-member-type').length) {
				if ($('input[name=member_type]:checked').length < 1) {
					alert('회원구분을 선택해주세요.');
					$('input[name=member_type]').focus();
					return false;
				}
				const memberType = $('input[name=member_type]:checked').val();
				if ((memberType == 'regular' || memberType == 'associate') && $('input[name=member_detail]:checked').length < 1) {
					alert('세부 구분을 선택해주세요.');
					$('input[name=member_detail]:visible').focus();
					return false;
				}
			}
			if (showCaptcha) {
				if (isEmpty($('#captcha_input').val())) {
					alert('자동화 프로그램 입력 방지 코드를 입력 해주세요.');
					$('#captcha_input').focus();
					return false;
				}
				if ($('#captcha_input').data('chk') == 'N') {
					alert('자동화 프로그램 입력 방지 코드를 확인 해주세요.');
					$('#captcha_input').focus();
					return false;
				}
			}

			boardSubmit();
		});
	</script>
@endpush
