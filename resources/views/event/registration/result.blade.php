@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	<div class="write-form-wrap type-regi">
		<form method="post" onsubmit="return false;">
			<fieldset>
				<legend class="hide">사전등록 조회</legend>
				<div class="bg-box type-search">
					<img src="/assets/event/image/sub/ic_info.png" alt="">
					<div class="text-wrap">
						<div class="tit">사전등록 수정 및 환불 신청 기간 : ~ <strong class="text-red">{{ $deadlineParts['year'] }}</strong>년 <strong class="text-red">{{ $deadlineParts['month'] }}</strong>월 <strong class="text-red">{{ $deadlineParts['day'] }}</strong>일 <strong class="text-red">{{ $deadlineParts['week'] }}요일</strong></div>
						<ul class="mt-10">
							<li>
								<img src="/assets/event/image/sub/ic_check.png" alt="">
								<p>사전등록 수정은 수정 기간 내 결제상태 미입금인 상태만 가능하며, 아래 수정 버튼을 클릭하면 수정모드로 이동합니다.</p>
							</li>
							<li>
								<img src="/assets/event/image/sub/ic_check.png" alt="">
								<p>영수증은 현장에서 수령 가능합니다.</p>
							</li>
						</ul>
					</div>
				</div>
				@if(!empty($canReceipt))
					<div class="btn-wrap mt-20 mb-20 text-right">
						<button type="button" id="receipt-open" class="btn btn-type1 color-type9 btn-receipt">
							<span class="icon left"><img src="/assets/event/image/sub/ic_receipt.png" alt=""></span>영수증 출력
						</button>
					</div>
				@endif
				<div class="write-wrap">
					<ul>
						<li>
							<div class="form-tit">접수번호</div>
							<div class="form-con">{{ $entry->receipt_no }}</div>
						</li>
						@if(!empty($fields['group']))
							<li>
								<div class="form-tit">구분</div>
								<div class="form-con">{{ $groupLabel }}</div>
							</li>
						@endif
						@if(!empty($fields['member_auth']) && !empty($showMember))
							<li>
								<div class="form-tit">{{ config('app.name') }} 회원인증</div>
								<div class="form-con">{{ $memberUid }}</div>
							</li>
							<li>
								<div class="form-tit">회원 구분</div>
								<div class="form-con">{{ $memberLevel }}</div>
							</li>
							<li>
								<div class="form-tit">{{ $feeYear }}년 연회비 납부 여부</div>
								<div class="form-con"><strong class="{{ $feeClass }}">{{ $feeText }}</strong></div>
							</li>
						@endif
						@if(!empty($fields['group']))
						<li>
							<div class="form-tit">등록 구분</div>
							<div class="form-con">{{ $categoryText }}</div>
						</li>
						@endif
						<li>
							<div class="form-tit">이름</div>
							<div class="form-con">{{ $entry->name_kr }}</div>
						</li>
						@if(!empty($fields['license']))
							<li>
								<div class="form-tit">의사면허번호</div>
								<div class="form-con">{{ $licenseText }}</div>
							</li>
						@endif
						@if(!empty($fields['company']))
							<li>
								<div class="form-tit">소속</div>
								<div class="form-con">{{ $entry->company }}</div>
							</li>
						@endif
						@if(!empty($fields['email']))
							<li>
								<div class="form-tit">이메일</div>
								<div class="form-con">{{ $entry->email }}</div>
							</li>
						@endif
						@if(!empty($fields['phone']))
							<li>
								<div class="form-tit">휴대폰번호</div>
								<div class="form-con">{{ $entry->phone }}</div>
							</li>
						@endif
						@if(!empty($fields['lunch']))
							<li>
								<div class="form-tit">점심식사 참석 여부</div>
								<div class="form-con">{{ $config['lunch'][$entry->lunch] ?? '' }}</div>
							</li>
						@endif
					</ul>
				</div>
				<div class="border-box type-regi">
					<div class="price"><span>총 등록비</span> <strong>{{ $amountText }}</strong></div>
				</div>
				@if(!empty($fields['payment']))
					<ul class="write-wrap">
						<li>
							<div class="form-tit">등록비</div>
							<div class="form-con">{{ $amountText }}</div>
						</li>
						<li>
							<div class="form-tit">결제 방법</div>
							<div class="form-con">{{ $config['payment_method'][$entry->payment_method] ?? '' }}</div>
						</li>
						@if(!empty($showBank))
							<li>
								<div class="form-tit">입금자 명</div>
								<div class="form-con">{{ $entry->depositor }}</div>
							</li>
							<li>
								<div class="form-tit">입금 예정일</div>
								<div class="form-con">{{ $depositDue }}</div>
							</li>
							<li>
								<div class="form-tit">계좌정보</div>
								<div class="form-con">{{ $config['bank_account'] }}</div>
							</li>
						@endif
					</ul>
				@endif
				@if(!empty($canEdit))
					<div class="btn-wrap text-center">
						<a href="{{ route('event.registration.form', ['code' => $conference->code, 'edit' => 'lookup']) }}" class="btn btn-type1 color-type3">수정 <span class="icon right">〉</span></a>
					</div>
				@endif
			</fieldset>
		</form>
	</div>
@endsection

@section('addScript')
	@if(!empty($canReceipt))
		<script>
			const receiptUrl = '{{ route('event.registration.receipt', ['code' => $conference->code]) }}';
			$(document).on('click', '#receipt-open', function () {
				window.open(receiptUrl, 'receipt', 'width=720,height=800');
			});
		</script>
	@endif
@endsection
