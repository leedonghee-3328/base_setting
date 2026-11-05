@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_gallery.css') }}">
	<link rel="stylesheet" href="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/css/jquery.plupload.queue.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-gallery-type1">
				<div class="board-write">
					<div class="write-form-wrap">
						<form id="board-frm" onsubmit="return false;" data-sid="{{ $board->sid ?? 0 }}" data-case="board-{{ empty($board->sid) ? 'create' : 'update' }}">
							<fieldset>
								<legend class="hide">글쓰기</legend>
								<div class="write-wrap">
									<ul>
										<li>
											<div class="form-tit"><strong class="required">*</strong> 제목</div>
											<div class="form-con">
												<input type="text" name="subject" id="subject" class="form-item" value="{{ $board->subject ?? '' }}">
											</div>
										</li>
										<li>
											<div class="form-tit">대표 이미지</div>
											<div class="form-con">
												<div class="filebox">
													<input class="upload-name form-item" id="thumbnail_name" value="{{ $board->thumbnail_filename ?? '' }}" placeholder="파일첨부" readonly>
													<label for="thumbnail">파일찾기</label>
													<input type="file" name="thumbnail" id="thumbnail" class="file-upload">
													<input type="hidden" name="thumbnail_del" id="thumbnail_del" value="">
													@if(!empty($board->thumbnail_filename))
														<div class="attach-file">
															<a href="{{ asset($board->thumbnail_realfile) }}" target="_blank" class="link">{{ $board->thumbnail_filename }}</a>
															<a href="javascript:;" class="btn-file-delete text-red">X</a>
														</div>
													@endif
												</div>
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
										<li>
											<div class="form-con">
												<textarea name="contents" id="contents" class="tinymce">{{ $board->contents ?? '' }}</textarea>
											</div>
										</li>
										<li>
											<div class="form-con">
												<div id="plupload"></div>
											</div>
										</li>
										@if(($board->files_count ?? 0) > 0)
											<li>
												<div class="form-tit">첨부파일</div>
												<div class="form-con">
													@foreach($board->files as $key => $file)
														<div style="display: flex; align-items: center">
															<input type="checkbox" name="plupload_file_del[]" id="plupload_file_del{{ $key }}" value="{{ $file->sid }}">
															<label for="plupload_file_del{{ $key }}" style="margin-left: 0.3rem; margin-right: 0.5rem;"> 삭제 - </label>
															<a href="{{ $file->downloadUrl() }}">{{ $file->filename }}</a>
															<span style="margin-left: 0.3rem;">(다운 : {{ number_format($file->download) }})</span>
														</div>
													@endforeach
												</div>
											</li>
										@endif
									</ul>
								</div>
								<div class="btn-wrap text-center">
									<a href="{{ !empty($board->sid) ? route('board.view', ['code' => $code, 'sid' => $board->sid]) : route('board', ['code' => $code]) }}" class="btn btn-board btn-cancel">취소</a>
									<button type="submit" class="btn btn-board btn-write">{{ empty($board->sid) ? '등록' : '수정' }}</button>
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
			if (confirm('작성을 취소하시겠습니까?')) {
				location.replace('{{ !empty($board->sid) ? route('board.view', ['code' => $code, 'sid' => $board->sid]) : route('board', ['code' => $code]) }}');
			}
		});
		$(document).on('change', '#thumbnail', function () {
			$('#thumbnail_name').val($(this).val().split('\\').pop());
		});
		$(document).on('click', '.btn-file-delete', function () {
			$('#thumbnail_del').val('Y');
			$('#thumbnail_name').val('');
			$(this).closest('.attach-file').remove();
		});
		pluploadInit({
			multipart_params: { directory: boardConfig.directory },
			filters: { max_file_size: '20mb' },
		});
		const boardSubmit = () => {
			const ajaxData = newFormData(boardForm);
			ajaxData.append('contents', tinymce.get('contents').getContent());
			ajaxData.append('plupload_file', JSON.stringify(plupladFile));
			callMultiAjax(dataUrl, ajaxData);
		};
		$('#board-frm').validate({
			onkeyup: false,
			onclick: false,
			onfocusout: false,
			rules: { subject: { required: true }, hide: { required: true } },
			messages: { subject: { required: '제목을 입력해주세요.' }, hide: { required: '공개 여부를 선택해주세요.' } },
			submitHandler: function () {
				const queue = $('#plupload').pluploadQueue();
				const fileCnt = queue.files.length - previousUploadedFilesCount;
				if (fileCnt > 0) {
					spinnerShow();
					queue.start();
					queue.bind('UploadComplete', function (up) {
						spinnerHide();
						if (queue.total.failed !== 0) {
							alert('파일 업로드 실패');
							location.reload();
							return;
						}
						previousUploadedFilesCount = up.files.length;
						boardSubmit();
					});
					return;
				}
				boardSubmit();
			},
		});
	</script>
@endsection
