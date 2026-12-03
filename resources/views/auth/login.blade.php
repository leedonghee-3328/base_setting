@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="login-wrap">
				<div class="login-form">
					<form id="login-frm" action="" method="post" onsubmit="return false;">
						<input type="hidden" name="redirect" value="{{ request()->redirect ?? '' }}">
						<fieldset>
							<legend class="hide">로그인</legend>
							<div class="login-tit-wrap">
								<h3 class="login-tit">
									LOGIN
								</h3>
								<p>
									{{ config('app.name') }} 홈페이지에 오신 것을 환영합니다. <br>
									회원이신 분은 회원 아이디와 비밀번호를 입력하시기 바랍니다.
								</p>
							</div>
							<div class="input-box">
								<div class="form-group">
									<input type="text" name="user_id" id="user_id" class="form-item" placeholder="아이디">
									<input type="password" name="user_passwd" id="user_passwd" class="form-item" placeholder="비밀번호">
								</div>
								<button type="submit" class="btn btn-type1 color-type1">로그인</button>
							</div>
							<div class="checkbox-wrap cst">
								<label for="chk1" class="checkbox-group"><input type="checkbox" name="chk" id="chk1"> 아이디 저장</label>
							</div>
							<div class="btn-wrap text-center">
								<a href="{{ route('join', ['step' => '1']) }}" class="btn btn-type1 btn-signup">회원가입 하기</a>
								<a href="{{ route('findId') }}" class="btn btn-type1 color-type4">아이디/비밀번호 찾기</a>
							</div>
						</fieldset>
					</form>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/js-cookie/js.cookie.min.js') }}"></script>
	<script>
		const form = '#login-frm';
		const dataUrl = '{{ route('login') }}';

		$(document).ready(function () {
			const savedUid = Cookies.get('user_id');
			if (savedUid) {
				$('#user_id').val(savedUid);
				$('#chk1').prop('checked', true);
			}
		});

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
					isEmpty: '아이디를 입력 해주세요.',
				},
				user_passwd: {
					isEmpty: '비밀번호를 입력 해주세요.',
				},
			},
			submitHandler: function () {
				boardSubmit();
			}
		});

		const boardSubmit = () => {
			const user_id = $('#user_id').val();
			const rememberMe = $('#chk1').is(':checked');

			if (rememberMe) {
				Cookies.set('user_id', user_id, { expires: 30 });
			} else {
				Cookies.remove('user_id');
			}
			callAjax(dataUrl, formSerialize(form), true);
		}
	</script>
@endsection
