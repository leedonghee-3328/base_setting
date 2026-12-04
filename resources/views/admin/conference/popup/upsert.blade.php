@extends('admin.layouts.popup-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets_admin/css/admin.css') }}?v={{ config('site.app.asset_version') }}">
	<style>
		.conference-note { color: #c62828; font-weight: 700; line-height: 1.5; margin-top: 6px; }
		.conference-check { display: block; }
		.conference-dates { display: flex; flex-wrap: nowrap; align-items: center; gap: 8px; }
		.conference-check + .conference-dates { margin-top: 8px; }
		.write-wrap .form-item.conference-range {
			width: 220px !important;
			max-width: 220px;
			display: inline-block;
			vertical-align: middle;
			box-sizing: border-box;
		}
		.write-wrap .form-item.conference-range:disabled {
			background-color: #e9edf3;
			color: #8a8a8a;
			opacity: 1;
		}
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ empty(optional($conference)->sid) ? '학술대회 등록' : '학술대회 수정' }}</h3>
	</div>

	<div class="write-wrap">
		<ul>
			<li>
				<div class="form-tit"><strong class="required">*</strong> 행사코드</div>
				<div class="form-con">
					<input type="text" id="conference-code" class="form-item" maxlength="20" value="{{ $suggestCode }}">
				</div>
			</li>
			<li>
				<div class="form-tit"><strong class="required">*</strong> 행사명</div>
				<div class="form-con">
					<input type="text" id="conference-name" class="form-item" maxlength="200" value="{{ optional($conference)->name }}">
				</div>
			</li>
			<li>
				<div class="form-tit">행사기간</div>
				<div class="form-con">
					<input type="text" datetimepicker id="event-start" class="form-item conference-range" value="{{ optional(optional($conference)->event_start)->format('Y-m-d H:i:s') }}">
					~
					<input type="text" datetimepicker id="event-end" class="form-item conference-range" value="{{ optional(optional($conference)->event_end)->format('Y-m-d H:i:s') }}">
				</div>
			</li>
			<li>
				<div class="form-tit">장소</div>
				<div class="form-con">
					<input type="text" id="conference-place" class="form-item" maxlength="200" value="{{ optional($conference)->place }}">
				</div>
			</li>
			<li>
				<div class="form-tit">사전등록기간</div>
				<div class="form-con">
					<div class="conference-dates">
						<input type="text" datetimepicker id="reg-start" class="form-item conference-range" value="{{ optional(optional($conference)->reg_start)->format('Y-m-d H:i:s') }}">
						~
						<input type="text" datetimepicker id="reg-end" class="form-item conference-range" value="{{ optional(optional($conference)->reg_end)->format('Y-m-d H:i:s') }}">
					</div>
				</div>
			</li>
			<li>
				<div class="form-tit">사전등록 유예기간</div>
				<div class="form-con">
					<label class="conference-check">
						<input type="checkbox" id="reg-grace-yn" value="Y" {{ (optional($conference)->reg_grace_yn ?? 'N') == 'Y' ? 'checked' : '' }}> 유예기간 사용
					</label>
					<div class="conference-dates">
						<input type="text" datetimepicker id="reg-grace-start" class="form-item conference-range" value="{{ optional(optional($conference)->reg_grace_start)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->reg_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
						~
						<input type="text" datetimepicker id="reg-grace-end" class="form-item conference-range" value="{{ optional(optional($conference)->reg_grace_end)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->reg_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
					</div>
					<p class="conference-note">체크 시 결제 상태 &gt; 미입금 상태인 등록자만 등록 가능한 날짜 설정<br>(입금완료 사용자 or 신규 등록 불가)</p>
				</div>
			</li>
			<li>
				<div class="form-tit">초록접수 기간</div>
				<div class="form-con">
					<label class="conference-check">
						<input type="checkbox" id="abs-yn" value="Y" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? 'checked' : '' }}> 초록접수 사용
					</label>
					<div class="conference-dates">
						<input type="text" datetimepicker id="abs-start" class="form-item conference-range js-abs" value="{{ optional(optional($conference)->abs_start)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
						~
						<input type="text" datetimepicker id="abs-end" class="form-item conference-range js-abs" value="{{ optional(optional($conference)->abs_end)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
					</div>
				</div>
			</li>
			<li>
				<div class="form-tit">초록접수 유예기간</div>
				<div class="form-con">
					<label class="conference-check">
						<input type="checkbox" id="abs-grace-yn" value="Y" {{ (optional($conference)->abs_grace_yn ?? 'N') == 'Y' ? 'checked' : '' }} {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? '' : 'disabled' }}> 유예기간 사용
					</label>
					<div class="conference-dates">
						<input type="text" datetimepicker id="abs-grace-start" class="form-item conference-range js-abs-grace" value="{{ optional(optional($conference)->abs_grace_start)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' && (optional($conference)->abs_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
						~
						<input type="text" datetimepicker id="abs-grace-end" class="form-item conference-range js-abs-grace" value="{{ optional(optional($conference)->abs_grace_end)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' && (optional($conference)->abs_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
					</div>
					<p class="conference-note">체크 시 작성중인 초록만 접수 가능한 날짜 설정<br>(제출완료 수정 or 신규 접수 불가)</p>
				</div>
			</li>
			@if(!empty($fieldEditor))
				<li>
					<div class="form-tit">사전등록 항목</div>
					<div class="form-con">
						@foreach($registrationFieldLabels as $key => $label)
							@if($key == 'payment')
								@continue
							@endif
							<div style="margin-bottom: 8px;">
								<span style="display: inline-block; width: 110px;">{{ $label }}</span>
								<label style="margin-right: 12px;">
									<input type="radio" class="js-reg-field" name="reg_field_{{ $key }}" data-key="{{ $key }}" value="Y" {{ !empty($registrationFields[$key]) ? 'checked' : '' }}> 사용
								</label>
								<label>
									<input type="radio" class="js-reg-field" name="reg_field_{{ $key }}" data-key="{{ $key }}" value="N" {{ empty($registrationFields[$key]) ? 'checked' : '' }}> 미사용
								</label>
							</div>
						@endforeach
						<div>
							<span style="display: inline-block; width: 110px;">결제</span>
							@foreach($paymentMethodLabels as $key => $label)
								<label style="margin-right: 12px;">
									<input type="checkbox" class="js-pay-method" value="{{ $key }}" {{ in_array($key, $userPaymentMethods, true) ? 'checked' : '' }}> {{ $label }}
								</label>
							@endforeach
						</div>
						<p class="conference-note">사용을 고른 항목만 사용자 화면에 나옵니다. 결제는 체크한 수단이 라디오 버튼으로 나옵니다.</p>
					</div>
				</li>
			@endif
			<li>
				<div class="form-tit">등록페이지 접근 권한</div>
				<div class="form-con">
					<label>
						<input type="checkbox" id="admin-only" value="Y" {{ (optional($conference)->admin_only ?? 'N') == 'Y' ? 'checked' : '' }}> 관리자만 접근
					</label>
					<p class="conference-note">체크 시 사전등록/초록접수 페이지에 관리자만 접근 가능합니다. (접수기간과 무관)</p>
				</div>
			</li>
		</ul>
	</div>

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<button type="button" class="btn btn-type1 color-type1" id="conference-save">{{ empty(optional($conference)->sid) ? '등록' : '수정' }}</button>
		<button type="button" class="btn btn-type1 color-type3" id="conference-cancel">취소</button>
	</div>
@endsection

@section('addScript')
	<script>
		const toggleBox = function (checked, selector) {
			$(selector).each(function () {
				$(this).prop('disabled', !checked);
				if (this._flatpickr) {
					this._flatpickr.set('clickOpens', !!checked);
					if (this._flatpickr.altInput) {
						this._flatpickr.altInput.disabled = !checked;
					}
					if (!checked) {
						this._flatpickr.clear();
					}
				}
			});
		};

		const pickerOf = function (selector) {
			const input = $(selector).get(0);
			return input && input._flatpickr ? input._flatpickr : null;
		};

		const linkRange = function (startSel, endSel) {
			const startPick = pickerOf(startSel);
			const endPick = pickerOf(endSel);
			if (!startPick || !endPick) {
				return;
			}

			const applyMin = function () {
				const startDate = startPick.selectedDates[0] || null;
				endPick.set('minDate', startDate);
				const endDate = endPick.selectedDates[0] || null;
				if (startDate && endDate && endDate.getTime() < startDate.getTime()) {
					endPick.clear();
				}
			};

			startPick.set('onChange', applyMin);
			applyMin();
		};

		const syncAbsDates = function () {
			const absOn = $('#abs-yn').prop('checked');
			toggleBox(absOn, '.js-abs, #abs-grace-yn');
			if (!absOn) {
				$('#abs-grace-yn').prop('checked', false);
			}
			toggleBox(absOn && $('#abs-grace-yn').prop('checked'), '.js-abs-grace');
		};

		$('#reg-grace-yn').on('change', function () {
			toggleBox($(this).prop('checked'), '#reg-grace-start, #reg-grace-end');
		});

		$('#abs-yn').on('change', syncAbsDates);

		$('#abs-grace-yn').on('change', function () {
			toggleBox($(this).prop('checked') && $('#abs-yn').prop('checked'), '.js-abs-grace');
		});

		$(function () {
			toggleBox($('#reg-grace-yn').prop('checked'), '#reg-grace-start, #reg-grace-end');
			syncAbsDates();
			linkRange('#event-start', '#event-end');
			linkRange('#reg-start', '#reg-end');
			linkRange('#reg-grace-start', '#reg-grace-end');
			linkRange('#abs-start', '#abs-end');
			linkRange('#abs-grace-start', '#abs-grace-end');
		});

		$('#conference-cancel').on('click', function () {
			alert('팝업을 닫을 경우 입력 중이던 정보가 모두 초기화 됩니다.');
			window.close();
		});

		$('#conference-save').on('click', function () {
			const code = $.trim($('#conference-code').val());
			const name = $.trim($('#conference-name').val());

			if (code == '') {
				alert('행사코드를 입력해주세요.');
				$('#conference-code').focus();
				return;
			}

			if (name == '') {
				alert('행사명을 입력해주세요.');
				$('#conference-name').focus();
				return;
			}

			const value = function (selector) {
				const $input = $(selector);
				if ($input.prop('disabled')) {
					return '';
				}
				return $.trim($input.val()).replace(/^(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:)(\d)$/, function (all, head, sec) {
					return head + '0' + sec;
				});
			};

			const focusDate = function (selector) {
				const input = $(selector).get(0);
				const target = input && input._flatpickr && input._flatpickr.altInput ? input._flatpickr.altInput : input;
				if (target) {
					target.focus();
				}
			};

			const dateOk = function (text) {
				if (!/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/.test(text)) {
					return false;
				}
				return !isNaN(new Date(text.replace(' ', 'T')).getTime());
			};

			const checkRange = function (startSel, endSel, label) {
				const start = value(startSel);
				const end = value(endSel);
				if (start == '' && end == '') {
					return true;
				}
				if (start != '' && !dateOk(start)) {
					alert(label + ' 시작일을 확인해주세요.');
					focusDate(startSel);
					return false;
				}
				if (end != '' && !dateOk(end)) {
					alert(label + ' 종료일을 확인해주세요.');
					focusDate(endSel);
					return false;
				}
				if (dateOk(start) && dateOk(end) && start > end) {
					alert(label + ' 종료일은 시작일 이후여야 합니다.');
					focusDate(endSel);
					return false;
				}
				return true;
			};

			const checkGrace = function (checked, startSel, endSel, label) {
				if (!checked) {
					return true;
				}
				const start = value(startSel);
				const end = value(endSel);
				if (!dateOk(start)) {
					alert(label + ' 시작일을 입력해주세요.');
					focusDate(startSel);
					return false;
				}
				if (!dateOk(end)) {
					alert(label + ' 종료일을 입력해주세요.');
					focusDate(endSel);
					return false;
				}
				if (start > end) {
					alert(label + ' 종료일은 시작일 이후여야 합니다.');
					focusDate(endSel);
					return false;
				}
				return true;
			};

			if (!checkRange('#event-start', '#event-end', '행사기간')) {
				return;
			}
			if (!checkRange('#reg-start', '#reg-end', '사전등록기간')) {
				return;
			}
			if (!checkRange('#abs-start', '#abs-end', '초록접수 기간')) {
				return;
			}
			if (!checkGrace($('#reg-grace-yn').prop('checked'), '#reg-grace-start', '#reg-grace-end', '사전등록 유예기간')) {
				return;
			}
			if (!checkGrace($('#abs-grace-yn').prop('checked'), '#abs-grace-start', '#abs-grace-end', '초록접수 유예기간')) {
				return;
			}

			const payload = {
				case: 'save',
				sid: '{{ optional($conference)->sid }}',
				code: code,
				name: name,
				event_start: value('#event-start'),
				event_end: value('#event-end'),
				place: $.trim($('#conference-place').val()),
				reg_start: value('#reg-start'),
				reg_end: value('#reg-end'),
				reg_grace_yn: $('#reg-grace-yn').prop('checked') ? 'Y' : 'N',
				reg_grace_start: value('#reg-grace-start'),
				reg_grace_end: value('#reg-grace-end'),
				abs_yn: $('#abs-yn').prop('checked') ? 'Y' : 'N',
				abs_start: value('#abs-start'),
				abs_end: value('#abs-end'),
				abs_grace_yn: $('#abs-grace-yn').prop('checked') ? 'Y' : 'N',
				abs_grace_start: value('#abs-grace-start'),
				abs_grace_end: value('#abs-grace-end'),
				admin_only: $('#admin-only').prop('checked') ? 'Y' : 'N'
			};
			if ($('.js-reg-field').length > 0) {
				payload.registration_fields = { payment_methods: {} };
				$('.js-reg-field:checked').each(function () {
					payload.registration_fields[$(this).data('key')] = $(this).val();
				});
				$('.js-pay-method').each(function () {
					payload.registration_fields.payment_methods[$(this).val()] = $(this).prop('checked') ? 'Y' : 'N';
				});
			}
			callAjax('{{ route('conference.data') }}', payload);
		});
	</script>
@endsection
