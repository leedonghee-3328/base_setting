@extends('admin.layouts.popup-layout')

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ empty(optional($entry)->sid) ? '사전등록 임의 등록' : '사전등록 수정' }}</h3>
	</div>

	<div class="write-wrap">
		<ul>
			@if(!empty($registrationFields['group']))
			<li>
				<div class="form-tit"><strong class="required">*</strong> 구분</div>
				<div class="form-con">
					@foreach($conferenceConfig['group'] as $key => $label)
						<label style="margin-right: 16px;">
							<input type="radio" name="group" value="{{ $key }}" {{ data_get($conferenceConfig['price'], (optional($entry)->category ?? '') . '.group') == $key ? 'checked' : '' }}> {{ $label }}
						</label>
					@endforeach
				</div>
			</li>
			@endif
			@if(!empty($registrationFields['group']))
			<li id="category-row">
				<div class="form-tit"><strong class="required">*</strong> 등록 구분</div>
				<div class="form-con" id="category-list">
					@foreach($prices as $price)
						<label class="js-cat" data-group="{{ $price['group'] }}" style="display: block; margin-bottom: 6px;">
							<input type="radio" name="category" value="{{ $price['code'] }}" {{ (optional($entry)->category ?? '') == $price['code'] ? 'checked' : '' }}>
							{{ $price['label'] }}
						</label>
					@endforeach
				</div>
			</li>
			<li id="fee-row">
				<div class="form-tit">연회비 납부</div>
				<div class="form-con">
					<label style="margin-right: 16px;"><input type="radio" name="fee_paid_yn" value="Y" {{ (optional($entry)->fee_paid_yn ?? '') == 'Y' ? 'checked' : '' }}> 완납</label>
					<label><input type="radio" name="fee_paid_yn" value="N" {{ (optional($entry)->fee_paid_yn ?? 'N') != 'Y' ? 'checked' : '' }}> 미납</label>
				</div>
			</li>
			@endif
			@if(!empty($registrationFields['member_auth']))
				<li id="uid-row">
					<div class="form-tit"><strong class="required">*</strong> 회원 아이디</div>
					<div class="form-con">
						<div style="display: flex; gap: 8px; align-items: center;">
							<input type="text" id="uid" class="form-item" style="flex: 1; width: auto;" value="{{ optional($entry)->uid }}">
							<button type="button" id="uid-dup" class="btn btn-small color-type5" style="flex: 0 0 auto;">중복확인</button>
							<button type="button" id="uid-dup-ok" style="display: none;"></button>
						</div>
					</div>
				</li>
			@endif
			<li>
				<div class="form-tit"><strong class="required">*</strong> 이름</div>
				<div class="form-con"><input type="text" id="name_kr" class="form-item" value="{{ optional($entry)->name_kr }}"></div>
			</li>
			@if(!empty($registrationFields['license']))
				<li>
					<div class="form-tit"><strong class="required">*</strong> 의사면허번호</div>
					<div class="form-con">
						<input type="text" id="license_number" class="form-item" value="{{ optional($entry)->license_number }}" {{ (optional($entry)->license_none ?? '') == 'Y' ? 'disabled' : '' }}>
						<label style="margin-left: 10px;">
							<input type="checkbox" id="license_none" {{ (optional($entry)->license_none ?? '') == 'Y' ? 'checked' : '' }}> 해당 없음
						</label>
					</div>
				</li>
			@endif
			@if(!empty($registrationFields['company']))
				<li>
					<div class="form-tit"><strong class="required">*</strong> 소속</div>
					<div class="form-con"><input type="text" id="company" class="form-item" value="{{ optional($entry)->company }}"></div>
				</li>
			@endif
			@if(!empty($registrationFields['email']))
				<li>
					<div class="form-tit"><strong class="required">*</strong> 이메일</div>
					<div class="form-con"><input type="text" id="email" class="form-item" value="{{ optional($entry)->email }}"></div>
				</li>
			@endif
			@if(!empty($registrationFields['phone']))
				<li>
					<div class="form-tit"><strong class="required">*</strong> 휴대폰번호</div>
					<div class="form-con"><input type="text" id="phone" class="form-item" maxlength="13" phoneHyphen value="{{ optional($entry)->phone }}"></div>
				</li>
			@endif
			@if(!empty($registrationFields['lunch']))
				<li>
					<div class="form-tit"><strong class="required">*</strong> 점심식사 참석 여부</div>
					<div class="form-con">
						@foreach($conferenceConfig['lunch'] as $key => $label)
							<label style="margin-right: 16px;">
								<input type="radio" name="lunch" value="{{ $key }}" {{ (optional($entry)->lunch ?? '') == $key ? 'checked' : '' }}> {{ $label }}
							</label>
						@endforeach
					</div>
				</li>
			@endif
			<li id="pay-row">
				<div class="form-tit"><strong class="required">*</strong> 결제수단</div>
				<div class="form-con">
					@foreach($conferenceConfig['payment_method'] as $key => $label)
						<label style="margin-right: 16px;">
							<input type="radio" name="payment_method" value="{{ $key }}" {{ (optional($entry)->payment_method ?? '') == $key ? 'checked' : '' }}> {{ $label }}
						</label>
					@endforeach
				</div>
			</li>
			<li class="js-bank">
				<div class="form-tit"><strong class="required">*</strong> 입금자명</div>
				<div class="form-con"><input type="text" id="depositor" class="form-item" value="{{ optional($entry)->depositor }}"></div>
			</li>
			<li class="js-bank">
				<div class="form-tit"><strong class="required">*</strong> 송금 예정일</div>
				<div class="form-con"><input type="text" id="deposit_due" class="form-item" value="{{ optional(optional($entry)->deposit_due)->format('Y-m-d') }}"></div>
			</li>
			<li id="status-row">
				<div class="form-tit"><strong class="required">*</strong> 결제상태</div>
				<div class="form-con">
					<select id="payment_status" class="form-item">
						@foreach($conferenceConfig['payment_status'] as $key => $label)
							<option value="{{ $key }}" {{ (optional($entry)->payment_status ?? $conferenceConfig['code']['unpaid']) == $key ? 'selected' : '' }}>{{ $label }}</option>
						@endforeach
					</select>
				</div>
			</li>
			<li>
				<div class="form-tit"><strong class="required">*</strong> 금액</div>
				<div class="form-con">
					<input type="text" id="amount" class="form-item" inputmode="numeric" readonly value="{{ optional($entry)->sid ? (int) $entry->amount : '' }}">
				</div>
			</li>
		</ul>
	</div>

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<button type="button" class="btn btn-type1 color-type1" id="reg-save">{{ empty(optional($entry)->sid) ? '등록' : '수정' }}</button>
		<button type="button" class="btn btn-type1 color-type3" id="reg-cancel">취소</button>
	</div>
@endsection

@section('addScript')
	<script>
		const prices = @json($prices);
		const payCode = @json($conferenceConfig['code']);

		const selectedPrice = () => {
			const code = $('input[name="category"]:checked').val() || '';
			return prices.find((row) => row.code == code) || null;
		};

		const suggestAmount = () => {
			const price = selectedPrice();
			if (!price) {
				return 0;
			}
			if (price.split && $('input[name="fee_paid_yn"]:checked').val() != 'Y') {
				return price.unpaid;
			}
			return price.pre;
		};

		const paintForm = () => {
			const group = $('input[name="group"]:checked').val() || '';
			const groupOn = $('input[name="group"]').length > 0;
			$('.js-cat').each(function () {
				const show = !groupOn || $(this).data('group') == group;
				$(this).toggle(show);
				if (!show) {
					$(this).find('input').prop('checked', false);
				}
			});
			const price = selectedPrice();
			const method = $('input[name="payment_method"]:checked').val() || '';
			const free = method == payCode.free;
			$('#fee-row').toggle(!!(price && price.split));
			$('#uid-row').toggle(group == payCode.member);
			$('.js-bank').toggle(!free && method == payCode.bank);
			$('#payment_status').prop('disabled', free);
			if (free) {
				$('#amount').val('0');
				$('#payment_status').val(payCode.free);
			} else if ($('#payment_status').val() == payCode.free) {
				$('#payment_status').val($('#payment_status').data('keep') || payCode.unpaid);
			}
		};

		if (window.flatpickr) {
			flatpickr('#deposit_due', {
				locale: 'ko',
				dateFormat: 'Y-m-d'
			});
		}

		$(function () {
			const status = $('#payment_status').val();
			$('#payment_status').data('keep', status == payCode.free ? payCode.unpaid : status);
			if ($('#amount').val() == '' && $('input[name="payment_method"]:checked').val() != payCode.free) {
				$('#amount').val(String(suggestAmount()));
			}
			paintForm();
		});

		$(document).on('change', '#payment_status', function () {
			if ($(this).val() != payCode.free) {
				$(this).data('keep', $(this).val());
			}
		});

		$(document).on('change', 'input[name="group"], input[name="category"], input[name="fee_paid_yn"]', function () {
			if ($('input[name="payment_method"]:checked').val() != payCode.free) {
				$('#amount').val(String(suggestAmount()));
			}
			paintForm();
		});
		$(document).on('change', 'input[name="payment_method"]', function () {
			if ($(this).val() == payCode.free) {
				$('#amount').val('0');
			} else if ($('#amount').val() == '' || $('#amount').val() == '0') {
				$('#amount').val(String(suggestAmount()));
			}
			paintForm();
		});
		$(document).on('change', '#license_none', function () {
			$('#license_number').prop('disabled', $(this).prop('checked'));
			if ($(this).prop('checked')) {
				$('#license_number').val('');
			}
		});

		$('#reg-cancel').on('click', function () {
			alert('팝업을 닫을 경우 입력 중이던 정보가 모두 초기화 됩니다.');
			window.close();
		});

		$(document).on('input', '#uid', function () {
			if ($.trim($(this).val()) != $(this).data('checked')) {
				$(this).removeData('checked');
			}
		});

		$(document).on('click', '#uid-dup-ok', function () {
			$('#uid').data('checked', $.trim($('#uid').val()));
		});

		$(document).on('click', '#uid-dup', function () {
			callAjax('{{ route('conference.data') }}', {
				case: 'entry-uid',
				sid: '{{ $conference->sid }}',
				entry: '{{ optional($entry)->sid }}',
				uid: $('#uid').val()
			});
		});

		const blockField = (message, focus) => {
			alert(message);
			const node = $(focus).get(0);
			if (node) {
				node.focus();
			}
		};

		const saveEntry = (group, method) => {
			callAjax('{{ route('conference.data') }}', {
				case: 'entry-save',
				sid: '{{ $conference->sid }}',
				entry: '{{ optional($entry)->sid }}',
				group: group,
				category: $('input[name="category"]:checked').val() || '',
				fee_paid_yn: $('input[name="fee_paid_yn"]:checked').val() || '',
				uid: $('#uid').val(),
				uid_checked: $.trim($('#uid').val()) != '' && $.trim($('#uid').val()) == $('#uid').data('checked') ? 'Y' : 'N',
				name_kr: $('#name_kr').val(),
				license_number: $('#license_number').val(),
				license_none: $('#license_none').prop('checked') ? 'Y' : 'N',
				company: $('#company').val(),
				email: $('#email').val(),
				phone: $('#phone').val(),
				lunch: $('input[name="lunch"]:checked').val() || '',
				payment_method: method,
				amount: method == payCode.free ? '0' : $('#amount').val(),
				depositor: $('#depositor').val(),
				deposit_due: $('#deposit_due').val(),
				payment_status: $('#payment_status').val()
			});
		};

		const checkAfterUid = (group, method) => {
			if ($.trim($('#name_kr').val()) == '') {
				blockField('이름을 입력해주세요.', '#name_kr');
				return;
			}
			if ($('#license_number').length > 0 && !$('#license_none').prop('checked') && $.trim($('#license_number').val()) == '') {
				blockField('의사면허번호를 입력해주세요.', '#license_number');
				return;
			}
			if ($('#company').length > 0 && $.trim($('#company').val()) == '') {
				blockField('소속을 입력해주세요.', '#company');
				return;
			}
			if ($('#email').length > 0 && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim($('#email').val()))) {
				blockField('이메일을 확인해주세요.', '#email');
				return;
			}
			if ($('#phone').length > 0 && !/^[0-9]{2,4}-[0-9]{3,4}-[0-9]{4}$/.test($.trim($('#phone').val()))) {
				blockField('휴대폰 번호를 확인해주세요.', '#phone');
				return;
			}
			if ($('input[name="lunch"]').length > 0 && !$('input[name="lunch"]:checked').length) {
				blockField('점심식사 참석 여부를 선택해주세요.', 'input[name="lunch"]');
				return;
			}
			if (method == '') {
				blockField('결제 방법을 선택해주세요.', 'input[name="payment_method"]');
				return;
			}
			if (method == payCode.bank && $.trim($('#depositor').val()) == '') {
				blockField('입금자명을 입력해주세요.', '#depositor');
				return;
			}
			if (method == payCode.bank && !/^\d{4}-\d{2}-\d{2}$/.test($.trim($('#deposit_due').val()))) {
				blockField('입금 예정일을 입력해주세요.', '#deposit_due');
				return;
			}
			if (method != payCode.free && ($('#payment_status').val() || '') == '') {
				blockField('결제상태를 선택해주세요.', '#payment_status');
				return;
			}
			saveEntry(group, method);
		};

		$('#reg-save').on('click', function () {
			const method = $('input[name="payment_method"]:checked').val() || '';
			const group = $('input[name="group"]:checked').val() || '';
			if ($('input[name="group"]').length > 0 && group == '') {
				blockField('구분을 선택해주세요.', 'input[name="group"]');
				return;
			}
			if ($('input[name="category"]').length > 0 && !$('input[name="category"]:visible:checked').length) {
				blockField('등록 구분을 선택해주세요.', 'input[name="category"]:visible');
				return;
			}
			if ($('#uid-row').is(':visible')) {
				if ($.trim($('#uid').val()) == '') {
					blockField('회원 아이디를 입력해주세요.', '#uid');
					return;
				}
				if ($.trim($('#uid').val()) != $('#uid').data('checked')) {
					blockField('회원 아이디 중복확인을 해주세요.', '#uid');
					return;
				}
			}
			checkAfterUid(group, method);
		});
	</script>
@endsection
