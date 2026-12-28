@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	<form id="regPreview" name="order_info" method="post">
		@csrf
		@if(!empty($kcpOrder))
			<input type="hidden" name="ordr_idxx" value="{{ $kcpOrder['ordr_idxx'] }}">
			<input type="hidden" name="good_name" value="{{ $kcpOrder['good_name'] }}">
			<input type="hidden" name="good_mny" value="{{ $kcpOrder['good_mny'] }}">
			<input type="hidden" name="buyr_name" value="{{ $kcpOrder['buyr_name'] }}">
			<input type="hidden" name="buyr_tel2" value="{{ $kcpOrder['buyr_tel2'] }}">
			<input type="hidden" name="buyr_mail" value="{{ $kcpOrder['buyr_mail'] }}">
			<input type="hidden" name="site_cd" value="{{ $kcpOrder['site_cd'] }}">
			<input type="hidden" name="site_name" value="{{ $kcpOrder['site_name'] }}">
			<input type="hidden" name="pay_method" value="100000000000">
			<input type="hidden" name="quotaopt" value="12">
			<input type="hidden" name="res_cd" value="">
			<input type="hidden" name="res_msg" value="">
			<input type="hidden" name="enc_info" value="">
			<input type="hidden" name="enc_data" value="">
			<input type="hidden" name="tran_cd" value="">
			<input type="hidden" name="param_opt_1" value="{{ $kcpOrder['param_opt_1'] }}">
			<input type="hidden" name="param_opt_2" value="{{ $kcpOrder['param_opt_2'] }}">
			<input type="hidden" name="param_opt_3" value="{{ $kcpOrder['param_opt_3'] }}">
		@endif
		<div class="write-wrap">
			<ul>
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
					<div class="form-con">{{ $config['category'][$entry->category] ?? '' }}</div>
				</li>
				@endif
				<li>
					<div class="form-tit">이름</div>
					<div class="form-con">{{ $entry->name_kr }}</div>
				</li>
				@if(!empty($fields['license']))
					<li>
						<div class="form-tit">의사면허번호</div>
						<div class="form-con">{{ $entry->license_none == 'Y' ? '해당 없음' : $entry->license_number }}</div>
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
			<div class="price">
				<span>총 등록비</span> <strong>{{ \App\Models\ConferenceRegistration::moneyText((int) $entry->amount) }}</strong>
			</div>
		</div>
		@if((int) $entry->amount > 0 && !empty($fields['payment']))
			<div class="write-wrap">
			<ul>
				<li>
					<div class="form-tit">등록비</div>
					<div class="form-con">{{ number_format($entry->amount) }}원</div>
				</li>
				<li>
					<div class="form-tit">결제 방법</div>
					<div class="form-con">{{ $config['payment_method'][$entry->payment_method] ?? '' }}</div>
				</li>
				@if($entry->payment_method == $config['code']['bank'])
					<li>
						<div class="form-tit">입금자 명</div>
						<div class="form-con">{{ $entry->depositor }}</div>
					</li>
					<li>
						<div class="form-tit">입금 예정일</div>
						<div class="form-con">{{ optional($entry->deposit_due)->format('Y-m-d') }}</div>
					</li>
					<li>
						<div class="form-tit">계좌정보</div>
						<div class="form-con">{{ $config['bank_account'] }}</div>
					</li>
				@endif
			</ul>
			</div>
		@endif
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
		<div class="info-box type-abst-guide">
			<div class="text-skyblue">
				<img src="/assets/event/image/sub/ic_abst_info.png" alt=""> 입력하신 내용을 확인하신 후 수정할 사항이 없다면 아래의 [최종 완료] 버튼을 클릭해 주세요. <br>또한, 등록 완료 메일을 받아야 최종 등록이 완료 됩니다.
			</div>
		</div>
		<div class="btn-wrap text-center">
			<a href="{{ route('event.registration.form', ['code' => $conference->code, 'edit' => 'draft']) }}" class="btn btn-type1 color-type6">수정</a>
			<button type="button" id="reg-finish" class="btn btn-type1 color-type3">최종 완료 <span class="icon right">〉</span></button>
		</div>
		<button type="button" id="kcp-go" class="hide"></button>
	</form>
@endsection

@section('addScript')
	@if(!empty($kcpOrder) && empty($kcpMobile))
		<script>
			function m_Completepayment(FormOrJson, closeEvent) {
				var frm = document.order_info;
				GetField(frm, FormOrJson);
				if (frm.res_cd.value == '0000') {
					frm.action = '{{ route('event.kcp') }}';
					HTMLFormElement.prototype.submit.call(frm);
				} else {
					alert('[' + frm.res_cd.value + '] ' + frm.res_msg.value);
					closeEvent();
				}
			}
		</script>
		<script src="{{ $kcpOrder['js_url'] }}"></script>
	@endif
	<script>
		const dataUrl = '{{ route('event.registration.data', ['code' => $conference->code]) }}';
		const kcpMobile = {{ !empty($kcpMobile) ? 'true' : 'false' }};
		const kcpTradeUrl = '{{ route('event.kcp.trade') }}';

		$(document).on('click', '#reg-finish', function () {
			callAjax(dataUrl, { case: 'finish', captcha_input: $('#captcha_input').val() });
		});
		$(document).on('click', '#kcp-go', function () {
			const payForm = document.order_info;
			if (kcpMobile) {
				payForm.action = kcpTradeUrl;
				HTMLFormElement.prototype.submit.call(payForm);
				return;
			}
			try {
				KCP_Pay_Execute_Web(payForm);
			} catch (e) {}
		});
	</script>
@endsection
