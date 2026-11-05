@extends('layouts.web-layout')

@section('addStyle')
	<style>
		.fee-pay-layer {
			position: fixed;
			top: 0;
			left: 0;
			z-index: 1000;
			width: 100%;
			height: 100%;
		}
		.fee-pay-layer iframe {
			width: 100%;
			height: 100%;
			border: 0;
			background: transparent;
		}
	</style>
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="fee-wrap">
				<div class="sub-tit-wrap">
					<h4 class="sub-tit">회비 납부 현황</h4>
				</div>
				<div class="bg-box bg-img-box">
					<img src="{{ asset('assets/image/sub/ic_fee.png') }}" alt="">
					<div class="text-wrap">
						<strong class="tit">대한청각학회 회비납부 방법 안내</strong>
						<p>송금시 반드시 본인의 성명(의사면허번호)으로 입금해주시기 바랍니다.</p>
						<ul class="list-type">
							<li>TEL : {{ config('site.app.info.tel') }}</li>
							<li>FAX : {{ config('site.app.info.fax') }}</li>
							<li>E-mail : <a href="mailto:{{ config('site.app.info.email') }}">{{ config('site.app.info.email') }}</a></li>
						</ul>
					</div>
				</div>
				<div class="fee-em-text text-center">
					<strong>회비 입금 계좌</strong><br class="m-show"> {{ config('site.app.info.bank_account') }}
				</div>

				<div class="sub-tit-wrap">
					<h4 class="sub-tit">회비 안내</h4>
				</div>
				<div class="signup-intro-info">
					<div class="conbox info-type1">
						<p class="tit">정회원</p>
						<p>평생회비({{ $feeGuide['A']['lifetime'] }}) 또는 입회비({{ $feeGuide['A']['entrance'] }})+연회비({{ $feeGuide['A']['annual'] }}) : <span class="text-red">{{ $feeGuide['A']['total'] }}</span></p>
					</div>
					<div class="conbox info-type2">
						<p class="tit">준회원</p>
						<p>입회비({{ $feeGuide['B']['entrance'] }})+연회비({{ $feeGuide['B']['annual'] }}) : <span class="text-red">{{ $feeGuide['B']['total'] }}</span></p>
					</div>
				</div>

				<div class="sub-tit-wrap">
					<h4 class="sub-tit">회비납부내역</h4>
				</div>
				<div class="write-form-wrap">
					<div class="table-wrap scroll-x touch-help">
						<table class="cst-table">
							<caption class="hide">회비납부내역</caption>
							<colgroup>
								<col style="width: 80px;">
								<col style="width: 12%;">
								<col style="width: 12%;">
								<col>
								<col>
								<col style="width: 12%;">
								<col style="width: 8%;">
							</colgroup>
							<thead>
								<tr>
									<th scope="col">선택</th>
									<th scope="col">년도</th>
									<th scope="col">회비구분</th>
									<th scope="col">회비</th>
									<th scope="col">결제방법 / 결제일</th>
									<th scope="col">결제상태</th>
									<th scope="col">영수증</th>
								</tr>
							</thead>
							<tbody>
								@forelse($list as $row)
									<tr data-sid="{{ $row['sid'] }}">
										<td>
											@if($row['payable'])
												<div class="checkbox-wrap cst text-center">
													<label class="checkbox-group"><input type="checkbox" name="fee_check" value="{{ $row['sid'] }}"></label>
												</div>
											@endif
										</td>
										<td>{{ $row['year'] }}년</td>
										<td>{{ $row['category'] }}</td>
										<td>{{ number_format($row['price']) }}원</td>
										<td>{{ $row['pay_text'] }}</td>
										<td>
											<span class="text-{{ $row['status_class'] }}">{{ $row['status_label'] }}</span>
										</td>
										<td>
											@if($row['receipt'])
												<a href="{{ route('fee.receipt', ['tid' => $row['tid']]) }}" title="인쇄" class="btn call-popup" data-popup_name="receipt-pop" data-width="720" data-height="900"><span class="hide">영수증 출력</span><i class="fa-solid fa-print"></i></a>
											@endif
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="7">회비 내역이 없습니다.</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
					<div class="btn-wrap text-center">
						<a href="{{ route('fee.upsert') }}" class="btn btn-type1 color-type2 call-custom-popup" data-method="C" data-popup_name="fee-popup" data-width="720" data-height="760">카드결제</a>
						<a href="{{ route('fee.upsert') }}" class="btn btn-type1 color-type4 call-custom-popup" data-method="B" data-popup_name="fee-popup" data-width="720" data-height="760">무통장 결제</a>
					</div>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('popup')
	<div id="fee-pay-layer" class="fee-pay-layer" style="display: none;">
		<iframe id="fee-pay-frame" name="fee-pay-frame" title="회비 납부"></iframe>
	</div>
@endsection

@section('addScript')
	<script>
		$(document).on('click', '.call-custom-popup', function (e) {
			e.preventDefault();

			let sidArr = [];
			$('input[name="fee_check"]:checked').each(function () {
				let sid = $(this).closest('tr').data('sid') ?? 0;
				if (sid > 0) {
					sidArr.push(sid);
				}
			});

			if (sidArr.length < 1) {
				alert('납부하실 회비를 선택해주세요.');
				return false;
			}

			let popupUrl = $(this).attr('href').split('?')[0];
			popupUrl += '?sid=' + sidArr.join(',');
			const method = $(this).data('method') || '';
			if (method != '') {
				popupUrl += '&method=' + method;
			}

			$('#fee-pay-frame').attr('src', popupUrl);
			$('#fee-pay-layer').show();
			$('html, body').addClass('ovh');
		});

		function closeFeePayLayer() {
			$('#fee-pay-frame').attr('src', 'about:blank');
			$('#fee-pay-layer').hide();
			$('html, body').removeClass('ovh');
		}
	</script>
@endsection
