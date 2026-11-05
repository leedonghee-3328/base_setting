@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_accordion.css') }}">
	<link type="text/css" rel="stylesheet" href="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/css/jquery.plupload.queue.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	@php
		$sid = optional($board)->sid ?? 0;
		$category = optional($board)->category ?? request()->category ?? '1';
		$hide = optional($board)->hide ?? 'N';
	@endphp

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-accordion-type1">
				<div class="board-write">
					<div class="write-form-wrap">
						<form id="board-frm" onsubmit="return false;" data-sid="{{ $sid }}" data-case="board-{{ empty($sid) ? 'create' : 'update' }}">
							<fieldset>
								<legend class="hide">글쓰기</legend>
								<input type="hidden" name="category" value="{{ $category }}">
								<div class="write-contop text-right">
									<div class="help-text"><strong class="required">*</strong> 표시는 필수입력 항목입니다.</div>
								</div>
								<ul class="write-wrap">
									<li>
										<div class="form-tit"><strong class="required">*</strong> 제목</div>
										<div class="form-con">
											<input type="text" name="subject" id="subject" class="form-item" value="{{ optional($board)->subject }}">
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 공개 여부</div>
										<div class="form-con">
											<div class="radio-wrap cst">
												@foreach($boardConfig['options']['hide'] as $key => $val)
													<label for="hide_{{ $key }}" class="radio-group">
														<input type="radio" name="hide" id="hide_{{ $key }}" value="{{ $key }}" {{ $hide == $key ? 'checked' : '' }}>
														{{ $val }}
													</label>
												@endforeach
											</div>
										</div>
									</li>
									<li>
										<div class="form-con">
											<textarea name="contents" id="contents" class="tinymce">{{ optional($board)->contents }}</textarea>
										</div>
									</li>
									@if($sid && optional($board)->files_count > 0)
										<li>
											<div class="form-tit">첨부파일</div>
											<div class="form-con">
												@foreach($board->files as $key => $file)
													<div style="display: flex; align-items: center">
														<input type="checkbox" name="plupload_file_del[]" id="plupload_file_del{{ $key }}" value="{{ $file->sid }}">
														<label for="plupload_file_del{{ $key }}" style="margin-left: 0.3rem; margin-right: 0.5rem;">삭제 -</label>
														<a href="{{ $file->downloadUrl() }}">{{ $file->filename }}</a>
														<span style="margin-left: 0.3rem;">(다운 : {{ number_format($file->download ?? 0) }})</span>
													</div>
												@endforeach
											</div>
										</li>
									@endif
									<li>
										<div class="form-con">
											<div id="plupload"></div>
										</div>
									</li>
								</ul>
								<div class="btn-wrap text-center">
									<button type="submit" class="btn btn-board btn-write">{{ empty($sid) ? '등록' : '수정' }}</button>
									<a href="{{ route('board', ['code' => $code, 'category' => $category]) }}" class="btn btn-board btn-cancel">취소</a>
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
		defaultVaildation();

		if (boardConfig.use.plupload) {
			pluploadInit({
				multipart_params: {
					directory: boardConfig.directory,
				},
				filters: {
					max_file_size: '20mb'
				},
			});
		}

		$(boardForm).validate({
			ignore: ['contents'],
			rules: {
				subject: {
					isEmpty: true,
				},
				hide: {
					checkEmpty: true,
				},
			},
			messages: {
				subject: {
					isEmpty: '제목을 입력해주세요.',
				},
				hide: {
					checkEmpty: '공개여부를 체크해주세요.',
				},
			},
			submitHandler: function () {
				if (boardConfig.use.plupload) {
					const plupload_queue = $('#plupload').pluploadQueue();
					let fileCnt = plupload_queue.files.length - previousUploadedFilesCount;

					if (fileCnt > 0) {
						spinnerShow();
						plupload_queue.start();
						plupload_queue.bind('UploadComplete', function (up) {
							spinnerHide();

							if (plupload_queue.total.failed !== 0) {
								alert('파일 업로드 실패');
								location.reload();
								return false;
							}

							previousUploadedFilesCount = up.files.length;
							boardSubmit();
						});

						return false;
					}
				}

				boardSubmit();
			}
		});

		const boardSubmit = () => {
			let ajaxData = newFormData(boardForm);
			ajaxData.append('contents', tinymce.get('contents').getContent());

			if (boardConfig.use.plupload) {
				ajaxData.append('plupload_file', JSON.stringify(plupladFile));
			}

			callMultiAjax(dataUrl, ajaxData);
		};
	</script>
@endsection
