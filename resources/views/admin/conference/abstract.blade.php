@extends('admin.conference.popup.abstract-layout')

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ $conference->name }} 초록 수정</h3>
	</div>
	<p class="help-text text-red" style="margin-bottom: 16px;">비밀번호를 비우면 기존 비밀번호가 유지됩니다. 저장해도 완료 메일은 발송되지 않습니다.</p>
	<div class="write-form-wrap type-abst">
		<form id="absForm" method="post" onsubmit="return false;" data-case="abstract-save" data-sid="{{ $conference->sid }}" data-entry="{{ $entry->sid }}">
			@include('event.abstract.fields')
			<div class="btn-wrap text-center">
				<a href="javascript:void(0);" id="abs-cancel" class="btn btn-type1 color-type6">취소</a>
				<button type="button" id="abs-preview" class="btn btn-type1 color-type3">저장</button>
			</div>
		</form>
	</div>
@endsection

@section('addScript')
	<script src="{{ asset('plugins/tinymce/tinymce.min.js') }}"></script>
	<script>
		const absDataUrl = '{{ route('conference.data') }}';
		const absAdmin = true;
		const absGuideUrl = '{{ route('conference.abstract.list', ['code' => $conference->code]) }}';
		const contentMax = {{ (int) $config['content_max'] }};
		const personMax = {{ (int) $config['person_max'] }};
		const contentLabels = @json($config['content_section']);
		const savedAuthors = @json($authors);

		const plainText = (html) => {
			const box = document.createElement('div');
			box.innerHTML = html || '';
			return (box.textContent || '').replace(/\u00a0/g, ' ').replace(/[\r\n]/g, '');
		};

		const editorHtml = (id) => {
			const editor = window.tinymce ? tinymce.get(id) : null;
			return editor ? editor.getContent() : ($('#' + id).val() || '');
		};

		const updateCount = () => {
			let sum = 0;
			$.each(contentLabels, function (no) {
				sum += Array.from(plainText(editorHtml('content' + no))).length;
			});
			$('#body-count').val(sum);
			return sum;
		};

		const failAt = (msg, focus) => {
			alert(msg);
			const node = $(focus).get(0);
			if (node) {
				node.scrollIntoView({ behavior: 'smooth', block: 'center' });
			}
			const area = $(focus).is('textarea') ? $(focus) : $(focus).find('textarea');
			const editor = area.length && window.tinymce ? tinymce.get(area.attr('id')) : null;
			if (editor) {
				editor.focus();
			} else if (node) {
				$(focus).focus();
			}
			return true;
		};

		const checkPerson = (key, label) => {
			if (isEmpty($('#' + key + '_name').val())) {
				return failAt(label + ' 성명을 입력해주세요.', '#' + key + '_name');
			}
			if (isEmpty($('#' + key + '_org').val())) {
				return failAt(label + ' 소속을 입력해주세요.', '#' + key + '_org');
			}
			if (!emailCheck($('#' + key + '_email').val())) {
				return failAt(label + ' 이메일을 확인해주세요.', '#' + key + '_email');
			}
			const phone = $('#' + key + '_phone').val();
			if (isEmpty(phone)) {
				return failAt(label + ' 휴대폰 번호를 입력해주세요.', '#' + key + '_phone');
			}
			if (!/^[0-9]{2,4}-[0-9]{3,4}-[0-9]{4}$/.test(phone)) {
				return failAt(label + ' 휴대폰 번호를 확인해주세요.', '#' + key + '_phone');
			}
			return false;
		};

		const checkAff = () => {
			const rows = $('#aff-body tr');
			if (rows.length < 1 || rows.length > personMax) {
				return failAt('소속은 1개 이상 ' + personMax + '개 이하로 입력해주세요.', '#aff-count');
			}
			let failed = false;
			rows.each(function (index) {
				if (failed) {
					return;
				}
				const base = '#aff-body tr:eq(' + index + ') ';
				if (isEmpty($(this).find('.aff').val())) {
					failed = failAt('소속을 입력해주세요.', base + '.aff');
					return;
				}
				if (isEmpty($(this).find('.dept').val())) {
					failed = failAt('소속을 입력해주세요.', base + '.dept');
				}
			});
			return failed;
		};

		const validAffNo = (value, limit) => {
			const no = parseInt(value, 10);
			return no >= 1 && no <= limit;
		};

		const checkAuthors = () => {
			const rows = $('#author-body tr');
			if (rows.length < 1 || rows.length > personMax) {
				return failAt('저자는 1명 이상 ' + personMax + '명 이하로 입력해주세요.', '#author-count');
			}
			let presenter = 0;
			let failed = false;
			rows.each(function (index) {
				if (failed) {
					return;
				}
				const base = '#author-body tr:eq(' + index + ') ';
				if (isEmpty($(this).find('.first').val())) {
					failed = failAt('저자 이름을 입력해주세요.', base + '.first');
					return;
				}
				if (isEmpty($(this).find('.last').val())) {
					failed = failAt('저자 이름을 입력해주세요.', base + '.last');
					return;
				}
				if ($(this).find('input[name="presenter_pick"]').prop('checked')) {
					presenter++;
				}
			});
			if (!failed && presenter != 1) {
				return failAt('Presenter는 1명 선택해주세요.', '#author-body input[name="presenter_pick"]');
			}
			const limit = $('#aff-body tr').length;
			rows.each(function (index) {
				if (failed) {
					return;
				}
				const base = '#author-body tr:eq(' + index + ') ';
				const aff1 = $(this).find('.aff1').val();
				const aff2 = $(this).find('.aff2').val();
				if (!validAffNo(aff1, limit)) {
					failed = failAt('저자 소속을 확인해주세요.', base + '.aff1');
					return;
				}
				if (!isEmpty(aff2) && !validAffNo(aff2, limit)) {
					failed = failAt('저자 소속을 확인해주세요.', base + '.aff2');
					return;
				}
				if (!isEmpty(aff2) && aff1 == aff2) {
					failed = failAt('저자 소속은 서로 다른 번호를 선택해주세요.', base + '.aff2');
				}
			});
			return failed;
		};

		const checkBody = () => {
			let sum = 0;
			let failed = false;
			$.each(contentLabels, function (no, label) {
				if (failed) {
					return;
				}
				const text = plainText(editorHtml('content' + no));
				sum += Array.from(text).length;
				if (isEmpty(text)) {
					failed = failAt(label + ' 항목을 입력해주세요.', '#content' + no + '-field');
				}
			});
			if (!failed && sum > contentMax) {
				failed = failAt('초록 본문은 ' + contentMax + '자 이하로 입력해주세요.', '#content1-field');
			}
			return failed;
		};

		const checkForm = () => {
			if (isEmpty($('input[name="present_type"]:checked').val())) {
				return failAt('발표구분을 선택해주세요.', 'input[name="present_type"]');
			}
			const password = $('#password').val();
			// 관리자는 비밀번호를 비워도 저장할 수 있다. 비우면 기존 비밀번호를 유지한다.
			if (!(absAdmin && password == '') && !new RegExp(@json($config['password']['pattern'])).test(password)) {
				return failAt(@json($config['password']['message']), '#password');
			}
			if (checkPerson('presenter', '발표자') || checkPerson('corresponding', '교신저자') || checkAff() || checkAuthors()) {
				return true;
			}
			if (isEmpty($('#subject').val())) {
				return failAt('초록제목을 입력해주세요.', '#subject');
			}
			if (checkBody()) {
				return true;
			}
			if (!absAdmin && !$('#privacy').prop('checked')) {
				return failAt('개인정보 수집 및 활용에 동의해주세요.', '#privacy');
			}
			if (!absAdmin && isEmpty($('#captcha_input').val())) {
				return failAt('자동화 프로그램 입력 방지 문자를 입력해주세요.', '#captcha_input');
			}
			return false;
		};

		const numberRows = (body) => {
			$(body).children().each(function (index) {
				$(this).find('.row-no').text(index + 1);
			});
		};

		const affOption = (value, label) => {
			const option = document.getElementById('aff-option').content.firstElementChild.cloneNode(true);
			option.value = value;
			option.textContent = label;
			return option;
		};

		const fillAffOptions = () => {
			const count = $('#aff-body').children().length;
			$('#author-body tr').each(function (index) {
				const saved = savedAuthors[index] || {};
				$(this).find('.aff1, .aff2').each(function (selectIndex) {
					const key = selectIndex == 0 ? 'aff1' : 'aff2';
					const current = $(this).val() || saved[key] || '';
					this.replaceChildren(affOption('', '선택'));
					for (let i = 1; i <= count; i++) {
						this.appendChild(affOption(String(i), String(i)));
					}
					$(this).val(current);
				});
			});
		};

		const cloneRow = (templateId) => {
			return document.getElementById(templateId).content.firstElementChild.cloneNode(true);
		};

		const resizeRows = (countId, body, templateId) => {
			let count = parseInt($(countId).val(), 10);
			if (count < 1) {
				count = 1;
			}
			if (count > personMax) {
				count = personMax;
			}
			while ($(body).children().length < count) {
				$(body).append(cloneRow(templateId));
			}
			while ($(body).children().length > count) {
				$(body).children().last().remove();
			}
			numberRows(body);
			fillAffOptions();
		};

		const submitForm = () => {
			if (checkForm()) {
				return;
			}
			if (window.tinymce) {
				tinymce.triggerSave();
			}
			const data = formSerialize('#absForm');
			const affiliations = [];
			$('#aff-body tr').each(function () {
				affiliations.push({
					affiliation: $(this).find('.aff').val(),
					department: $(this).find('.dept').val()
				});
			});
			const authors = [];
			const picked = $('#author-body input[name="presenter_pick"]:checked').closest('tr').index();
			$('#author-body tr').each(function (index) {
				authors.push({
					first: $(this).find('.first').val(),
					last: $(this).find('.last').val(),
					presenter: index == picked ? 'Y' : '',
					aff1: $(this).find('.aff1').val(),
					aff2: $(this).find('.aff2').val()
				});
			});
			data.entry = String($('#absForm').data('entry') || '');
			data.affiliations = affiliations;
			data.authors = authors;
			$.each(contentLabels, function (no) {
				data['content' + no] = editorHtml('content' + no);
			});
			callAjax(absDataUrl, data);
		};

		$(function () {
			fillAffOptions();
			if (window.tinymce) {
				tinymce.init({
					selector: '.tinymce',
					height: 220,
					menubar: false,
					plugins: 'lists link',
					toolbar: 'bold italic underline | bullist numlist | link',
					setup: (editor) => {
						editor.on('keyup change', updateCount);
					},
					init_instance_callback: updateCount
				});
			}
			updateCount();
		});

		$(document).on('change', '#same-presenter', function () {
			if ($(this).prop('checked')) {
				$('#corresponding_name').val($('#presenter_name').val());
				$('#corresponding_org').val($('#presenter_org').val());
				$('#corresponding_email').val($('#presenter_email').val());
				$('#corresponding_phone').val($('#presenter_phone').val());
			}
		});

		$(document).on('change', '#aff-count', function () {
			resizeRows('#aff-count', '#aff-body', 'aff-row');
		});

		$(document).on('change', '#author-count', function () {
			resizeRows('#author-count', '#author-body', 'author-row');
		});

		$(document).on('click', '.aff-up, .author-up', function (e) {
			e.preventDefault();
			const row = $(this).closest('tr');
			row.prev().before(row);
			numberRows($(this).hasClass('aff-up') ? '#aff-body' : '#author-body');
		});

		$(document).on('click', '.aff-down, .author-down', function (e) {
			e.preventDefault();
			const row = $(this).closest('tr');
			row.next().after(row);
			numberRows($(this).hasClass('aff-down') ? '#aff-body' : '#author-body');
		});

		$(document).on('click', '#abs-cancel', function (e) {
			e.preventDefault();
			if (confirm('입력된 내용이 초기화 됩니다.')) {
				window.close();
			}
		});

		$(document).on('click', '#abs-preview', function () {
			submitForm();
		});
	</script>
@endsection
