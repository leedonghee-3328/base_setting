@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="find-wrap">
				<div class="sub-tab-wrap">
					<ul class="sub-tab-menu type2">
						<li><a href="{{ route('findId') }}">아이디 찾기</a></li>
						<li class="on"><a href="{{ route('findPw') }}">비밀번호 찾기</a></li>
					</ul>
				</div>

				<div class="find-form">
					<form id="forget-frm" action="" method="post" onsubmit="return false;">
						<fieldset>
							<legend class="hide">비밀번호 찾기</legend>
							<div class="find-tit-wrap">
								<span class="icon">
									<img src="/assets/image/sub/ic_find_pw.png" alt="">
								</span>
								<h3 class="find-tit">비밀번호 찾기</h3>
								<ul class="list-type list-type-dot">
									<li>아이디와 이름을 입력해 주세요.</li>
									<li>입력하신 정보가 정확히 일치하면, 가입 당시 기재하셨던 이메일로 임시 비밀번호를 보내드립니다.</li>
								</ul>
							</div>
							<div class="input-box">
								<input type="text" name="user_id" id="user_id" class="form-item" placeholder="아이디를 입력하세요.">
								<input type="text" name="name_kr" id="name_kr" class="form-item" placeholder="이름을 입력하세요.">
							</div>
							<div class="btn-wrap">
								<button type="submit" class="btn btn-find">비밀번호 찾기 <img src="/assets/image/sub/ic_btn_find.png" alt=""></button>
							</div>
							<div id="pw-result" class="find-result-con" style="display: none;">
								<span id="pw-name"></span>님의 초기화 비밀번호는 <span class="text-red" id="temp-password"></span>입니다. <br>
								노출되는 비밀번호는 5분 후 사라집니다. <span class="text-blue" id="pw-timer">(00:05:00)</span>
								<div class="btn-wrap text-center">
									<button type="button" id="pw-copy" class="btn btn-signup">비밀번호 복사</button>
								</div>
							</div>
							<div id="find-empty" class="find-result-con no-result" style="display: none;">
								일치하는 정보가 없습니다. 가입 정보를 다시 확인 해주세요.
								<div class="btn-wrap text-center">
									<a href="{{ route('join') }}" class="btn btn-signup">회원가입 <span class="icon"><i class="fa-solid fa-chevron-right"></i></span></a>
								</div>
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
				user_id: {
					isEmpty: true,
				},
				name_kr: {
					isEmpty: true,
				},
			},
			messages: {
				user_id: {
					isEmpty: '아이디를 입력해주세요.',
				},
				name_kr: {
					isEmpty: '이름을 입력해주세요.',
				},
			},
			submitHandler: function () {
				findPassword();
			}
		});

		const findPassword = () => {
			const ajaxData = {
				'user_id': $('#user_id').val(),
				'name_kr': $('#name_kr').val(),
				'case': 'forget-password',
			};

			callbackAjax(dataUrl, ajaxData, function (data) {
				if (!data) {
					return;
				}
				if (!data.result) {
					ajaxSuccessData(data);
					return;
				}

				$('#pw-result').hide();
				$('#find-empty').hide();

				if (data.result.res == 'NOT') {
					$('#find-empty').show();
					return;
				}

				alert('회원 인증에 성공하였습니다. 가입하신 이메일로 전송된 메일을 확인해 주세요.');
				$('#pw-name').text(data.result.name || '');
				$('#temp-password').text(data.result.password || '');
				$('#pw-result').show();
				startPwTimer();
			}, true);
		};

		$('#pw-copy').on('click', function () {
			const text = $('#temp-password').text();
			if (text == '') {
				return;
			}

			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(text).then(function () {
					alert('비밀번호가 복사되었습니다.');
				}).catch(function () {
					copyPassword(text);
				});
				return;
			}

			copyPassword(text);
		});

		function copyPassword(text) {
			const input = $('<input>').val(text).appendTo('body');
			input[0].select();
			let copied = false;
			try {
				copied = document.execCommand('copy');
			} catch (e) {
				copied = false;
			}
			input.remove();
			alert(copied ? '비밀번호가 복사되었습니다.' : '비밀번호 복사에 실패했습니다.');
		}

		function startPwTimer() {
			if (pwTimer) {
				clearInterval(pwTimer);
			}

			let totalSeconds = 5 * 60;
			$('#pw-timer').text('(00:05:00)');

			pwTimer = setInterval(function () {
				totalSeconds--;

				if (totalSeconds <= 0) {
					clearInterval(pwTimer);
					pwTimer = null;
					$('#temp-password').text('');
					$('#pw-result').hide();
					return;
				}

				const h = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
				const m = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
				const s = String(totalSeconds % 60).padStart(2, '0');
				$('#pw-timer').text('(' + h + ':' + m + ':' + s + ')');
			}, 1000);
		}
	</script>
@endsection
