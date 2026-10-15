@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/event.css') }}">
	<link rel="stylesheet" href="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/css/jquery.plupload.queue.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="ev-wrap type2">
				<div class="write-form-wrap">
					<form id="board-frm" onsubmit="return false;" data-sid="{{ $board->sid ?? 0 }}" data-case="board-{{ empty($board->sid) ? 'create' : 'update' }}">
						<fieldset>
							<legend class="hide">등록</legend>
							<div class="write-wrap">
								<ul>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 업데이트 범위</div>
										<div class="form-con">
											<div class="checkbox-wrap cst mt-10">
												@foreach($boardConfig['gubun']['item'] as $key => $val)
													<label for="share_{{ $key }}" class="checkbox-group">
														<input type="checkbox" name="gubun[]" id="share_{{ $key }}" value="{{ $key }}" {{ in_array($key, $selectedGubun) ? 'checked' : '' }}>{{ $val }}
													</label>
												@endforeach
											</div>
											<div class="help-text text-red mt-10">※ 선택한 메뉴에 동일한 게시글이 등록됩니다.</div>
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 행사명</div>
										<div class="form-con">
											<input type="text" name="subject" id="subject" class="form-item" value="{{ $board->subject ?? '' }}">
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 행사기간</div>
										<div class="form-con">
											<div class="radio-wrap cst mt-10">
												@foreach($boardConfig['options']['date_type'] as $key => $val)
													<label for="date_type_{{ $key }}" class="radio-group">
														<input type="radio" name="date_type" id="date_type_{{ $key }}" value="{{ $key }}" {{ ($board->date_type ?? '') == $key ? 'checked' : '' }}>{{ $val }}
													</label>
												@endforeach
											</div>
										</div>
									</li>
									<li class="event-date-row">
										<div class="form-tit"><strong class="required">*</strong> 행사일</div>
										<div class="form-con">
											<div class="form-group n2">
												<div class="form-group-text">
													<input type="text" name="event_sDate" id="event_sDate" class="form-item" value="{{ $eventStart }}" autocomplete="off" datepicker>
													<input type="text" name="event_sTime" id="event_sTime" class="form-item timepicker" value="{{ $eventStartTime }}" autocomplete="off">
													<span class="text eDate-display">~</span>
												</div>
												<div class="form-group-text eDate-display">
													<input type="text" name="event_eDate" id="event_eDate" class="form-item" value="{{ $eventEnd }}" autocomplete="off" datepicker>
													<input type="text" name="event_eTime" id="event_eTime" class="form-item timepicker" value="{{ $eventEndTime }}" autocomplete="off">
												</div>
											</div>
										</div>
									</li>
									<li>
										<div class="form-tit">장소</div>
										<div class="form-con">
											<input type="text" name="place" id="place" class="form-item" value="{{ $board->place ?? '' }}">
										</div>
									</li>
									<li>
										<div class="form-tit">홈페이지</div>
										<div class="form-con">
											<input type="text" name="link_url" id="link_url" class="form-item" placeholder="https://" value="{{ $board->link_url ?? '' }}">
										</div>
									</li>
									<li>
										<div class="form-tit"><strong class="required">*</strong> 노출 여부</div>
										<div class="form-con">
											<div class="radio-wrap cst">
												@foreach($boardConfig['options']['hide'] as $key => $val)
													<label for="hide_{{ $key }}" class="radio-group">
														<input type="radio" name="hide" id="hide_{{ $key }}" value="{{ $key }}" {{ ($board->hide ?? '') == $key ? 'checked' : '' }}>{{ $val }}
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
								</ul>
							</div>
							<div class="btn-wrap text-center">
								<button type="submit" class="btn btn-type1 color-type2">{{ empty($board->sid) ? '등록' : '수정' }}</button>
								<a href="{{ route('board', ['code' => $code]) }}" class="btn btn-type1 color-type1 btn-cancel">취소</a>
							</div>
						</fieldset>
					</form>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	@include('board.default-script')
	<script>
		const clearPicker = (id) => {
			const el = document.getElementById(id);
			if (el && el._flatpickr) {
				el._flatpickr.clear();
				return;
			}
			$('#' + id).val('');
		};
		const toggleEndDate = () => {
			const type = $('input[name=date_type]:checked').val();
			$('.event-date-row').toggle(type == 'D' || type == 'L');
			$('.eDate-display').toggle(type == 'L');
			if (type != 'L') {
				clearPicker('event_eDate');
				clearPicker('event_eTime');
			}
		};
		toggleEndDate();
		$(document).on('click', 'input[name=date_type]', toggleEndDate);
		flatpickr('.timepicker', {
			enableTime: true,
			noCalendar: true,
			dateFormat: 'H:i',
			time_24hr: true,
			allowInput: false,
			locale: 'ko',
		});
		$(document).on('click', '.btn-cancel', function (e) {
			e.preventDefault();
			if (confirm('게시글 작성을 취소 하시겠습니까?')) {
				history.back();
			}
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
			rules: {
				subject: { required: true },
				date_type: { required: true },
				event_sDate: { required: true },
				hide: { required: true },
			},
			messages: {
				subject: { required: '행사명을 입력해주세요.' },
				date_type: { required: '행사기간을 선택해주세요.' },
				event_sDate: { required: '행사일을 선택해주세요.' },
				hide: { required: '노출 여부를 선택해주세요.' },
			},
			submitHandler: function () {
				if ($('input[name="gubun[]"]:checked').length == 0) {
					alert('업데이트 범위를 선택해주세요.');
					return;
				}
				if ($('input[name=date_type]:checked').val() == 'L' && isEmpty($('#event_eDate').val())) {
					alert('행사 종료일을 선택해주세요.');
					return;
				}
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
