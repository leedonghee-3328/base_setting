@extends('admin.layouts.popup-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets_admin/css/admin.css') }}?v={{ config('site.app.asset_version') }}">
	<style>
		.officer-note { color: #c62828; font-weight: 700; line-height: 1.6; margin-top: 12px; }
		.officer-radio { display: inline-block; margin-right: 8px; }
		.position-form { table-layout: fixed; width: 100%; }
		.position-form .position-action { width: 110px; white-space: nowrap; text-align: center; }
		.position-tools { margin-top: 28px; }
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ $group->name }}</h3>
	</div>

		<div class="table-wrap">
			<table class="cst-table list-table position-form">
				<caption class="hide">직책 등록</caption>
				<colgroup>
					<col>
					@if($group->kind == 'E')
						<col style="width: 280px;">
					@endif
					<col style="width: 110px;">
				</colgroup>
				<thead>
					<tr>
						<th scope="col">직책</th>
						@if($group->kind == 'E')
							<th scope="col">레벨</th>
						@endif
						<th scope="col">관리</th>
					</tr>
				</thead>
				<tbody>
					<tr id="position-form-row">
						<td><input type="text" class="form-item" id="position-name" maxlength="100"></td>
						@if($group->kind == 'E')
							<td>
								@foreach($officerConfig['level'] as $level)
									<label class="officer-radio">
										<input type="radio" name="level_form" value="{{ $level }}"> {{ $level }}
									</label>
								@endforeach
							</td>
						@endif
						<td class="position-action">
							<button type="button" class="btn btn-small color-type2" id="position-save">추가</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>

		@if($group->kind == 'E')
			<p class="officer-note">
				※ 선택 레벨에 따라 [조직/임원 &gt; 임원진] 페이지에서 스타일이 다르게 보여집니다.<br>
				EX) 회장 : 1 / 차기회장, 부회장 : 2 / 일반 임원진 : 3
			</p>
		@endif

		<div class="list-contop text-right cf position-tools">
			<span class="cnt full-left">[총 <strong>{{ number_format($positions->count()) }}</strong>건]</span>
			<a href="{{ route('officer.position.excel', ['sid' => $group->sid]) }}" class="btn btn-small btn-type1 color-type20 call-popup" data-width="720" data-height="560" data-name="officer-position-excel">엑셀 업로드</a>
			<button type="button" class="btn btn-small btn-type1 color-type5" id="position-delete-all">전체 삭제</button>
		</div>

		<div class="table-wrap" style="margin-top: 16px;">
			<table class="cst-table list-table">
				<caption class="hide">등록된 직책</caption>
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">직책명</th>
						@if($group->kind == 'E')
							<th scope="col">레벨</th>
						@endif
						<th scope="col">관리</th>
					</tr>
				</thead>
				<tbody>
					@forelse($positions as $row)
						<tr data-sid="{{ $row->sid }}" data-level="{{ $row->level }}">
							<td>{{ $loop->iteration }}</td>
							<td class="js-position-label">{{ $row->name }}</td>
							@if($group->kind == 'E')
								<td>
									@foreach($officerConfig['level'] as $level)
										<label class="officer-radio">
											<input type="radio" name="level_view_{{ $row->sid }}" value="{{ $level }}" {{ (int) $row->level == $level ? 'checked' : '' }} disabled> {{ $level }}
										</label>
									@endforeach
								</td>
							@endif
							<td>
								<a href="javascript:void(0);" class="btn-admin js-position-edit">
									<img src="/assets_admin/image/ic_modify.png" alt="수정">
								</a>
								<a href="javascript:void(0);" class="btn-admin js-position-del" data-sid="{{ $row->sid }}">
									<img src="/assets_admin/image/ic_del.png" alt="삭제">
								</a>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="{{ $group->kind == 'E' ? 4 : 3 }}">등록 된 내용이 없습니다</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<a href="javascript:;" class="btn btn-type1 color-type3" id="officer-popup-close">닫기</a>
	</div>
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('officer.data') }}';
		const groupSid = '{{ $group->sid }}';

		$('#officer-popup-close').on('click', function () {
			window.close();
		});

		window.addEventListener('beforeunload', function () {
			if (window.opener && !window.opener.closed) {
				window.opener.location.reload();
			}
		});

		$('#position-save').on('click', function () {
			const name = $.trim($('#position-name').val());
			if (name == '') {
				alert('직책을 입력해 주세요');
				$('#position-name').focus();
				return;
			}
			callAjax(dataUrl, {
				case: 'position-save',
				group_sid: groupSid,
				sid: $(this).data('sid') || '',
				name: name,
				level: $('#position-form-row input[type="radio"]:checked').val() || ''
			});
		});

		$(document).on('click', '.js-position-edit', function () {
			const $tr = $(this).closest('tr');
			const level = String($tr.data('level'));

			$('#position-name').val($.trim($tr.find('.js-position-label').text()));
			$('#position-form-row input[type="radio"]').prop('checked', false);
			$('#position-form-row input[type="radio"][value="' + level + '"]').prop('checked', true);
			$('#position-save').text('수정').data('sid', $tr.data('sid'));
			$('#position-name').focus();
		});

		$(document).on('click', '.js-position-del', function () {
			if (!confirm('삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, {
				case: 'position-delete',
				group_sid: groupSid,
				sid: $(this).data('sid')
			});
		});

		$('#position-delete-all').on('click', function () {
			if (!confirm('전체 직책을 삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, { case: 'position-delete-all', group_sid: groupSid });
		});
	</script>
@endsection
