@extends('layouts.popup-layout')

@section('addStyle')
	<style>
		* { -webkit-print-color-adjust: exact; }
		html, body { -webkit-print-color-adjust: exact; }
		.print-wrap { padding: 20px; margin: 0 auto; }
		.print-wrap .btn { min-width: 115px; padding: 12px 30px; font-size: 1.8rem; font-weight: 500; }
		.print-contents {
			width: 100%;
			max-width: 640px;
			margin: 0 auto;
			padding: 50px 50px;
			border: 1px solid #efefef;
			background-repeat: no-repeat;
			background-position: center top 50%;
			background-image: url('/assets/image/sub/bg_receipt.png');
			background-size: 50%;
		}
		.print-tit { font-size: 56px; font-weight: 700; line-height: 1; word-spacing: 20px; text-align: center; }
		.detail-box { margin-top: 60px; margin-bottom: 120px; display: flex; justify-content: space-between; align-items: center; }
		.detail-box p { font-size: 24px; font-weight: 500; color: #333; }
		.price-box { text-align: center; }
		.price-box p { font-size: 24px; font-weight: 600; color: #333; }
		.price-box p + p { margin-top: 15px; }
		.price-box + p { margin-top: 100px; font-size: 24px; color: #333; text-align: center; }
		.date { margin-top: 80px; font-size: 20px; font-weight: 500; color: #333; text-align: center; }
		.sign { display: flex; justify-content: center; margin-top: 60px; padding-bottom: 15px; font-size: 30px; font-weight: 700; line-height: 1.2; letter-spacing: 0.03em; }
		.sign img { width: 72px; margin-top: -2px; }
		.sign strong { position: relative; z-index: 1; font-weight: 700; margin-right: 5px; text-align: right; }
		@page { size: A4; margin: 0; }
		@media print {
			* { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
			html, body { width: 210mm; height: 297mm; }
			.print-wrap { width: 100% !important; height: 100%; padding: 5px; }
			.print-contents { margin: 0; }
			.btn-wrap { display: none; }
		}
	</style>
@endsection

@section('contents')
	<div class="print-wrap">
		<div class="print-contents">
			<div class="print-conbox">
				<h1 class="print-tit">영 수 증</h1>
				<div class="detail-box">
					<p class="name">To. <strong>{{ $user->name_kr ?? '' }}</strong> 선생님 귀하</p>
					<p class="price">&#8361; {{ number_format($target_price ?? 0) }}</p>
				</div>
				<div class="price-box">
					<p>일금 {{ number_format($target_price ?? 0) }}원</p>
					<p>내역 : {{ $fee_list[0]->year ?? '' }}년 대한청각학회 {{ $target_category ?? '' }}</p>
				</div>
				<p>상기 금액을 정히 영수합니다.</p>
				<div class="date">발행일 {{ date('Y') }}년 {{ date('n') }}월 {{ date('j') }}일</div>
				<div class="sign">
					<strong>대한청각학회 <br>회장 이 규 엽</strong>
					<img src="{{ asset('assets/image/sub/img_stamp.png') }}" alt="">
				</div>
			</div>
		</div>
		<div class="btn-wrap text-center">
			<a href="javascript:self.close();" class="btn btn-type1 color-type1">닫기</a>
			<button type="button" class="btn btn-type1 color-type4" id="receipt-print">출력</button>
		</div>
	</div>
@endsection

@section('addScript')
	<script>
		const printUrl = '{{ route('fee.data') }}';
		const printTid = @json(optional($fee_list->first())->tid ?? '');
		const printUserSid = @json($user->sid ?? '');

		$(document).on('click', '#receipt-print', function () {
			callbackAjax(printUrl, {
				'case': 'fee-print',
				'tid': printTid,
				'user_sid': printUserSid,
			}, function (data, error) {
				if (error || !data || data.case != true) {
					if (error) {
						ajaxErrorData(error);
					}
					return false;
				}
				window.print();
			});
		});
	</script>
@endsection
