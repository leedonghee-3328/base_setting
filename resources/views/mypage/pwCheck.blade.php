@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="write-form-wrap">
				<form id="forget-frm" action="" method="post" onsubmit="return false;" data-case="check-pw">
					<input type="hidden" name="user_sid" value="{{ $user->sid ?? 0 }}" readonly>
					<fieldset>
						<legend class="hide">개인정보 관리</legend>
						<div class="myinfo-form">
							<div class="text-conbox text-center">
								<img src="{{ asset('assets/image/sub/ic_myinfo01.png') }}" alt="">
								<p>
									안전한 개인정보 확인을 위하여 <br>
									접속하신 계정의 비밀번호를 입력해주시기 바랍니다.
								</p>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit">아이디</div>
										<div class="form-con">{{ $user->uid ?? '' }}</div>
									</li>
									<li>
										<div class="form-tit">비밀번호</div>
										<div class="form-con">
											<input type="password" name="password" id="password" class="form-item">
										</div>
									</li>
								</ul>
							</div>
							<div class="btn-wrap text-center">
								<a href="{{ route('mypage.intro') }}" class="btn btn-type1 color-type1">취소</a>
								<button type="submit" class="btn btn-type1 color-type2">확인</button>
							</div>
						</div>
					</fieldset>
				</form>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script>
		const frm = '#forget-frm';
		const dataUrl = '{{ route('mypage.data') }}';

		$(document).on('submit', frm, function () {
			if (isEmpty($('#password').val())) {
				alert('비밀번호를 입력해주세요.');
				$('#password').focus();
				return false;
			}
			callMultiAjax(dataUrl, newFormData(frm));
			return false;
		});
	</script>
@endsection
