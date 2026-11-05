@extends('admin.layouts.popup-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets_admin/css/admin.css') }}?v={{ config('site.app.asset_version') }}">
	<style>
		.conference-note { color: #c62828; font-weight: 700; line-height: 1.5; margin-top: 6px; }
		.conference-range { display: inline-block; width: 220px; }
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ empty(optional($conference)->sid) ? '학술대회 등록' : '학술대회 수정' }}</h3>
	</div>

	<div class="write-wrap">
		<ul>
			<li>
				<div class="form-tit"><strong class="required">*</strong> 행사코드</div>
				<div class="form-con">
					<input type="text" id="conference-code" class="form-item" maxlength="20" value="{{ $suggestCode }}">
				</div>
			</li>
			<li>
				<div class="form-tit"><strong class="required">*</strong> 행사명</div>
				<div class="form-con">
					<input type="text" id="conference-name" class="form-item" maxlength="200" value="{{ optional($conference)->name }}">
				</div>
			</li>
			<li>
				<div class="form-tit">행사기간</div>
				<div class="form-con">
					<input type="text" datetimepicker id="event-start" class="form-item conference-range" value="{{ optional(optional($conference)->event_start)->format('Y-m-d H:i:s') }}">
					~
					<input type="text" datetimepicker id="event-end" class="form-item conference-range" value="{{ optional(optional($conference)->event_end)->format('Y-m-d H:i:s') }}">
				</div>
			</li>
			<li>
				<div class="form-tit">장소</div>
				<div class="form-con">
					<input type="text" id="conference-place" class="form-item" maxlength="200" value="{{ optional($conference)->place }}">
				</div>
			</li>
			<li>
				<div class="form-tit">사전등록기간</div>
				<div class="form-con">
					<input type="text" datetimepicker id="reg-start" class="form-item conference-range" value="{{ optional(optional($conference)->reg_start)->format('Y-m-d H:i:s') }}">
					~
					<input type="text" datetimepicker id="reg-end" class="form-item conference-range" value="{{ optional(optional($conference)->reg_end)->format('Y-m-d H:i:s') }}">
				</div>
			</li>
			<li>
				<div class="form-tit">사전등록 유예기간</div>
				<div class="form-con">
					<label>
						<input type="checkbox" id="reg-grace-yn" value="Y" {{ (optional($conference)->reg_grace_yn ?? 'N') == 'Y' ? 'checked' : '' }}> 유예기간 사용
					</label>
					<div style="margin-top: 8px;">
						<input type="text" datetimepicker id="reg-grace-start" class="form-item conference-range" value="{{ optional(optional($conference)->reg_grace_start)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->reg_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
						~
						<input type="text" datetimepicker id="reg-grace-end" class="form-item conference-range" value="{{ optional(optional($conference)->reg_grace_end)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->reg_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
					</div>
					<p class="conference-note">체크 시 결제 상태 &gt; 미입금 상태인 등록자만 등록 가능한 날짜 설정 (입금완료 사용자 or 신규 등록 불가)</p>
				</div>
			</li>
			<li>
				<div class="form-tit">초록접수 기간</div>
				<div class="form-con">
					<label>
						<input type="checkbox" id="abs-yn" value="Y" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? 'checked' : '' }}> 초록접수 사용
					</label>
					<div style="margin-top: 8px;">
						<input type="text" datetimepicker id="abs-start" class="form-item conference-range js-abs" value="{{ optional(optional($conference)->abs_start)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
						~
						<input type="text" datetimepicker id="abs-end" class="form-item conference-range js-abs" value="{{ optional(optional($conference)->abs_end)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
					</div>
				</div>
			</li>
			<li>
				<div class="form-tit">초록접수 유예기간</div>
				<div class="form-con">
					<label>
						<input type="checkbox" id="abs-grace-yn" value="Y" {{ (optional($conference)->abs_grace_yn ?? 'N') == 'Y' ? 'checked' : '' }} {{ (optional($conference)->abs_yn ?? 'N') == 'Y' ? '' : 'disabled' }}> 유예기간 사용
					</label>
					<div style="margin-top: 8px;">
						<input type="text" datetimepicker id="abs-grace-start" class="form-item conference-range js-abs-grace" value="{{ optional(optional($conference)->abs_grace_start)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
						~
						<input type="text" datetimepicker id="abs-grace-end" class="form-item conference-range js-abs-grace" value="{{ optional(optional($conference)->abs_grace_end)->format('Y-m-d H:i:s') }}" {{ (optional($conference)->abs_grace_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>
					</div>
					<p class="conference-note">체크 시 결제 상태 &gt; 미입금 상태인 등록자만 등록 가능한 날짜 설정 (입금완료 사용자 or 신규 등록 불가)</p>
				</div>
			</li>
			<li>
				<div class="form-tit">등록페이지 접근 권한</div>
				<div class="form-con">
					<label>
						<input type="checkbox" id="admin-only" value="Y" {{ (optional($conference)->admin_only ?? 'N') == 'Y' ? 'checked' : '' }}> 관리자만 접근
					</label>
					<p class="conference-note">체크 시 사전등록/초록접수 페이지에 관리자만 접근 가능합니다. (접수기간과 무관)</p>
				</div>
			</li>
		</ul>
	</div>

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<button type="button" class="btn btn-type1 color-type1" id="conference-save">{{ empty(optional($conference)->sid) ? '등록' : '수정' }}</button>
		<button type="button" class="btn btn-type1 color-type3" id="conference-cancel">취소</button>
	</div>
@endsection

@section('addScript')
	<script>
		const toggleBox = function (checked, selector) {
			$(selector).prop('disabled', !checked);
		};

		$('#reg-grace-yn').on('change', function () {
			toggleBox($(this).prop('checked'), '#reg-grace-start, #reg-grace-end');
		});

		$('#abs-yn').on('change', function () {
			const on = $(this).prop('checked');
			toggleBox(on, '.js-abs, #abs-grace-yn');
			if (!on) {
				$('#abs-grace-yn').prop('checked', false);
				toggleBox(false, '.js-abs-grace');
			}
		});

		$('#abs-grace-yn').on('change', function () {
			toggleBox($(this).prop('checked') && $('#abs-yn').prop('checked'), '.js-abs-grace');
		});

		$('#conference-cancel').on('click', function () {
			alert('팝업을 닫을 경우 입력 중이던 정보가 모두 초기화 됩니다.');
			window.close();
		});

		$('#conference-save').on('click', function () {
			const code = $.trim($('#conference-code').val());
			const name = $.trim($('#conference-name').val());

			if (code == '') {
				alert('행사코드를 입력해주세요.');
				$('#conference-code').focus();
				return;
			}

			if (name == '') {
				alert('행사명을 입력해주세요.');
				$('#conference-name').focus();
				return;
			}

			const value = function (selector) {
				const $input = $(selector);
				return $input.prop('disabled') ? '' : $.trim($input.val());
			};

			callAjax('{{ route('conference.data') }}', {
				case: 'save',
				sid: '{{ optional($conference)->sid }}',
				code: code,
				name: name,
				event_start: value('#event-start'),
				event_end: value('#event-end'),
				place: $.trim($('#conference-place').val()),
				reg_start: value('#reg-start'),
				reg_end: value('#reg-end'),
				reg_grace_yn: $('#reg-grace-yn').prop('checked') ? 'Y' : 'N',
				reg_grace_start: value('#reg-grace-start'),
				reg_grace_end: value('#reg-grace-end'),
				abs_yn: $('#abs-yn').prop('checked') ? 'Y' : 'N',
				abs_start: value('#abs-start'),
				abs_end: value('#abs-end'),
				abs_grace_yn: $('#abs-grace-yn').prop('checked') ? 'Y' : 'N',
				abs_grace_start: value('#abs-grace-start'),
				abs_grace_end: value('#abs-grace-end'),
				admin_only: $('#admin-only').prop('checked') ? 'Y' : 'N'
			});
		});
	</script>
@endsection
