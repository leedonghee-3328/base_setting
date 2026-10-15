@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="login-wrap">
				<div class="login-form">
					<form id="login-frm" action="" method="post" onsubmit="return false;">
						<fieldset>
							<legend class="hide">로그인</legend>
							<div class="login-tit-wrap">
								<span class="icon"><img src="/assets/image/sub/ic_login.png" alt=""></span>
								<h3 class="login-tit">LOGIN</h3>
							</div>
							<div class="input-box">
								<input type="text" name="user_id" id="user_id" class="form-item" placeholder="아이디를 입력하세요.">
								<input type="password" name="user_passwd" id="user_passwd" class="form-item" placeholder="비밀번호를 입력하세요.">
							</div>
							<div class="btn-wrap">
								<p class="text-right">
									<a href="{{ route('findId') }}">아이디 <span class="text-gray">/</span> 비밀번호 찾기</a>
								</p>
								<button type="submit" class="btn btn-login">로그인</button>
							</div>
						</fieldset>
					</form>
				</div>
				<div class="login-info">
					<img src="/assets/image/sub/login_logo.png" alt="">
					<p>
						<strong>Welcome to KAS</strong>
						대한청각학회 홈페이지에 처음 방문하신 분들은 <br>
						회원가입 후 이용 부탁드립니다.
					</p>
					<div class="btn-wrap text-center">
						<a href="{{ route('join') }}" class="btn btn-signup">회원가입 바로가기 <span class="icon"><i class="fa-solid fa-chevron-right"></i></span></a>
					</div>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script>
		const form = '#login-frm';
		const dataUrl = '{{ route('login') }}';

		defaultVaildation();

		$(form).validate({
			rules: {
				user_id: {
					isEmpty: true,
				},
				user_passwd: {
					isEmpty: true,
				},
			},
			messages: {
				user_id: {
					isEmpty: '아이디를 입력해주세요.',
				},
				user_passwd: {
					isEmpty: '비밀번호를 입력해주세요.',
				},
			},
			submitHandler: function () {
				callAjax(dataUrl, formSerialize(form), true);
			}
		});
	</script>
@endsection
