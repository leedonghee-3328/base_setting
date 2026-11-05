@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="login-text-wrap has-bg">
				학회 홈페이지 개편으로 모든 회원분들의 비밀번호가 초기화 되었습니다. <br>
				개편 된 홈페이지를 원활하게 이용하시기 위해서 최초 로그인 후 비밀번호 재설정 요청 드립니다. <br>
				아이디는 기존과 동일합니다.
				<div class="img-wrap">
					<img src="/assets/image/sub/img_login_warning.png" alt="">
				</div>
			</div>
			<div class="login-warning-wrap">
				<div class="login-text-wrap">
					<p class="tit"><span>초기화 된 비밀번호</span></p>
					<p>audio+휴대폰번호 뒷자리 4개</p>
					EX) 휴대폰번호 뒷자리 : 1111
					<br>
					초기화된 비밀번호 : audio1111&nbsp;
				</div>
				<div class="login-text-wrap">
					<p class="tit"><span>로그인이 정상적으로 되지 않을 경우</span></p>
					<br>로그인 페이지에서 비밀번호 찾기 기능을 이용하여
					<br>
					임시비밀번호 발급 가능합니다.
				</div>
			</div>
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
