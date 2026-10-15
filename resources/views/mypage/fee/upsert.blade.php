@extends('layouts.popup-layout')

@section('contents')
	<div id="pop-presentation" class="popup-wrap type2 type-fee" style="display: block;">
		<div class="popup-contents">
			<div class="popup-conbox">
				<div class="popup-contit-wrap text-left">
					<div class="popup-contit">회비 납부하기</div>
				</div>
				<div class="scroll-y">
					<div class="popup-con">
						<div class="write-form-wrap">
							<form id="regFrm" method="post" data-sid="{{ $feeSid ?? 0 }}" action="{{ route('fee.data') }}" data-case="payment-create" onsubmit="return false;">
								<input type="hidden" name="price" value="{{ $tot_price ?? 0 }}" readonly>
								@if($payMethod != '')
									<input type="hidden" name="payment_method" value="{{ $payMethod }}">
								@endif
								<fieldset>
									<legend class="hide">회비 납부</legend>
									<div class="write-wrap">
										<ul>
											<li class="n2">
												<div class="form-tit">이름</div>
												<div class="form-con">{{ $user->name_kr ?? '' }}</div>
												<div class="form-tit">의사면허번호</div>
												<div class="form-con">{{ $user->license_number ?? '' }}</div>
											</li>
											@if($payMethod == '')
												<li>
													<div class="form-tit"><strong class="required">*</strong> 결제방법</div>
													<div class="form-con">
														<div class="radio-wrap cst">
															@foreach($feeConfig['payment_method'] as $key => $val)
																@if($key != 'F')
																	<label class="radio-group"><input type="radio" name="payment_method" value="{{ $key }}">{{ $val }}</label>
																@endif
															@endforeach
														</div>
													</div>
												</li>
											@endif
											<li class="bank-field" @if($payMethod != 'B') style="display: none;" @endif>
												<div class="form-tit"><strong class="required">*</strong> 입금 예정일</div>
												<div class="form-con">
													<input type="text" name="deposit_date" id="deposit_date" class="form-item" dateminpicker>
												</div>
											</li>
											<li class="bank-field" @if($payMethod != 'B') style="display: none;" @endif>
												<div class="form-tit"><strong class="required">*</strong> 입금자명</div>
												<div class="form-con">
													<input type="text" name="depositor" id="depositor" class="form-item">
												</div>
											</li>
											<li class="bank-field" @if($payMethod != 'B') style="display: none;" @endif>
												<div class="form-tit">입금 계좌번호</div>
												<div class="form-con">{{ config('site.app.info.bank_account') }}</div>
											</li>
										</ul>
									</div>

									<div class="table-wrap mt-10">
										<table class="cst-table">
											<caption class="hide">회비납부</caption>
											<colgroup>
												<col>
												<col>
												<col>
											</colgroup>
											<thead>
												<tr>
													<th scope="col">회비 년도</th>
													<th scope="col">회비 구분</th>
													<th scope="col">금액</th>
												</tr>
											</thead>
											<tbody>
												@foreach($title_arr as $key => $val)
													<tr>
														<td colspan="2">{{ $val }}</td>
														<td>{{ number_format($price_arr[$key] ?? 0) }}원</td>
													</tr>
												@endforeach
											</tbody>
										</table>
									</div>
									<div class="fee-total text-right mt-10">
										&#8361; 총 결제 금액 : <strong class="text-blue">{{ number_format($tot_price ?? 0) }}원</strong>
									</div>

									<div class="btn-wrap text-center">
										<a href="javascript:self.close();" class="btn btn-type1 color-type1">취소</a>
										<button type="submit" class="btn btn-type1 color-type2">확인</button>
									</div>
								</fieldset>
							</form>
						</div>
					</div>
				</div>
			</div>
			<button type="button" class="btn btn-pop-close" onclick="self.close();"><span class="hide">팝업 닫기</span></button>
		</div>
	</div>
@endsection

@section('addScript')
	<script>
		const form = '#regFrm';
		const dataUrl = '{{ route('fee.data') }}';
		const presetMethod = '{{ $payMethod }}';

		const paymentMethod = () => {
			if (presetMethod != '') {
				return presetMethod;
			}
			return $('input[name="payment_method"]:checked').val() || '';
		};

		$(document).on('change', 'input[name="payment_method"]', function () {
			$('.bank-field').toggle($(this).val() == 'B');
		});

		$(form).on('submit', function () {
			const method = paymentMethod();
			if (method == '') {
				alert('결제방법을 선택해주세요.');
				$('input[name="payment_method"]').first().focus();
				return false;
			}
			if (method == 'B') {
				if (isEmpty($('#depositor').val())) {
					alert('입금자명을 입력해주세요.');
					$('#depositor').focus();
					return false;
				}
				if (isEmpty($('#deposit_date').val())) {
					alert('입금예정일을 입력해주세요.');
					$('#deposit_date').focus();
					return false;
				}
			} else {
				$('#depositor').val('');
				$('#deposit_date').val('');
			}

			callMultiAjax(dataUrl, newFormData(form));
			return false;
		});
	</script>
@endsection
