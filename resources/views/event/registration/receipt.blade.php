@extends('layouts.popup-layout')

@section('addStyle')
	<style>
		@font-face {
			font-family: 'Pretendard Variable';
			font-weight: 400;
			font-style: normal;
			font-display: swap;
			src: url('/assets_admin/fonts/Pretendard-Regular.woff2') format('woff2');
		}
		@font-face {
			font-family: 'Pretendard Variable';
			font-weight: 500;
			font-style: normal;
			font-display: swap;
			src: url('/assets_admin/fonts/Pretendard-Medium.woff2') format('woff2');
		}
		@font-face {
			font-family: 'Pretendard Variable';
			font-weight: 700;
			font-style: normal;
			font-display: swap;
			src: url('/assets_admin/fonts/Pretendard-Bold.woff2') format('woff2');
		}
		* {
			-webkit-print-color-adjust: exact;
		}
		html, body {
			-webkit-print-color-adjust: exact;
		}
		.font-pre,
		.font-pre * {
			font-family: 'Pretendard Variable', sans-serif;
		}
		.font-serif,
		.font-serif * {
			font-family: 'Noto Serif', serif;
		}
		.print-wrap {
			padding: 20px;
			margin: 0 auto;
		}
		.print-wrap .btn {
			min-width: 115px;
			padding: 12px 30px;
			font-size: 1.8rem;
			font-weight: 500;
		}
		.print-wrap .btn.color-type6 {
			background-color: #9196A4;
			border-color: #9196A4;
			color: #fff;
		}
		.print-wrap .btn.color-type3 {
			background-color: #149BDE;
			border-color: #149BDE;
			color: #fff;
		}
		.print-contents {
			width: 100%;
			max-width: 650px;
			margin: 0 auto;
			padding: 60px 40px;
			border: 1px solid #efefef;
			background-repeat: no-repeat;
			background-position: center top 55%;
			background-image: url('/assets/event/image/sub/bg_receipt.png');
		}
		.print-tit {
			font-size: 6.4rem;
			font-weight: 700;
			line-height: 1;
			word-spacing: 20px;
			text-align: center;
		}
		.name {
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			margin-top: 60px;
			text-align: right;
			font-size: 2.4rem;
			font-weight: 400;
			line-height: 1.5;
		}
		.name p {
			text-decoration: underline;
			text-underline-offset: 6px;
		}
		.name span {
			display: inline-block;
		}
		.info-list {
			max-width: 400px;
			margin: 0 auto;
		}
		.info-list > li {
			position: relative;
			margin-top: 6cqb;
			text-align: center;
			font-size: 2.4rem;
			font-weight: 700;
			line-height: 1.4;
		}
		.info-list .price {
			font-size: 2.4rem;
			line-height: 1.5;
			font-weight: 700;
		}
		.info-list > li:not(.price) {
			display: flex;
			gap: 10px;
			justify-content: center;
			width: auto;
			margin-top: 20px;
			word-break: keep-all;
		}
		.info-list > li p {
			text-align: left;
		}
		.info-list > li > span {
			flex: 0 0 auto;
		}
		.desc {
			margin-top: 50px;
			font-size: 2.2rem;
			font-weight: 500;
			line-height: 1;
			letter-spacing: -0.05em;
			text-align: center;
		}
		.date {
			margin-top: 50px;
			font-size: 2.2rem;
			font-weight: 500;
			line-height: 1;
			letter-spacing: -0.05em;
			text-align: center;
		}
		.sign {
			margin-top: 100px;
			font-size: 2.5rem;
			font-weight: 700;
			letter-spacing: 0.1em;
			text-align: center;
		}
		.sign img {
			width: 88px;
			height: 88px;
		}
		.sign strong {
			position: relative;
			z-index: 1;
			font-weight: 700;
		}
		@page {
			size: A4;
			margin: 0;
		}
		@media print {
			* {
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}
			html, body {
				width: 210mm;
				height: 297mm;
			}
			.btn-wrap {
				display: none;
			}
		}
	</style>
@endsection

@section('contents')
	<div class="print-wrap font-pre">
		<div class="print-contents">
			<div class="print-conbox">
				<h1 class="print-tit">영 수 증</h1>
				<div class="name">
					<p>To : <strong>{{ $entry->name_kr }}</strong> 선생님 귀하</p>
					<p><strong>{{ $amountText }}</strong> 원</p>
				</div>
				<ul class="info-list">
					<li class="price">일금 {{ $amountKo }}원</li>
					<li>
						<span>내역 :</span>
						<p>{{ $detailText }}</p>
					</li>
				</ul>
				<p class="desc">상기 금액을 정히 영수함</p>
				<div class="date">{{ $receiptDate }}</div>
				<div class="sign">
					<strong>대 한 청 각 학 회</strong>
				</div>
			</div>
		</div>
		<div class="btn-wrap text-center">
			<a href="javascript:void(0);" id="receipt-close" class="btn btn-type1 color-type6">닫기</a>
			<button type="button" id="receipt-print" class="btn btn-type1 color-type3">출력</button>
		</div>
	</div>
@endsection

@section('addScript')
	<script>
		$(document).on('click', '#receipt-close', function (e) {
			e.preventDefault();
			window.close();
		});
		$(document).on('click', '#receipt-print', function () {
			window.print();
		});
	</script>
@endsection
