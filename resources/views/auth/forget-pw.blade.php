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
								<h3 class="login-tit">비밀번호 찾기</h3>
								<p>
									아이디와 이름을 입력해 주세요.<br>
									입력하신 정보가 정확히 일치하면, 가입 당시 기재 하셨던 이메일로 초기화된 비밀번호를 보내드립니다.
								</p>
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
							<div class="btn-wrap text-center find-action-wrap">
								<button type="submit" class="btn btn-type1 color-type1 w-100p btn-find-pw">비밀번호 찾기</button>
								<div class="find-result-wrap"></div>
							</div>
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

		$(document).on('click', '.btn-copy-pw', function () {
			copyTempPassword($(this).attr('data-password'));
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

				const resultHtml = data.result.html || '';

				if (data.result.res == 'SUC') {
					$('.btn-find-pw').hide();
					$('.find-result-wrap').html(resultHtml);
					alert('회원님의 이메일로 임시비밀번호가 발송 되었습니다.');
					timeCountStart();
					return;
				}

				$('.btn-find-pw').show();
				$('.find-result-wrap').html(resultHtml);
			}, true);
		}

		const copyTempPassword = (password) => {
			if (!password) {
				return;
			}

			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(password).then(function () {
					alert('비밀번호가 복사되었습니다.');
				}).catch(function () {
					fallbackCopyTempPassword(password);
				});
				return;
			}

			fallbackCopyTempPassword(password);
		}

		const fallbackCopyTempPassword = (password) => {
			const $temp = $('<textarea>').val(password).appendTo('body').select();
			document.execCommand('copy');
			$temp.remove();
			alert('비밀번호가 복사되었습니다.');
		}

		function timeCountStart() {
			if (pwTimer) {
				clearInterval(pwTimer);
			}

			let totalSeconds = 5 * 60;
			const $timer = $('.js-pw-timer');

			const renderTimer = () => {
				let m = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
				let s = String(totalSeconds % 60).padStart(2, '0');
				$timer.text('노출되는 비밀번호는 5분 후 사라집니다.(00:' + m + ':' + s + ')');
			};

			renderTimer();

			pwTimer = setInterval(function () {
				totalSeconds--;

				if (totalSeconds <= 0) {
					clearInterval(pwTimer);
					$('.find-result-wrap').empty();
					$('.btn-find-pw').show();
					return;
				}

				renderTimer();
			}, 1000);
		}
	</script>
@endsection
