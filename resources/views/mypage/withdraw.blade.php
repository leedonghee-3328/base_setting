@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="write-form-wrap">
				<form id="register-frm" action="" method="post" onsubmit="return false;" data-case="withdraw-create" data-sid="{{ $user->sid ?? 0 }}">
					<fieldset>
						<legend class="hide">회원탈퇴</legend>
						<div class="withdrawal-form">
							<div class="bg-box bg-img-box">
								<img src="{{ asset('assets/image/sub/ic_withdrawal.png') }}" alt="">
								<div class="text-wrap">
									<strong class="tit">탈퇴 신청 전 아래 사항을 반드시 확인해주세요.</strong>
									<ul class="list-type list-type-dot">
										<li>회원탈퇴 시 대한청각학회 홈페이지 내 모든 정보가 삭제 되며, 이후 복구가 불가능 합니다.</li>
										<li>본인이 직접 신청하셔야 하며, 회원 DB에 있는 정보와 일치하여야만 탈퇴가 가능 합니다.</li>
										<li>회원 탈퇴 후, 게시판형 서비스에 등록한 글은 삭제되지 않고 유지됩니다. 게시물 삭제를 원하는 경우 반드시 삭제 처리 후 탈퇴해주시기 바랍니다.</li>
									</ul>
								</div>
							</div>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit">아이디</div>
										<div class="form-con">
											<input type="text" class="form-item" value="{{ $user->uid ?? '' }}" readonly>
										</div>
									</li>
									<li>
										<div class="form-tit">이름</div>
										<div class="form-con">
											<input type="text" class="form-item" value="{{ $user->name_kr ?? '' }}" readonly>
										</div>
									</li>
									<li>
										<div class="form-tit">이메일</div>
										<div class="form-con">
											<input type="text" class="form-item" value="{{ $user->email ?? '' }}" readonly>
										</div>
									</li>
								</ul>
							</div>
							<div class="btn-wrap text-center">
								<button type="submit" class="btn btn-type1 color-type6">회원탈퇴 신청</button>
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
		const form = '#register-frm';
		const dataUrl = '{{ route('mypage.data') }}';

		$(document).on('submit', form, function () {
			if (!confirm('회원탈퇴 신청을 하시면 모든 정보가 삭제되며, 이후 복구가 어렵습니다. 회원탈퇴 신청을 하시겠습니까?')) {
				return false;
			}
			callMultiAjax(dataUrl, newFormData(form));
			return false;
		});
	</script>
@endsection
