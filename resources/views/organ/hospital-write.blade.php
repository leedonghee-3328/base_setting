@extends('layouts.web-layout')

@section('addStyle')
	<link href="{{ asset('assets/css/board_notice.css') }}" rel="stylesheet">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox search-hospital-conbox inner-layer">
			<div id="board" class="board-wrap board-notice-type1">
				<div class="board-write">
					<div class="write-form-wrap">
						<form id="hospital-form" action="" method="post" onsubmit="return false;" data-sid="{{ $hospital->sid ?? '' }}" data-case="hospital-{{ empty($hospital->sid) ? 'create' : 'update' }}">
							<fieldset>
								<legend class="hide">글쓰기</legend>
								<div class="write-wrap">
									<ul>
										<li>
											<div class="form-tit"><strong class="required">*</strong> 병원명</div>
											<div class="form-con">
												<input type="text" name="name" id="name" class="form-item" value="{{ $hospital->name ?? '' }}">
											</div>
										</li>
										<li>
											<div class="form-tit">대표 E-mail</div>
											<div class="form-con">
												<input type="text" name="email" id="email" class="form-item" value="{{ $hospital->email ?? '' }}">
											</div>
										</li>
										<li>
											<div class="form-tit"><strong class="required">*</strong> 병원주소</div>
											<div class="form-con">
												<div class="form-group has-btn">
													<input type="text" name="zipcode" id="zipcode" class="form-item w-40p" value="{{ $hospital->zipcode ?? '' }}" onclick="callPostCode(''); return false;" readonly>
													<button type="button" class="btn btn-small color-type3" onclick="callPostCode(''); return false;">우편번호 검색</button>
												</div>
												<div class="form-group mt-10">
													<input type="text" name="address" id="address" class="form-item" value="{{ $hospital->address ?? '' }}">
												</div>
											</div>
										</li>
										<li>
											<div class="form-tit"><strong class="required">*</strong> 대표전화</div>
											<div class="form-con">
												<input type="text" name="tel" id="tel" class="form-item" value="{{ $hospital->tel ?? '' }}" maxlength="13" phoneHyphen>
											</div>
										</li>
										<li>
											<div class="form-tit">의국전화</div>
											<div class="form-con">
												<input type="text" name="office_tel" id="office_tel" class="form-item" value="{{ $hospital->office_tel ?? '' }}" maxlength="13" phoneHyphen>
											</div>
										</li>
										<li>
											<div class="form-tit">비서전화</div>
											<div class="form-con">
												<input type="text" name="secretary_tel" id="secretary_tel" class="form-item" value="{{ $hospital->secretary_tel ?? '' }}" maxlength="13" phoneHyphen>
											</div>
										</li>
										<li>
											<div class="form-tit">외래전화</div>
											<div class="form-con">
												<input type="text" name="clinic_tel" id="clinic_tel" class="form-item" value="{{ $hospital->clinic_tel ?? '' }}" maxlength="13" phoneHyphen>
											</div>
										</li>
										<li>
											<div class="form-tit">FAX</div>
											<div class="form-con">
												<input type="text" name="fax" id="fax" class="form-item" value="{{ $hospital->fax ?? '' }}" maxlength="13" phoneHyphen>
											</div>
										</li>
									</ul>
								</div>
								<div class="btn-wrap text-center">
									<a href="{{ route('hospital.index') }}" class="btn btn-board btn-cancel">취소</a>
									<button type="button" id="hospital-submit" class="btn btn-board {{ empty($hospital->sid) ? 'btn-write' : 'btn-modify' }}">{{ empty($hospital->sid) ? '등록' : '수정' }}</button>
								</div>
							</fieldset>
						</form>
					</div>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/postcode/postcode.v2.js') }}"></script>
	<script>
		const form = '#hospital-form';
		const dataUrl = '{{ route('hospital.data') }}';

		$(document).on('click', '#hospital-submit', function () {
			const checks = [
				{ fail: isEmpty($('#name').val()), msg: '병원명을 입력해주세요.', focus: '#name' },
				{ fail: isEmpty($('#zipcode').val()), msg: '병원주소를 입력해주세요.', focus: '#zipcode' },
				{ fail: isEmpty($('#address').val()), msg: '병원주소를 입력해주세요.', focus: '#address' },
				{ fail: isEmpty($('#tel').val()), msg: '대표전화를 입력해주세요.', focus: '#tel' }
			];

			for (let i = 0; i < checks.length; i++) {
				if (checks[i].fail) {
					alert(checks[i].msg);
					$(checks[i].focus).focus();
					return false;
				}
			}

			callAjax(dataUrl, formSerialize(form));
		});
	</script>
@endsection
