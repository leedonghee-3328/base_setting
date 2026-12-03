@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="signup-conbox">
				@include('auth.join.include.step-list', ['currentStep' => $step])
				@if($step == '1')
					@include('auth.join.agree')
				@elseif($step == '2')
					@include('auth.join.form.member-form', ['formCase' => 'join-step2'])
				@else
					@include('auth.join.complete')
				@endif
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	@if($step == '1')
		<script>
			const form = '#register-frm';
			const dataUrl = '{{ route('auth.data') }}';

			$(document).on('click', '#btn-join-step1', function () {
				if (!$('#chk1').is(':checked')) {
					alert('개인정보의 수집 및 이용 목적에 동의해주세요.');
					$('#chk1').focus();
					return false;
				}
				callAjax(dataUrl, formSerialize(form));
			});
		</script>
	@endif

	@if($step == '2')
		<script>
			const form = '#register-frm';
			const dataUrl = '{{ route('auth.data') }}';

			const boardSubmit = () => {
				callMultiAjax(dataUrl, newFormData(form));
			}

			function openDaumPostcode(kind) {
				const space = (kind == 'company') ? 'company_' : 'home_';
				new daum.Postcode({
					oncomplete: function (data) {
						$(':text[name=\'' + space + 'zipcode\']').val(data.zonecode);
						$(':text[name=\'' + space + 'address\']').val(data.address).focus();
					}
				}).open();
			}
		</script>
		@stack('member-form-script')
	@endif
@endsection
