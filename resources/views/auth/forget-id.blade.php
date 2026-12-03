@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer type-narrow">
			<div class="login-wrap find-wrap">
				@include('auth.include.find-tab', ['findTab' => 'id'])
				<div class="login-form">
					<form id="forget-frm" action="" method="post" onsubmit="return false;" data-case="forget-uid">
						<fieldset>
							<legend class="hide">아이디 찾기</legend>
							<div class="login-tit-wrap">
								<img src="/assets/image/sub/img_id_tit.png" alt="">
								<div>
									<h3 class="login-tit">아이디 찾기</h3>
									<p>
										회원가입 시 입력한 성명과 이메일 주소를 입력해주시기 바랍니다. <br>
										입력하신 정보가 정확히 일치하면, 아래에 아이디가 출력 됩니다.
									</p>
								</div>
							</div>
							<ul class="write-wrap">
								<li>
									<div class="form-tit">이름</div>
									<div class="form-con">
										<input type="text" name="name_kr" id="name_kr" class="form-item">
									</div>
								</li>
								<li>
									<div class="form-tit">이메일</div>
									<div class="form-con">
										<input type="text" name="email" id="email" class="form-item">
									</div>
								</li>
							</ul>
							<div class="btn-wrap text-center">
								<button type="submit" class="btn btn-type1 color-type1 w-100p">
									<span class="icon">
										<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
											<path d="M14.5833 9.16667C14.5833 12.1582 12.1582 14.5833 9.16667 14.5833C6.17512 14.5833 3.75 12.1582 3.75 9.16667C3.75 6.17512 6.17512 3.75 9.16667 3.75C12.1582 3.75 14.5833 6.17512 14.5833 9.16667Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
											<path d="M16.6668 16.6666L13.0835 13.0833" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
										</svg>
									</span>
									아이디 찾기
								</button>
							</div>
							<div class="find-result-wrap"></div>
						</fieldset>
					</form>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script>
		const frm = '#forget-frm';
		const dataUrl = '{{ route('auth.data') }}';

		defaultVaildation();

		$(frm).validate({
			rules: {
				name_kr: {
					isEmpty: true,
				},
				email: {
					isEmpty: true,
				},
			},
			messages: {
				name_kr: {
					isEmpty: '이름을 입력해주세요.',
				},
				email: {
					isEmpty: '이메일을 입력해주세요.',
				},
			},
			submitHandler: function () {
				callMultiAjax(dataUrl, newFormData(frm));
			}
		});
	</script>
@endsection
