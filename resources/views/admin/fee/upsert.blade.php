@extends('admin.layouts.popup-layout')

@section('addStyle')
	<style>
		.description-div {
			margin-bottom: 15px;
			font-size: 1.5rem;
			font-weight: 700;
		}
	</style>
	<link type="text/css" rel="stylesheet" href="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/css/jquery.plupload.queue.css') }}" />
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">회비 {{ empty($fee->sid) ? '등록' : '수정' }}</h3>
	</div>

	<form id="fee-frm" method="post" data-sid="{{ $fee->sid ?? 0 }}" data-case="fee-{{ empty($fee->sid) ? 'create' : 'update' }}">
		@php
			$member = null;
			if (!empty($user) && !empty($user->sid)) {
				$member = $user;
			} elseif (!empty($fee->user) && !empty($fee->user->sid)) {
				$member = $fee->user;
			}
			$memberLocked = !empty($fee->sid) || (!empty($user) && !empty($user->sid));
			$payMethod = $fee->payment_method ?? '';
			$payStatus = $fee->payment_status ?? '';
			$showBank = $payMethod == 'B';
			$showPaid = $payMethod != 'F' && $payStatus == 'Y';
		@endphp
		<input type="hidden" name="user_sid" id="user_sid" value="{{ optional($member)->sid ?? '' }}">
		<input type="hidden" name="level" id="level" value="{{ optional($member)->level ?? '' }}">
		<fieldset>
			<div class="write-wrap">
				<ul>
					@if(!$memberLocked)
						<li>
							<div class="form-tit"><strong class="required">*</strong> 회원 검색</div>
							<div class="form-con">
								<a href="{{ route('member.popup.search') }}" class="btn btn-small color-type2 call-popup" data-width="1200" data-height="700" data-name="user-search">검색</a>
							</div>
						</li>
					@endif
					<li class="member-info" @if(empty(optional($member)->sid)) style="display: none;" @endif>
						<div class="form-tit">아이디</div>
						<div class="form-con">
							<span id="id_span">{{ optional($member)->uid ?? '' }}</span>
						</div>
					</li>
					<li class="member-info" @if(empty(optional($member)->sid)) style="display: none;" @endif>
						<div class="form-tit">성명</div>
						<div class="form-con">
							<span id="name_span">{{ optional($member)->name_kr ?? '' }}</span>
						</div>
					</li>
					<li>
						<div class="form-tit"><strong class="required">*</strong> 년도</div>
						<div class="form-con">
							<select name="year" id="year" class="form-item">
								<option value="">선택</option>
								@foreach(array_reverse($feeConfig['year'], true) as $key => $val)
									@if($key > date('Y') && ($fee->year ?? '') != $key)
										@continue
									@endif
									<option value="{{ $key }}" {{ ($fee->year ?? now()->format('Y')) == $key ? 'selected' : '' }}>{{ $val }}</option>
								@endforeach
							</select>
						</div>
					</li>

					<li>
						<div class="form-tit"><strong class="required">*</strong> 회비</div>
						<div class="form-con">
							<input type="text" name="price" id="price" class="form-item" value="{{ $fee->price ?? '' }}" inputmode="numeric">
						</div>
					</li>

					<li>
						<div class="form-tit"><strong class="required">*</strong> 구분</div>
						<div class="form-con">
							<div class="radio-wrap cst">
								@foreach($feeConfig['category'] as $key => $val)
									<label class="radio-group" for="category_{{ $key }}">
										<input type="radio" name="category" id="category_{{ $key }}" value="{{ $key }}" {{ ($fee->category ?? '') == $key ? 'checked' : '' }} {{ ((optional($member)->level ?? '') == 'B' && $key == 'C') ? 'disabled' : '' }}>
										{{ $val }}
									</label>
								@endforeach
							</div>
						</div>
					</li>

					<li>
						<div class="form-tit"><strong class="required">*</strong> 결제 방법</div>
						<div class="form-con">
							<select name="payment_method" id="payment_method" class="form-item">
								<option value="">선택</option>
								@foreach($feeConfig['payment_method'] as $key => $val)
									<option value="{{ $key }}" {{ ($fee->payment_method ?? '') == $key ? 'selected' : '' }}>{{ $key == 'B' ? '무통장' : $val }}</option>
								@endforeach
							</select>
						</div>
					</li>
					<li>
						<div class="form-tit"><strong class="required">*</strong> 결제 상태</div>
						<div class="form-con">
							<select name="payment_status" id="payment_status" class="form-item">
								<option value="">선택</option>
								@foreach($feeConfig['payment_status'] as $key => $val)
									<option value="{{ $key }}" {{ ($fee->payment_status ?? '') == $key ? 'selected' : '' }}>{{ $key == 'Y' ? '결제 완료' : $val }}</option>
								@endforeach
							</select>
						</div>
					</li>
					<li class="bank_li" @if(!$showBank) style="display: none;" @endif>
						<div class="form-tit"><strong class="required">*</strong> 입금자명</div>
						<div class="form-con">
							<input type="text" name="depositor" id="depositor" class="form-item" value="{{ $fee->depositor ?? '' }}" >
						</div>
					</li>
					<li class="bank_li" @if(!$showBank) style="display: none;" @endif>
						<div class="form-tit"><strong class="required">*</strong> 입금 예정일</div>
						<div class="form-con">
							<input type="text" name="deposit_date" id="deposit_date" class="form-item" value="{{ isValidTimestamp($fee->deposit_date ?? null) ? \Carbon\Carbon::parse($fee->deposit_date)->format('Y-m-d') : '' }}" readonly datepicker>
						</div>
					</li>
					<li class="paid_li" @if(!$showPaid) style="display: none;" @endif>
						<div class="form-tit"><strong class="required">*</strong> 결제 완료일</div>
						<div class="form-con">
							<input type="text" name="payment_date" id="payment_date" class="form-item" value="{{ isValidTimestamp($fee->payment_date ?? null) ? \Carbon\Carbon::parse($fee->payment_date)->format('Y-m-d') : '' }}" readonly datepicker>
						</div>
					</li>

					<li>
						<div class="form-tit">메모</div>
						<div class="form-con">
							<textarea name="memo" id="memo" cols="30" rows="10" style="resize: none; padding: 5px; border: 1px solid #cbd3d9">{!! $fee->memo ?? '' !!}</textarea>
						</div>
					</li>
				</ul>
			</div>
		</fieldset>

		<div class="btn-wrap text-center">
			<button type="submit" class="btn btn-type1 color-type6">{{ empty($fee->sid) ? '등록' : '수정' }}</button>
			<a href="javascript:window.close();" class="btn btn-type1 color-type3">닫기</a>
		</div>
	</form>
@endsection

@section('addScript')
	<script>
		const form = '#fee-frm';
		const dataUrl = '{{ route('fee.data') }}';
		const feeConfig = @json($feeConfig);

		function feeChecked(name) {
			const $field = $('[name="' + name + '"]');
			if ($field.is('select')) {
				return $field.val() || '';
			}
			return $field.filter(':checked').val() || '';
		}

		function setUserInfo(userInfo) {
			$('#user_sid').val(userInfo.sid);
			$('#level').val(userInfo.level);
			$('#id_span').text(userInfo.id);
			$('#name_span').text(userInfo.name_kr);
			$('.member-info').show();

			$('input[name="category"]').prop('disabled', false);
			if (userInfo.level == 'B') {
				const lifelong = $('input[name="category"][value="C"]');
				lifelong.prop('disabled', true);
				if (lifelong.prop('checked')) {
					lifelong.prop('checked', false);
					$('#price').val('');
				}
			}
		}

		function onlyFeeNumber(value) {
			return String(value == null ? '' : value).replace(/[^0-9]/g, '');
		}

		$(document).on('input', '#price', function () {
			const num = onlyFeeNumber($(this).val());
			if ($(this).val() != num) {
				$(this).val(num);
			}
		});

		function toggleFeeFields(clearHidden) {
			const method = feeChecked('payment_method');
			const status = $('#payment_status').val();
			const bank = $('.bank_li');
			const paid = $('.paid_li');
			const showBank = method == 'B';
			const showPaid = method != 'F' && status == 'Y';

			if (method == 'F') {
				bank.hide();
				paid.hide();
			} else {
				bank.toggle(showBank);
				paid.toggle(showPaid);
			}

			if (clearHidden) {
				if (method == 'F' || !showBank) {
					bank.find('input').val('');
				}
				if (method == 'F' || !showPaid) {
					paid.find('input').val('');
				}
			}
		}

		$(function () {
			toggleFeeFields(false);
			$('#price').val(onlyFeeNumber($('#price').val()));
		});

		$(document).on('change', '#payment_method, #payment_status', function () {
			toggleFeeFields(true);
		});

		$(document).on('change', 'input[name="category"]', function () {
			const _level = $('#level').val();
			const _value = $(this).val();

			if (_level.length < 1) {
				alert('회원을 먼저 선택해주세요.');
				$(this).prop('checked', false);
				return false;
			}
			if (_value.length < 1) {
				$('#price').val('');
				return false;
			}

			const table = (feeConfig.price || {})[_level] || {};
			if (Object.prototype.hasOwnProperty.call(table, _value)) {
				$('#price').val(onlyFeeNumber(table[_value]));
			}
		});

		defaultVaildation();

		$(form).validate({
			ignore: ':hidden:not(#user_sid)',
			rules: {
				user_sid: {
					isEmpty: true,
				},
				year: {
					isEmpty: true,
				},
				price: {
					isEmpty: true,
				},
				category: {
					isEmpty: true,
				},
				payment_method: {
					isEmpty: true,
				},
				payment_status: {
					isEmpty: true,
				},
				depositor: {
					isEmpty: function () {
						return feeChecked('payment_method') == 'B';
					},
				},
				deposit_date: {
					isEmpty: function () {
						return feeChecked('payment_method') == 'B';
					},
				},
				payment_date: {
					isEmpty: function () {
						return feeChecked('payment_method') != 'F' && $('#payment_status').val() == 'Y';
					},
				},
			},
			messages: {
				user_sid: {
					isEmpty: '회원을 선택해주세요.',
				},
				year: {
					isEmpty: '년도를 선택해주세요.',
				},
				price: {
					isEmpty: '회비를 입력해주세요.',
				},
				category: {
					isEmpty: '구분을 선택해주세요.',
				},
				payment_method: {
					isEmpty: '결제 방법을 선택해주세요.',
				},
				payment_status: {
					isEmpty: '결제 상태를 선택해주세요.',
				},
				depositor: {
					isEmpty: '입금자명을 입력해주세요.',
				},
				deposit_date: {
					isEmpty: '입금 예정일을 입력해주세요.',
				},
				payment_date: {
					isEmpty: '결제 완료일을 입력해주세요.',
				},
			},
			submitHandler: function () {
				$('#price').val(onlyFeeNumber($('#price').val()));
				boardSubmit();
			}
		});

		const boardSubmit = () => {
			let ajaxData = newFormData(form);

			const _fee_sid = $("#fee-frm").data('sid');

			if(_fee_sid > 0){
				if(confirm("회비 내역을 수정하시겠습니까?")){
					callMultiAjax(dataUrl, ajaxData);
				}
			}else{
				if(confirm("회비 내역을 추가 등록 하시겠습니까?")){
					callMultiAjax(dataUrl, ajaxData);
				}
			}


		}
	</script>
@endsection
