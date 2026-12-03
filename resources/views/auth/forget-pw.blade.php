@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="login-wrap find-wrap">
				@include('auth.include.find-tab', ['findTab' => 'pw'])
				<div class="login-form">
					<form id="forget-frm" action="" method="post" onsubmit="return false;" data-case="forget-password">
						<fieldset>
							<legend class="hide">비밀번호 찾기</legend>
							<div class="login-tit-wrap">
								<img src="/assets/image/sub/img_pw_tit.png" alt="">
								<div>
									<h3 class="login-tit">비밀번호 찾기</h3>
									<p>
										아이디와 이름을 입력해 주세요. <br>
										입력하신 정보가 정확히 일치하면, 가입 당시 기재 하셨던 이메일로 초기화된 비밀번호를 보내드립니다.
									</p>
								</div>
							</div>
							<ul class="write-wrap">
								<li>
									<div class="form-tit">아이디</div>
									<div class="form-con">
										<input type="text" name="uid" id="uid" class="form-item">
									</div>
								</li>
								<li>
									<div class="form-tit">이름</div>
									<div class="form-con">
										<input type="text" name="name_kr" id="name_kr" class="form-item">
									</div>
								</li>
								<li>
									<div class="form-tit">면허번호</div>
									<div class="form-con">
										<input type="text" name="license_number" id="license_number" class="form-item" onlyNumber>
									</div>
								</li>
							</ul>
							<div class="btn-wrap text-center">
								<button type="submit" class="btn btn-type2 color-type1">비밀번호 찾기</button>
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
		let pwTimer = null;

		defaultVaildation();

		$(frm).validate({
			rules: {
				uid: {
					isEmpty: true,
				},
				name_kr: {
					isEmpty: true,
				},
				license_number: {
					isEmpty: true,
				},
			},
			messages: {
				uid: {
					isEmpty: '아이디를 입력해주세요.',
				},
				name_kr: {
					isEmpty: '이름을 입력해주세요.',
				},
				license_number: {
					isEmpty: '면허번호를 입력해주세요.',
				},
			},
			submitHandler: function () {
				boardSubmit();
			}
		});

		const boardSubmit = () => {
			callbackAjax(dataUrl, {
				'uid': $('#uid').val(),
				'name_kr': $('#name_kr').val(),
				'license_number': $('#license_number').val(),
				'case': 'forget-password',
			}, function (data) {
				if (!data || !data.result) {
					return false;
				}

				$('.find-result-wrap').html(data.result.html);

				if (data.result.res == 'SUC') {
					alert('회원님의 이메일로 임시비밀번호가 발송 되었습니다.');
					timeCountStart();
				}
			}, true);
		}

		function timeCountStart() {
			if (pwTimer) {
				clearInterval(pwTimer);
			}

			let totalSeconds = 5 * 60;
			const $timer = $('.js-pw-timer');

			pwTimer = setInterval(function () {
				if (totalSeconds <= 0) {
					clearInterval(pwTimer);
					$('.find-result-wrap').empty();
					return;
				}

				totalSeconds--;
				let m = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
				let s = String(totalSeconds % 60).padStart(2, '0');
				$timer.text('노출되는 비밀번호는 5분 후 사라집니다.(00:' + m + ':' + s + ')');
			}, 1000);
		}
	</script>
@endsection
