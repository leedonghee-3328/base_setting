@extends('admin.layouts.popup-layout')

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ $kind == 'C' ? '위원회 관리' : '임원진 관리' }}</h3>
	</div>

	<form id="officer-frm">
		<input type="hidden" name="sid" value="{{ $group->sid ?? '' }}">
		<input type="hidden" name="tab" value="{{ $case }}">
		<div class="write-wrap">
			<ul>
				<li>
					<div class="form-tit"><strong class="required">*</strong> 명칭</div>
					<div class="form-con">
						<input type="text" name="name" id="officer-name" class="form-item" maxlength="100" value="{{ $group->name ?? '' }}">
					</div>
				</li>
				<li>
					<div class="form-tit"><strong class="required">*</strong> 공개상태</div>
					<div class="form-con">
						<label><input type="radio" name="open_yn" value="Y" {{ ($group->open_yn ?? 'Y') == 'Y' ? 'checked' : '' }}> 공개</label>
						<label style="margin-left: 12px;"><input type="radio" name="open_yn" value="N" {{ ($group->open_yn ?? '') == 'N' ? 'checked' : '' }}> 비공개</label>
					</div>
				</li>
			</ul>
		</div>
		<div class="btn-wrap text-center">
			<button type="button" class="btn btn-type1 color-type1" id="officer-save">{{ empty($group->sid) ? '등록' : '수정' }}</button>
			<a href="javascript:window.close();" class="btn btn-type1 color-type3">닫기</a>
		</div>
	</form>
@endsection

@section('addScript')
	<script>
		$('#officer-save').on('click', function () {
			const name = $.trim($('#officer-name').val());
			const openYn = $('input[name="open_yn"]:checked').val();

			if (name == '') {
				alert('명칭을 입력해주세요');
				$('#officer-name').focus();
				return;
			}

			if (openYn != 'Y' && openYn != 'N') {
				alert('공개상태를 입력해주세요');
				return;
			}

			callAjax('{{ route('officer.data') }}', {
				case: 'group-save',
				sid: $('input[name="sid"]').val(),
				tab: $('input[name="tab"]').val(),
				name: name,
				open_yn: openYn
			});
		});
	</script>
@endsection
