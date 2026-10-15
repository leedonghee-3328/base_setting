@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="find-wrap">
				<div class="sub-tab-wrap">
					<ul class="sub-tab-menu type2">
						<li class="on"><a href="{{ route('findId') }}">아이디 찾기</a></li>
						<li><a href="{{ route('findPw') }}">비밀번호 찾기</a></li>
					</ul>
				</div>

				<div class="find-form">
					<form id="forget-frm" action="" method="post" data-case="forget-uid" onsubmit="return false;">
						<fieldset>
							<legend class="hide">아이디 찾기</legend>
							<div class="find-tit-wrap">
								<span class="icon">
									<img src="/assets/image/sub/ic_find_id.png" alt="">
								</span>
								<h3 class="find-tit">아이디 찾기</h3>
								<ul class="list-type list-type-dot">
									<li>회원가입 시 입력한 이름과 이메일 주소를 입력해주세요.</li>
									<li>입력하신 정보가 정확히 일치하면, 아래에 아이디가 출력 됩니다.</li>
								</ul>
							</div>
							<div class="input-box">
								<input type="text" name="name_kr" id="name_kr" class="form-item" placeholder="이름을 입력하세요." autocomplete="off">
								<input type="text" name="email" id="email" class="form-item" placeholder="이메일 주소를 입력하세요." autocomplete="off">
							</div>
							<div class="btn-wrap">
								<button type="submit" class="btn btn-find">아이디 찾기 <img src="/assets/image/sub/ic_btn_find.png" alt=""></button>
							</div>
							<div id="find-result"></div>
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
					isEmpty: '이메일 주소를 입력해주세요.',
				},
			},
			submitHandler: function () {
				callMultiAjax(dataUrl, newFormData(frm));
			}
		});
	</script>
@endsection
