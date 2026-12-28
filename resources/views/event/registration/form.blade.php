@extends('event.layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('plugins/flatpickr/css/flatpickr.min.css') }}">
@endsection

@section('contents')
	@include('event.partial.tab')
	@include('event.partial.deadline')
	<div class="write-form-wrap type-regi">
		<form id="regForm" method="post" onsubmit="return false;">
			<input type="hidden" id="entry" value="{{ $entry->sid ?? '' }}">
			<input type="hidden" id="certified_yn" value="{{ $entry->certified_yn ?? 'N' }}">
			<input type="hidden" id="user_sid" value="{{ $entry->user_sid ?? '' }}">
			<input type="hidden" id="fee_paid_yn" value="{{ $entry->fee_paid_yn ?? '' }}">
			<input type="hidden" id="cert_email" value="{{ $entry->sid ? 'Y' : 'N' }}">
			<input type="hidden" id="cert_phone" value="{{ $entry->sid ? 'Y' : 'N' }}">
			<fieldset>
				<legend class="hide">사전등록</legend>
				@if(!empty($fields['privacy']) && empty($lookup))
					<div class="sub-tit-wrap">
						<h4 class="sub-tit">개인정보 수집 및 활용 동의</h4>
					</div>
					<div class="term-wrap scroll-y">
						<div class="term-conbox">
							<ul class="list-type list-type-dot">
								<li>
									<span class="fw-500">수집 및 활용처 :</span> <strong>{{ config('app.name') }}</strong>
								</li>
								<li>
									<span class="fw-500">이용목적 :</span> {{ config('app.name') }} 학술대회 사전등록에 관한 사전.사후관리, 공지사항 전달, Q&A등 커뮤니케이션 및 기타 업무처리에 필요한 동의.철회 등 의사확인, 업무위탁, 법령 등에서 정하는 바에 따른 자료제공, 기타 업무처리
								</li>
								<li>
									<span class="fw-500">이용항목 :</span> 국문 성명, 휴대폰번호, 이메일, 소속, 직업, 회원구분, 의사면허번호, 연회비 등.
								</li>
								<li>
									<span class="fw-500">보유 및 이용기간 :</span> 학술대회 사전등록일시부터 본 학회 폐업시까지. 단, 학회가 새로운 조직을 개설 또는 변경 후 개인정보의 파기를 하지 않고 개설자가 보유 이용할 수 있고, 개설자가 개설 또는 변경한 조직으로 개인정보를 이관하여 이용할 수 있습니다.
								</li>
								<li>학회는 개인정보를 포함한 학회내 데이터베이스의 변환 및 복구, 회원관리업무 등 일부 업무를 위탁할 수 있으며, 위탁한 업무의 수행을 위하여 필요한 최소한의 개인정보를 해당 업체나 기관에 제공할 수 있습니다.</li>
								<li>본 수집 및 활용동의에 미동의하실 경우 사전등록을 하실 수 없습니다.</li>
							</ul>
						</div>
					</div>
					<div class="checkbox-wrap cst type-regi">
						<label class="checkbox-group">
							<input type="checkbox" id="privacy" value="Y">개인정보 취급 방침에 동의합니다.
						</label>
					</div>
				@endif
				<div class="write-wrap">
					<ul>
						@if(!empty($fields['group']))
							<li>
								<div class="form-tit"><strong class="required">*</strong> 구분</div>
								<div class="form-con">
									<div class="radio-wrap cst">
										@foreach($config['group'] as $key => $label)
											<label class="radio-group"><input type="radio" name="group" value="{{ $key }}" {{ data_get($config['price'], ($entry->category ?? '') . '.group') == $key ? 'checked' : '' }}> {{ $label }}</label>
										@endforeach
									</div>
								</div>
							</li>
						@endif
						@if(!empty($fields['member_auth']))
							<li id="auth-row">
								<div class="form-tit"><strong class="required">*</strong> {{ config('app.name') }} 회원인증</div>
								<div class="form-con">
									<div class="help-text text-blue mb-10">{{ config('app.name') }} 홈페이지 아이디 입력 후 인증을 진행 해주세요.</div>
									<div class="form-group has-btn">
										<input type="text" id="member_uid" class="form-item" value="{{ ($entry->certified_yn ?? '') == 'Y' ? $entry->uid : '' }}" {{ ($entry->certified_yn ?? '') == 'Y' ? 'readonly' : '' }}>
										<a href="javascript:void(0);" id="auth-btn" class="btn btn-small color-type5" {{ ($entry->certified_yn ?? '') == 'Y' ? 'style=display:none' : '' }}>회원인증</a>
										<a href="javascript:void(0);" id="auth-state" class="btn btn-small color-type3" {{ ($entry->certified_yn ?? '') == 'Y' ? '' : 'style=display:none' }}>회원 인증 완료</a>
										<a href="javascript:void(0);" id="auth-reset" class="btn btn-small color-type6" {{ ($entry->certified_yn ?? '') == 'Y' ? '' : 'style=display:none' }}>인증 초기화</a>
									</div>
								</div>
							</li>
							<li id="level-row">
								<div class="form-tit">회원 구분</div>
								<div class="form-con" id="member-level">{{ $memberLevel }}</div>
							</li>
							<li id="fee-row">
								<div class="form-tit">{{ $feeYear }}년 연회비 납부 여부</div>
								<div class="form-con">
									<strong id="fee-status" class="{{ ($entry->fee_paid_yn ?? '') == 'Y' ? 'text-blue' : 'text-red' }}">
										@if(($entry->fee_paid_yn ?? '') == 'Y')
											완납
										@elseif(($entry->fee_paid_yn ?? '') == 'N')
											미납
										@endif
									</strong>
								</div>
							</li>
						@endif
						@if(!empty($fields['group']))
							<li id="category-row" @if(data_get($config['price'], ($entry->category ?? '') . '.group') == '') style="display:none" @endif>
								<div class="form-tit">
									<strong class="required">*</strong> 등록 구분
								</div>
								<div class="form-con">
									<div class="radio-wrap cst" id="category-list">
										@foreach($config['price'] as $code => $price)
											<label class="radio-group cat-item" data-group="{{ $price['group'] }}">
												<input type="radio" name="category" value="{{ $code }}" data-pre="{{ $price['pre'] }}" data-unpaid="{{ $price['pre_unpaid'] ?? $price['pre'] }}" data-split="{{ !empty($price['fee_split']) ? 'Y' : 'N' }}" {{ ($entry->category ?? '') == $code ? 'checked' : '' }}>
												<span class="cat-label">{{ $config['category'][$code] ?? $code }}</span>- <span class="cat-price"></span>
											</label>
										@endforeach
									</div>
								</div>
							</li>
						@endif
						<li>
							<div class="form-tit">
								<strong class="required">*</strong> 이름
							</div>
							<div class="form-con">
								<input type="text" id="name_kr" class="form-item" value="{{ $entry->name_kr ?? '' }}">
							</div>
						</li>
						@if(!empty($fields['license']))
							<li>
								<div class="form-tit"><strong class="required">*</strong> 의사면허번호</div>
								<div class="form-con">
									<input type="text" id="license_number" class="form-item w-80p" value="{{ $entry->license_number ?? '' }}" {{ ($entry->license_none ?? '') == 'Y' ? 'disabled' : '' }}>
									<div class="checkbox-wrap cst d-inline ml-10">
										<label class="checkbox-group"><input type="checkbox" id="license_none" {{ ($entry->license_none ?? '') == 'Y' ? 'checked' : '' }}> 해당 없음</label>
									</div>
								</div>
							</li>
						@endif
						@if(!empty($fields['company']))
							<li>
								<div class="form-tit"><strong class="required">*</strong> 소속</div>
								<div class="form-con"><input type="text" id="company" class="form-item" value="{{ $entry->company ?? '' }}"></div>
							</li>
						@endif
						@if(!empty($fields['email']))
							<li>
								<div class="form-tit"><strong class="required">*</strong> 이메일</div>
								<div class="form-con">
									<div class="form-group has-btn">
										<input type="text" id="email" class="form-item" value="{{ $entry->email ?? '' }}">
										<a href="javascript:void(0);" id="email-dup" class="btn btn-small color-type5">중복확인</a>
									</div>
								</div>
							</li>
						@endif
						@if(!empty($fields['phone']))
							<li>
								<div class="form-tit"><strong class="required">*</strong> 휴대폰번호</div>
								<div class="form-con">
									<div class="form-group has-btn">
										<input type="text" id="phone" class="form-item" value="{{ $entry->phone ?? '' }}" maxlength="13" autocomplete="off" phoneHyphen>
										<a href="javascript:void(0);" id="phone-dup" class="btn btn-small color-type5">중복확인</a>
									</div>
								</div>
							</li>
						@endif
						@if(!empty($fields['lunch']))
							<li>
								<div class="form-tit"><strong class="required">*</strong> 점심식사 참석 여부</div>
								<div class="form-con">
									<div class="radio-wrap cst">
										@foreach($config['lunch'] as $key => $label)
											<label class="radio-group"><input type="radio" name="lunch" value="{{ $key }}" {{ ($entry->lunch ?? '') == $key ? 'checked' : '' }}> {{ $label }}</label>
										@endforeach
									</div>
								</div>
							</li>
						@endif
					</ul>
				</div>
				<div class="border-box type-regi">
					<div class="price">
						<span>총 등록비</span> <strong id="total-price">0원</strong>
					</div>
				</div>
				<div class="write-wrap" id="pay-block">
					<ul>
						@if(!empty($fields['payment']))
							<li>
								<div class="form-tit">등록비</div>
								<div class="form-con" id="fee-price">0원</div>
							</li>
							<li>
								<div class="form-tit"><strong class="required">*</strong> 결제 방법</div>
								<div class="form-con">
									<div class="radio-wrap cst">
										@foreach($conference->userPaymentMethods() as $key)
											<label class="radio-group">
												<input type="radio" name="payment_method" value="{{ $key }}" {{ ($entry->payment_method ?? '') == $key ? 'checked' : '' }}> {{ $config['payment_method'][$key] ?? $key }}
											</label>
										@endforeach
									</div>
								</div>
							</li>
							<li class="bank-field">
								<div class="form-tit">
									<strong class="required">*</strong> 입금자 명
								</div>
								<div class="form-con">
									<input type="text" id="depositor" class="form-item" value="{{ $entry->depositor ?? '' }}">
								</div>
							</li>
							<li class="bank-field">
								<div class="form-tit">
									<strong class="required">*</strong> 입금 예정일
								</div>
								<div class="form-con">
									<input type="text" id="deposit_due" class="form-item" value="{{ optional($entry)->deposit_due ? $entry->deposit_due->format('Y-m-d') : '' }}" autocomplete="off" datepicker>
								</div>
							</li>
							<li class="bank-field">
								<div class="form-tit">계좌정보</div>
								<div class="form-con">{{ $config['bank_account'] }}</div>
							</li>
						@endif
					</ul>
				</div>
				<div class="sub-tit-wrap">
					<h3 class="sub-tit">자동화 프로그램 입력 방지</h3>
				</div>
				<div class="write-wrap">
					<ul>
						<li>
							<div class="form-con">
								<p class="text-red help-text mb-10">* 정보 보안을 위해 아래 적힌 문자를 입력하신 후 등록 가능합니다.</p>
								@include('components.captcha')
							</div>
						</li>
					</ul>
				</div>
				<div class="btn-wrap text-center">
					<a href="{{ !empty($lookup) ? route('event.registration.result', ['code' => $conference->code]) : route('event.registration', ['code' => $conference->code]) }}" class="btn btn-type1 color-type6">취소</a>
					@if(!empty($lookup))
						<button type="button" id="reg-update" class="btn btn-type1 color-type3">수정 <span class="icon right">〉</span></button>
					@else
						<button type="button" id="reg-preview" class="btn btn-type1 color-type3">미리보기 <span class="icon right">〉</span></button>
					@endif
				</div>
				<button type="button" id="auth-done" class="hide"></button>
				<button type="button" id="email-dup-ok" class="hide"></button>
				<button type="button" id="phone-dup-ok" class="hide"></button>
			</fieldset>
		</form>
	</div>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/flatpickr/js/flatpickr.min.js') }}"></script>
	<script src="{{ asset('plugins/flatpickr/js/flatpickr-ko.min.js') }}"></script>
	<script>
		const dataUrl = '{{ route('event.registration.data', ['code' => $conference->code]) }}';
		const usePayment = {{ count($conference->userPaymentMethods()) > 0 ? 'true' : 'false' }};
		const code = @json($config['code']);
		const moneyText = (amount) => amount == 0 ? '무료' : amount.toLocaleString() + '원';

		const selectedCategory = () => $('input[name="category"]:checked');

		const currentAmount = () => {
			const input = selectedCategory();
			if (input.length < 1) {
				return 0;
			}
			const feePaid = $('#fee_paid_yn').val() == 'Y';
			if (input.data('split') == 'Y' && !feePaid) {
				return parseInt(input.data('unpaid'), 10) || 0;
			}
			return parseInt(input.data('pre'), 10) || 0;
		};

		const paintPrice = () => {
			const groupOn = $('input[name="group"]').length > 0;
			const group = $('input[name="group"]:checked').val() || '';
			const member = !groupOn || group == '' || group == code.member;
			$('.cat-item').each(function () {
				const show = !groupOn || $(this).data('group') == group;
				$(this).toggle(show);
				if (!show) {
					$(this).find('input').prop('checked', false);
				}
				const input = $(this).find('input');
				const feePaid = $('#fee_paid_yn').val() == 'Y';
				const amount = input.data('split') == 'Y' && !feePaid ? parseInt(input.data('unpaid'), 10) : parseInt(input.data('pre'), 10);
				$(this).find('.cat-price').text(moneyText(amount || 0));
			});
			const amount = currentAmount();
			$('#category-row').toggle(!groupOn || group != '');
			$('#total-price').text(moneyText(amount));
			$('#fee-price').text(moneyText(amount));
			const free = amount == 0;
			$('#pay-block').toggle(!free && usePayment);
			$('.bank-field').toggle(!free && $('input[name="payment_method"]:checked').val() == code.bank);
			$('#auth-row, #level-row, #fee-row').toggle(member);
		};

		$(function () {
			paintPrice();
		});

		$(document).on('change', 'input[name="group"], input[name="category"], input[name="payment_method"]', paintPrice);
		$(document).on('change', '#license_none', function () {
			$('#license_number').prop('disabled', $(this).prop('checked'));
			if ($(this).prop('checked')) {
				$('#license_number').val('');
			}
		});
		$(document).on('input', '#email', function () { $('#cert_email').val('N'); });
		$(document).on('input', '#phone', function () { $('#cert_phone').val('N'); });

		$(document).on('click', '#auth-btn', function (e) {
			e.preventDefault();
			callAjax(dataUrl, { case: 'auth', uid: $('#member_uid').val() });
		});
		$(document).on('click', '#auth-done', function () {
			$('#auth-btn').hide();
			$('#auth-state, #auth-reset').show();
			$('#fee-status').toggleClass('text-blue', $('#fee_paid_yn').val() == 'Y').toggleClass('text-red', $('#fee_paid_yn').val() != 'Y');
			$('#cert_email, #cert_phone').val('N');
			paintPrice();
		});
		$(document).on('click', '#auth-reset', function (e) {
			e.preventDefault();
			if (!confirm('회원 인증이 초기화 됩니다.')) {
				return;
			}
			$('#member_uid').val('').prop('readonly', false);
			$('#certified_yn, #user_sid, #fee_paid_yn').val('');
			$('#certified_yn').val('N');
			$('#member-level, #fee-status').text('');
			$('#fee-status').removeClass('text-blue text-red');
			$('#auth-state, #auth-reset').hide();
			$('#auth-btn').show();
			paintPrice();
		});
		$(document).on('click', '#email-dup', function (e) {
			e.preventDefault();
			callAjax(dataUrl, { case: 'dup-email', email: $('#email').val(), entry: $('#entry').val() });
		});
		$(document).on('click', '#phone-dup', function (e) {
			e.preventDefault();
			callAjax(dataUrl, { case: 'dup-phone', phone: $('#phone').val(), entry: $('#entry').val() });
		});
		$(document).on('click', '#email-dup-ok', function () { $('#cert_email').val('Y'); });
		$(document).on('click', '#phone-dup-ok', function () { $('#cert_phone').val('Y'); });

		$(document).on('click', '#reg-preview, #reg-update', function () {
			callAjax(dataUrl, {
				case: $(this).attr('id') == 'reg-update' ? 'update' : 'preview',
				entry: $('#entry').val(),
				privacy: $('#privacy').prop('checked') ? 'Y' : '',
				group: $('input[name="group"]:checked').val() || '',
				uid: $('#member_uid').val(),
				user_sid: $('#user_sid').val(),
				certified_yn: $('#certified_yn').val(),
				fee_paid_yn: $('#fee_paid_yn').val(),
				category: $('input[name="category"]:checked').val() || '',
				name_kr: $('#name_kr').val(),
				license_number: $('#license_number').val(),
				license_none: $('#license_none').prop('checked') ? 'Y' : 'N',
				company: $('#company').val(),
				email: $('#email').val(),
				cert_email: $('#cert_email').val(),
				phone: $('#phone').val(),
				cert_phone: $('#cert_phone').val(),
				lunch: $('input[name="lunch"]:checked').val() || '',
				payment_method: $('input[name="payment_method"]:checked').val() || '',
				depositor: $('#depositor').val(),
				deposit_due: $('#deposit_due').val(),
				captcha_input: $('#captcha_input').val()
			});
		});
	</script>
@endsection
