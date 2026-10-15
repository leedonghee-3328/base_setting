@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_brochure.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-brochure-type2">
				<div class="board-write">
					<div class="write-form-wrap">
						<form id="board-frm" onsubmit="return false;" data-sid="{{ $board->sid ?? 0 }}" data-case="board-{{ empty($board->sid) ? 'create' : 'update' }}">
							<fieldset>
								<legend class="hide">글쓰기</legend>
								<div class="write-contop text-right">
									<div class="help-text"><strong class="required">*</strong> 표시는 필수입력 항목입니다.</div>
								</div>
								<ul class="write-wrap">
									<li>
										<div class="form-tit"><strong class="required">*</strong> 년도/월</div>
										<div class="form-con">
											<select name="event_sDate" id="event_sDate" class="form-item">
												@foreach($webzineYears as $year)
													<option value="{{ $year }}-01-01" {{ $webzineYear == $year ? 'selected' : '' }}>{{ $year }}</option>
												@endforeach
											</select>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 호</div>
										<div class="form-con">
											<input type="text" name="subject" id="subject" class="form-item" value="{{ $board->subject ?? '' }}">
										</div>
									</li>
									<li>
										<div class="form-tit">썸네일</div>
										<div class="form-con">
											<div class="filebox">
												<input class="upload-name form-item" id="thumbnail_name" value="{{ $board->thumbnail_filename ?? '' }}" placeholder="파일첨부" readonly>
												<label for="thumbnail">파일찾기</label>
												<input type="file" name="thumbnail" id="thumbnail" class="file-upload" accept=".jpg,.jpeg,.png,.gif,.webp">
												<input type="hidden" name="thumbnail_del" id="thumbnail_del" value="">
												@if(!empty($board->thumbnail_filename))
													<div class="attach-file">
														<a href="{{ asset($board->thumbnail_realfile) }}" target="_blank" class="link">{{ $board->thumbnail_filename }}</a>
														<a href="javascript:;" class="btn-file-delete text-red">X</a>
													</div>
												@endif
											</div>
											<div class="help-text mt-10">* 썸네일 크기(권장) : 가로 335 x 세로 422</div>
										</div>
									</li>
									<li>
										<div class="form-tit">URL</div>
										<div class="form-con">
											<input type="text" name="link_url" id="link_url" class="form-item" placeholder="https://" value="{{ $board->link_url ?? '' }}">
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 공개 여부</div>
										<div class="form-con">
											<div class="radio-wrap cst">
												@foreach($boardConfig['options']['hide'] as $key => $val)
													<label for="hide_{{ $key }}" class="radio-group">
														<input type="radio" name="hide" id="hide_{{ $key }}" value="{{ $key }}" {{ ($board->hide ?? 'N') == $key ? 'checked' : '' }}>{{ $val }}
													</label>
												@endforeach
											</div>
										</div>
									</li>
								</ul>
								<div class="btn-wrap text-center">
									<button type="submit" class="btn btn-board btn-write">{{ empty($board->sid) ? '등록' : '수정' }}</button>
									<a href="{{ route('board', ['code' => $code]) }}" class="btn btn-board btn-cancel">취소</a>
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
	@include('board.default-script')
	<script>
		$(document).on('click', '.btn-cancel', function (e) {
			e.preventDefault();
			if (confirm('게시글 작성을 취소하시겠습니까?')) {
				location.replace('{{ route('board', ['code' => $code]) }}');
			}
		});
		$(document).on('change', '#thumbnail', function () {
			var name = $(this).val().split('\\').pop();
			var ext = name.split('.').pop().toLowerCase();
			if (name && $.inArray(ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) < 0) {
				alert('이미지 파일만 업로드 가능합니다.');
				$(this).val('');
				$('#thumbnail_name').val('');
				return;
			}
			$('#thumbnail_name').val(name);
		});
		$(document).on('click', '.btn-file-delete', function () {
			$('#thumbnail_del').val('Y');
			$('#thumbnail_name').val('');
			$(this).closest('.attach-file').remove();
		});
		$('#board-frm').validate({
			onkeyup: false,
			onclick: false,
			onfocusout: false,
			rules: { subject: { required: true }, event_sDate: { required: true }, hide: { required: true } },
			messages: {
				subject: { required: '호를 입력해주세요.' },
				event_sDate: { required: '년도를 선택해주세요.' },
				hide: { required: '공개 여부를 선택해주세요.' },
			},
			submitHandler: function () {
				callMultiAjax(dataUrl, newFormData(boardForm));
			},
		});
	</script>
@endsection
