@extends('admin.layouts.popup-layout')

@section('addStyle')
	<link type="text/css" rel="stylesheet" href="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/css/jquery.plupload.queue.css') }}" />
@endsection

@section('contents')
	@php $mail = $mail ?? new \App\Models\MailList(); @endphp
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">메일 {{ empty($mail->sid) ? '등록' : '수정' }}</h3>
	</div>

	<form id="mail-frm" method="post" action="{{ route('mail.data') }}" data-sid="{{ $mail->sid ?? 0 }}" data-case="mail-{{ empty($mail->sid) ? 'create' : 'update' }}" data-send="N">
		<fieldset>
			<div class="write-wrap">
				<ul>
					<li>
						<div class="form-tit"><strong class="required">*</strong> 제목</div>
						<div class="form-con">
							<input type="text" name="subject" id="subject" value="{{ $mail->subject ?? '' }}" class="form-item">
						</div>
					</li>

					<li>
						<div class="form-tit"><strong class="required">*</strong> 보낸사람</div>
						<div class="form-con">
							<input type="text" name="sender_name" id="sender_name" value="{{ $mail->sender_name ?? '대한청각학회' }}" class="form-item">
						</div>
					</li>

					<li>
						<div class="form-tit"><strong class="required">*</strong> 보낸사람 이메일</div>
						<div class="form-con n2">
							<input type="text" name="sender_email" id="sender_email" value="{{ $mail->sender_email ?? 'kaudio2009@gmail.com' }}" class="form-item">
						</div>
					</li>

					<li>
						<div class="form-tit"><strong class="required">*</strong> 받는사람</div>
						<div class="form-con">
							<div class="radio-wrap cst">
								@foreach($mailConfig['send_type'] as $key => $val)
									<label for="send_type_{{ $key }}" class="radio-group">
										<input type="radio" name="send_type" id="send_type_{{ $key }}" value="{{ $key }}" {{ ($mail->send_type ?? '') == $key ? 'checked' : '' }}>
										{{ $val }}
									</label>
								@endforeach
							</div>
						</div>
					</li>


					<li style="display:{{ ($mail->send_type ?? '') == 1 ? '' : 'none' }};" id="level-li">
						<div class="form-tit"><strong class="required">*</strong> 발송대상</div>
						<div class="form-con">
							<div class="checkbox-wrap cst">
								<label for="level_all" class="checkbox-group">
									<input type="checkbox" id="level_all" {{ count($mail->level ?? []) == count(getConfig('user')['level']) ? 'checked' : '' }}>
									전체
								</label>

								@foreach(getConfig('user')['level'] ?? [] as $key => $val)
									<label for="level_{{ $key }}" class="checkbox-group">
										<input type="checkbox" name="level[]" id="level_{{ $key }}" value="{{ $key }}" {{ array_search($key, $mail->level ?? []) !== false ? 'checked' : '' }}>
										{{ $val }}
									</label>
								@endforeach
							</div>
						</div>
					</li>

					<li style="display:{{ ($mail->send_type ?? '') == 2 ? '' : 'none' }};" id="address-li">
						<div class="form-tit"><strong class="required">*</strong> 주소록</div>
						<div class="form-con">
							<select name="ma_sid" id="ma_sid" class="form-item">
								<option value="">주소록을 선택해주세요.</option>
								@foreach($address ?? [] as $row)
									<option value="{{ $row->sid }}" {{ ($mail->ma_sid ?? '') == $row->sid ? 'selected' : '' }}>{{ $row->title }}</option>
								@endforeach
							</select>
						</div>
					</li>

					<li style="display:{{ ($mail->send_type ?? '') == 9 ? '' : 'none' }};" id="test-li">
						<div class="form-tit"><strong class="required">*</strong> 테스트 이메일</div>
						<div class="form-con">
							<input type="text" name="test_email" id="test_email" value="{{ $mail->test_email ?? '' }}" class="form-item">
						</div>
					</li>

					<li>
						<div class="form-tit">버튼 사용</div>
						<div class="form-con">
							<div class="radio-wrap cst">
								@foreach($mailConfig['use_btn'] ?? [] as $key => $val)
									<label for="use_btn_{{ $key }}" class="radio-group">
										<input type="radio" name="use_btn" id="use_btn_{{ $key }}" value="{{ $key }}" {{ ($mail->use_btn ?? '') == $key ? 'checked' : '' }}>
										{{ $val }}
									</label>
								@endforeach
							</div>
						</div>
					</li>

					<li id="link-li" style="display: {{ in_array((string) ($mail->use_btn ?? ''), ['1', '2']) ? '' : 'none' }}">
						<div class="form-tit"><strong class="required">*</strong> URL</div>
						<div class="form-con">
							<input type="text" name="link_url" id="link_url" value="{{ $mail->link_url ?? '' }}" class="form-item">
						</div>
					</li>

					@if(!empty($mail->sid) && !$mail->files->isEmpty())
						<li>
							<div class="form-tit"> 첨부파일</div>
							<div class="form-con">
								<div class="radio-wrap cst">
									@foreach($mail->files as $key => $file)
										<div style="width: 100%;">
											<label for="plupload_file_del_{{ $key }}" class="checkbox-group">
												<input type="checkbox" name="plupload_file_del[]" id="plupload_file_del_{{ $key }}" value="{{ $file->sid }}">
												<b style="color: #e95d5d;">삭제</b> -
											</label>

											<a href="{{ $file->downloadUrl() }}">{{ $file->filename }} (다운 : {{ number_format($file->download) }})</a>
										</div>
									@endforeach
								</div>
							</div>
						</li>
					@endif

					<li>
						<div class="form-tit">파일첨부</div>
						<div class="form-con">
							<p style="margin-bottom: 8px;">20MB 이하의 파일만 첨부가능합니다. 최대 10개</p>
							<div id="mail-file-list">
								<div class="mail-file-row" style="margin-bottom: 6px;">
									<input type="file" class="js-mail-file">
									<span class="js-file-name">선택된 파일없음</span>
									<button type="button" class="btn btn-small color-type5 js-mail-file-del">삭제</button>
								</div>
							</div>
							<button type="button" class="btn btn-small color-type2" id="mail-file-add">추가</button>
							<input type="hidden" name="exclude_email" value="">
						</div>
					</li>

					<li>
						<div class="form-tit"><strong class="required">*</strong> 메일폼</div>
						<div class="form-con">
							<div class="radio-wrap cst">
								@foreach($mailConfig['form_template'] ?? [] as $key)
									<label for="template_{{ $key }}" class="radio-group">
										<input type="radio" name="template" id="template_{{ $key }}" value="{{ $key }}" {{ ($mail->template ?? '') == $key ? 'checked' : '' }}>
										{{ $mailConfig['admin_template'][$key]['name'] ?? $key }}
									</label>
								@endforeach
							</div>
						</div>
					</li>

					<li>
						<div class="form-con">
							<textarea name="contents" id="contents" class="tinymce">{{ $mail->contents ?? '' }}</textarea>
						</div>
					</li>
				</ul>
			</div>
		</fieldset>

		<div class="btn-wrap text-center">
			<button type="button" class="btn btn-type1 color-type1" id="mail-preview">미리보기</button>
			<button type="button" class="btn btn-type1 color-type3" id="mail-cancel">취소</button>
			<button type="submit" id="submit" style="display: none;">저장</button>
		</div>
	</form>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/tinymce/tinymce.min.js') }}"></script>
	<script src="{{ asset('plugins/plupload/2.3.6/plupload.full.min.js') }}"></script>
	<script src="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/jquery.plupload.queue.min.js') }}"></script>
	<script src="{{ asset('script/app/plupload-tinymce.common.js') }}?v={{ config('site.app.asset_version') }}"></script>

	<script>
		const form = '#mail-frm';
		const dataUrl = $(form).attr('action');
		const fileLimit = 10;
		let mailPreviewPopup = null;

		const notify = (message) => {
			if (mailPreviewPopup && !mailPreviewPopup.closed) {
				mailPreviewPopup.focus();
				mailPreviewPopup.alert(message);
				return;
			}
			alert(message);
		};

		window.mailPreviewSend = function (exclude) {
			$('input[name=exclude_email]').val(exclude || '');
			$(form).data('send', 'Y');
			$(form).trigger('submit');
		};

		$(document).on('change', '.js-mail-file', function () {
			const file = this.files[0];
			const $name = $(this).closest('.mail-file-row').find('.js-file-name');
			if (!file) {
				$name.text('선택된 파일없음');
				return;
			}
			if (file.size > 20 * 1024 * 1024) {
				alert('20MB 이하의 파일만 첨부가능합니다.');
				$(this).val('');
				$name.text('선택된 파일없음');
				return;
			}
			$name.text(file.name);
		});

		$('#mail-file-add').on('click', function () {
			const count = $('.js-mail-file').length + {{ !empty($mail->sid) ? $mail->files->count() : 0 }};
			if (count >= fileLimit) {
				alert('파일은 10개까지 등록할 수 있습니다.');
				return;
			}
			$('#mail-file-list').append(
				'<div class="mail-file-row" style="margin-bottom: 6px;">' +
				'<input type="file" class="js-mail-file"> ' +
				'<span class="js-file-name">선택된 파일없음</span> ' +
				'<button type="button" class="btn btn-small color-type5 js-mail-file-del">삭제</button>' +
				'</div>'
			);
		});

		$(document).on('click', '.js-mail-file-del', function () {
			const $rows = $('.mail-file-row');
			if ($rows.length <= 1) {
				const $row = $(this).closest('.mail-file-row');
				$row.find('.js-mail-file').val('');
				$row.find('.js-file-name').text('선택된 파일없음');
				return;
			}
			$(this).closest('.mail-file-row').remove();
		});

		$('#mail-cancel').on('click', function () {
			document.querySelector(form).reset();
			if (tinymce.get('contents')) {
				tinymce.get('contents').setContent('');
			}
			$('.js-file-name').text('선택된 파일없음');
			window.close();
		});

		$(document).on('change', 'input:radio[name=send_type]', function () {
			$('#test-li').hide();
			$('#test-li').find('input[type=text]').val('');

			$('#level-li').hide();
			$('#level-li').find('input[type=checkbox]').prop('checked', false);

			$('#address-li').hide();
			$('#address-li').find('select').val('');

			switch ($(this).val()) {
				case '1':
					$('#level-li').show();
					break;

				case '2':
					$('#address-li').show();
					break;

				case '9':
					$('#test-li').show();
					break;
			}
		});

		$(document).on('click', '#level_all', function() {
			const target = $("input:checkbox[name='level[]']");
			target.prop('checked', $(this).is(':checked'));
		});

		$(document).on('click', "input:checkbox[name='level[]']", function() {
			const target = $("#level_all");
			const levelLength = $("input:checkbox[name='level[]']").length;
			const levelCheckedLength = $("input:checkbox[name='level[]']:checked").length;

			target.prop('checked', (levelLength == levelCheckedLength));
		});

		$(document).on('change', "input[name=use_btn]", function() {
			const target = $('#link-li');

			if ($(this).val() == '9') {
				target.hide();
				target.find('input').val('');
			} else {
				target.show();
			}
		});

		$(document).on('click', '#mail-preview', function () {
			const subject = $('input[name=subject]');
			const template = $('input[name=template]');
			const use_btn = $('input[name=use_btn]');
			const link_url = $('input[name=link_url]');

			if (isEmpty(subject.val())) {
				alert('메일제목을 입력 해주세요.');
				subject.focus();
				return false;
			}

			if (!$('input[name=send_type]').is(':checked')) {
				alert('받는사람을 선택 해주세요.');
				return false;
			}

			if ($('input[name=send_type]:checked').val() == '1' && $("input[name='level[]']:checked").length == 0) {
				alert('발송대상을 선택 해주세요.');
				return false;
			}

			if ($('input[name=send_type]:checked').val() == '2' && isEmpty($("select[name='ma_sid']").val())) {
				alert('주소록을 선택 해주세요.');
				return false;
			}

			if ($('input[name=send_type]:checked').val() == '9') {
				if (isEmpty($("input[name='test_email']").val()) || !emailCheck($("input[name='test_email']").val())) {
					alert('테스트 이메일을 입력 해주세요.');
					$("input[name='test_email']").focus();
					return false;
				}
			}

			if (!template.is(':checked')) {
				alert('메일폼을 선택 해주세요.');
				template.focus();
				return false;
			}

			if (use_btn.is(':checked') && $('input[name=use_btn]:checked').val() != '9') {
				if (isEmpty(link_url.val())) {
					alert('링크를 입력 해주세요.');
					link_url.focus();
					return false;
				}
			}

			let tinyVal = tinymce.get('contents').getContent();
			// tinyVal = tinyVal.replace(/<[^>]*>?/g, ''); // html 태그 삭제
			tinyVal = tinyVal.replace(/\&nbsp;/g, ' '); // &nbsp 삭제

			if (isEmpty(tinyVal)) {
				alert('메일 내용을 입력 해주세요.');
				return false;
			}

			let ajaxData = newFormData(form);
			ajaxData.append('case', 'mail-upsert-preview');
			ajaxData.append('contents', tinymce.get('contents').getContent());

			$('.js-mail-file').each(function () {
				if (this.files[0]) {
					ajaxData.append('plupload[]', this.files[0].name);
				}
			});

			callbackMultiAjax(dataUrl, ajaxData, function (data, error) {
				if (data) {
					if (data.alert) {
						ajaxSuccessData(data);
					} else {
						const popupWidth = 1100;
						const popupHeight = 800;
						const popupY = (window.screen.height / 2) - (popupHeight / 2);
						const popupX = (window.screen.width / 2) - (popupWidth / 2);

						mailPreviewPopup = window.open('', 'mail-preview', 'status=no, height=' + popupHeight + ', width=' + popupWidth + ', left=' + popupX + ', top=' + popupY);
						mailPreviewPopup.document.open();
						mailPreviewPopup.document.write(data.html);
						mailPreviewPopup.document.close();
						bindPreviewPopup(mailPreviewPopup);
					}
				} else {
					console.log(error);
					// alert('Preview Error');
					// location.reload();
				}
			});
		});

		$(document).on('submit', form, function () {
			const subject = $('input[name=subject]');
			const sender_name = $('input[name=sender_name]');
			const sender_email = $('input[name=sender_email]');
			const send_type = $('input[name=send_type]');
			const template = $('input[name=template]');
			const use_btn = $('input[name=use_btn]');
			const link_url = $('input[name=link_url]');

			if (isEmpty(subject.val())) {
				notify('제목을 입력 해주세요.');
				subject.focus();
				return false;
			}

			if (isEmpty(sender_name.val())) {
				notify('발송자를 입력 해주세요.');
				sender_name.focus();
				return false;
			}

			if (isEmpty(sender_email.val())) {
				notify('발송 이메일을 입력 해주세요.');
				sender_email.focus();
				return false;
			}

			if (!emailCheck(sender_email.val())) {
				notify('올바른 이메일 형식이 아닙니다.');
				sender_email.focus();
				return false;
			}

			if (!send_type.is(':checked')) {
				notify('수신대상을 선택 해주세요.');
				send_type.focus();
				return false;
			}

			switch ($('input[name=send_type]:checked').val()) {
				case '1':
					if ($("input[name='level[]']:checked").length == 0) {
						notify('회원을 선택 해주세요.');
						$("input[name='level[]']").focus();
						return false;
					}

					break;

				case '2':
					if (isEmpty($("select[name='ma_sid']").val())) {
						notify('주소록을 선택 해주세요.');
						$("select[name='ma_sid']").focus();
						return false;
					}

					break;

				case '9':
					if (isEmpty($("input[name='test_email']").val())) {
						notify('테스트 이메일을 입력 해주세요.');
						$("input[name='test_email']").focus();
						return false;
					}

					if (!emailCheck($("input[name='test_email']").val())) {
						notify('올바른 이메일 형식이 아닙니다.');
						$("input[name='test_email']").focus();
						return false;
					}

					break;
			}

			if (!template.is(':checked')) {
				notify('메일폼을 선택 해주세요.');
				template.focus();
				return false;
			}

			if (use_btn.is(':checked') && $('input[name=use_btn]:checked').val() != '9') {
				if (isEmpty(link_url.val())) {
					notify('링크를 입력 해주세요.');
					link_url.focus();
					return false;
				}
			}

			let tinyVal = tinymce.get('contents').getContent();
			// tinyVal = tinyVal.replace(/<[^>]*>?/g, ''); // html 태그 삭제
			tinyVal = tinyVal.replace(/\&nbsp;/g, ' '); // &nbsp 삭제

			if (isEmpty(tinyVal)) {
				notify('메일 내용을 입력 해주세요.');
				return false;
			}

			uploadMailFiles(function () {
				mailSubmit();
			});

			return false;
		});

		const uploadMailFiles = (done) => {
			const files = [];
			$('.js-mail-file').each(function () {
				if (this.files[0]) {
					files.push(this.files[0]);
				}
			});

			plupladFile = [];

			if (files.length == 0) {
				done();
				return;
			}

			let left = files.length;
			let failed = false;
			spinnerShow();

			$.each(files, function (_, file) {
				const formData = new FormData();
				formData.append('file', file);
				formData.append('directory', encryptAction('{{ $mailConfig['directory'] }}'));

				$.ajax({
					url: '/common/plUpload',
					type: 'POST',
					data: formData,
					dataType: 'json',
					processData: false,
					contentType: false,
					success: function (res) {
						if (failed) {
							return;
						}
						if (typeof res === 'string') {
							try {
								res = JSON.parse(res);
							} catch (e) {
								res = null;
							}
						}
						if (res && res.alert && res.alert.msg) {
							failed = true;
							spinnerHide();
							notify(res.alert.msg);
							return;
						}
						if (!res || !res.realfile || !res.filename) {
							failed = true;
							spinnerHide();
							notify('파일 업로드 실패');
							return;
						}
						plupladFile.push({
							filename: res.filename,
							realfile: res.realfile
						});
						left--;
						if (left == 0) {
							spinnerHide();
							done();
						}
					},
					error: function (xhr) {
						if (failed) {
							return;
						}
						failed = true;
						spinnerHide();
						const message = xhr.responseJSON && xhr.responseJSON.alert ? xhr.responseJSON.alert.msg : '';
						notify(message || '파일 업로드 실패');
					}
				});
			});
		};

		const mailSubmit = () => {
			let ajaxData = newFormData(form);
			ajaxData.append('send', $(form).data('send') || 'N');
			ajaxData.append('contents', tinymce.get('contents').getContent());
			ajaxData.append('plupload_file', JSON.stringify(plupladFile));
			if (!$('input[name=use_btn]').is(':checked')) {
				ajaxData.append('use_btn', '9');
			}

			callbackMultiAjax(dataUrl, ajaxData, function (data, error) {
				if (!data) {
					notify('발송에 실패했습니다.');
					return;
				}

				const alertData = data.alert || {};
				const closing = data.winClose || alertData.winClose;

				if (alertData.msg) {
					notify(alertData.msg);
				}

				if (!closing) {
					return;
				}

				if (mailPreviewPopup && !mailPreviewPopup.closed) {
					mailPreviewPopup.close();
				}

				if (closing.reload && window.opener && !window.opener.closed) {
					window.opener.location.reload();
				}

				window.close();
			});
		};

		const bindPreviewPopup = (popup) => {
			if (!popup || !popup.document) {
				return;
			}
			const doc = popup.document;
			const sendBtn = doc.getElementById('preview-send');
			const closeBtn = doc.getElementById('preview-close');
			if (sendBtn) {
				sendBtn.onclick = function () {
					if (!popup.confirm('메일을 발송 하시겠습니까?')) {
						return;
					}
					const removed = doc.getElementById('removed-email');
					window.mailPreviewSend(removed ? removed.value : '');
				};
			}
			if (closeBtn) {
				closeBtn.onclick = function () {
					popup.close();
				};
			}
			$(doc).on('click', '.js-receiver-del', function () {
				const email = $(this).data('email');
				const row = this.closest('tr');
				if (row) {
					row.parentNode.removeChild(row);
				}
				const box = doc.getElementById('removed-email');
				if (box) {
					box.value = box.value == '' ? email : box.value + ',' + email;
				}
				const rows = doc.querySelectorAll('.receiver-row');
				const total = doc.getElementById('receiver-total');
				if (total) {
					total.textContent = rows.length;
				}
				rows.forEach(function (item, index) {
					item.cells[0].textContent = index + 1;
				});
			});
		}
	</script>
@endsection
