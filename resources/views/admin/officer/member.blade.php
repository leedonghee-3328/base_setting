@extends('admin.layouts.admin-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets_admin/css/admin.css') }}?v={{ config('site.app.asset_version') }}">
	<style>
		.js-sort tbody td { cursor: move; }
		.js-sort tbody td a,
		.js-sort tbody td button,
		.js-sort tbody td label,
		.js-sort tbody td input { cursor: pointer; }
		.js-sort tr.ui-sortable-helper { display: table; background: #fff; }
		.js-sort .ui-sortable-placeholder { visibility: visible !important; background: #f3f0ff; }
		.photo-preview { width: 60px; height: 80px; object-fit: cover; }
		.photo-name { display: block; margin-top: 4px; }
		.js-photo-file { display: none; }
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ $group->name }}</h3>
	</div>

		<form method="get" action="{{ route('officer.member', ['sid' => $group->sid]) }}" class="sch-form-wrap">
			<fieldset>
				<legend class="hide">명단 검색</legend>
				<div class="table-wrap">
					<table class="cst-table">
						<colgroup>
							<col style="width: 16%;">
							<col style="width: 17%;">
							<col style="width: 16%;">
							<col style="width: 17%;">
							<col style="width: 16%;">
							<col style="width: 18%;">
						</colgroup>
						<tbody>
							<tr>
								<th scope="row">성명</th>
								<td class="text-left"><input type="text" name="name" value="{{ request()->name }}" class="form-item"></td>
								<th scope="row">아이디</th>
								<td class="text-left"><input type="text" name="uid" value="{{ request()->uid }}" class="form-item"></td>
								<th scope="row">의사면허번호</th>
								<td class="text-left"><input type="text" name="license" value="{{ request()->license }}" class="form-item"></td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="btn-wrap text-center">
					<button type="submit" class="btn btn-type1 color-type17">검색</button>
					<a href="{{ route('officer.member', ['sid' => $group->sid]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
				</div>
			</fieldset>
		</form>

		<div class="list-contop text-right cf">
			<span class="cnt full-left">[총 <strong>{{ number_format($members->count()) }}</strong>건]</span>
			<a href="{{ route('officer.member.excel', ['sid' => $group->sid]) }}" class="btn btn-small btn-type1 color-type20 call-popup" data-width="860" data-height="640" data-name="officer-excel">엑셀 업로드</a>
			<a href="{{ route('officer.member.create', ['sid' => $group->sid]) }}" class="btn btn-small btn-type1 color-type20 call-popup" data-width="1100" data-height="720" data-name="officer-member-create">개별등록</a>
			<button type="button" class="btn btn-small btn-type1 color-type5" id="member-delete-selected">선택삭제</button>
		</div>

		<div class="table-wrap" style="margin-top: 10px;">
			<table class="cst-table list-table {{ $searching ? '' : 'js-sort' }}">
				<caption class="hide">{{ $group->name }} 명단</caption>
				<colgroup>
					<col style="width: 4%;">
					<col style="width: 5%;">
					<col style="width: {{ $group->kind == 'E' ? '14%' : '16%' }};">
					<col style="width: {{ $group->kind == 'E' ? '11%' : '12%' }};">
					<col style="width: {{ $group->kind == 'E' ? '13%' : '15%' }};">
					<col style="width: {{ $group->kind == 'E' ? '13%' : '15%' }};">
					<col style="width: {{ $group->kind == 'E' ? '12%' : '14%' }};">
					@if($group->kind == 'E')
						<col style="width: 12%;">
					@endif
					<col style="width: {{ $group->kind == 'E' ? '8%' : '10%' }};">
					<col style="width: {{ $group->kind == 'E' ? '8%' : '9%' }};">
				</colgroup>
				<thead>
					<tr>
						<th scope="col"><input type="checkbox" id="member-check-all"></th>
						<th scope="col">No</th>
						<th scope="col">아이디</th>
						<th scope="col">의사면허번호</th>
						<th scope="col">성명</th>
						<th scope="col">직책</th>
						<th scope="col">소속</th>
						@if($group->kind == 'E')
							<th scope="col">사진</th>
						@endif
						<th scope="col">등록일</th>
						<th scope="col">관리</th>
					</tr>
				</thead>
				<tbody>
					@forelse($members as $row)
						<tr data-sid="{{ $row->sid }}">
							<td><input type="checkbox" class="js-member-check" value="{{ $row->sid }}"></td>
							<td>{{ $loop->iteration }}</td>
							<td>{{ $row->uid }}</td>
							<td>{{ $row->license_number }}</td>
							<td>{{ $row->name_kr }}</td>
							<td>{{ $row->position }}</td>
							<td>{{ $row->company }}</td>
							@if($group->kind == 'E')
								<td>
									@if(!empty($row->photo_path))
										<img src="{{ $row->photo_path }}" alt="" class="photo-preview">
										<span class="photo-name">{{ $row->photo_name }}</span>
										<button type="button" class="js-photo-del" data-sid="{{ $row->sid }}">
											<img src="/assets_admin/image/ic_del.png" alt="삭제">
										</button>
									@else
										<button type="button" class="btn btn-small color-type2 js-photo-btn">사진 업로드</button>
										<input type="file" class="js-photo-file" accept="image/*" data-sid="{{ $row->sid }}">
									@endif
								</td>
							@endif
							<td>{{ optional($row->created_at)->format('Y-m-d') }}</td>
							<td>
								<a href="{{ route('officer.member.edit', ['sid' => $group->sid, 'member' => $row->sid]) }}" class="btn-admin call-popup" data-name="officer-member-edit" data-width="720" data-height="520">
									<img src="/assets_admin/image/ic_modify.png" alt="수정">
								</a>
								<a href="javascript:void(0);" class="btn-admin js-member-del" data-sid="{{ $row->sid }}">
									<img src="/assets_admin/image/ic_del.png" alt="삭제">
								</a>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="{{ $group->kind == 'E' ? 10 : 9 }}">등록된 명단이 없습니다.</td>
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

		@if(!$searching)
			$(function () {
				$('.js-sort tbody').sortable({
					items: '> tr[data-sid]',
					axis: 'y',
					tolerance: 'pointer',
					forcePlaceholderSize: true,
					cursor: 'move',
					cancel: 'input, a, button, label, select',
					helper: function (e, tr) {
						const $originals = tr.children();
						tr.children().each(function (index) {
							$(this).width($originals.eq(index).width());
						});
						return tr;
					},
					start: function (e, ui) {
						ui.placeholder.height(ui.item.outerHeight());
					},
					update: function () {
						const sids = [];
						$(this).children('tr[data-sid]').each(function () {
							sids.push($(this).attr('data-sid'));
						});
						callAjax(dataUrl, { case: 'member-sort', group_sid: groupSid, sids: sids.join(',') });
					}
				});
			});
		@endif

		$('#member-check-all').on('change', function () {
			$('.js-member-check').prop('checked', $(this).prop('checked'));
		});

		$('#member-delete-selected').on('click', function () {
			const sids = [];
			$('.js-member-check:checked').each(function () {
				sids.push($(this).val());
			});
			if (!sids.length) {
				alert('삭제할 명단을 선택해주세요.');
				return;
			}
			if (!confirm('선택 한 내역을 일괄 삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, { case: 'member-delete-selected', group_sid: groupSid, sids: sids.join(',') });
		});

		$(document).on('click', '.js-member-del', function () {
			if (!confirm('삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, { case: 'member-delete', group_sid: groupSid, sid: $(this).data('sid') });
		});

		$(document).on('click', '.js-photo-btn', function () {
			$(this).siblings('.js-photo-file').trigger('click');
		});

		$(document).on('change', '.js-photo-file', function () {
			const file = this.files[0];
			if (!file) {
				return;
			}
			const formData = new FormData();
			formData.append('case', 'member-photo');
			formData.append('sid', $(this).data('sid'));
			formData.append('photo', file);
			callMultiAjax(dataUrl, formData);
		});

		$(document).on('click', '.js-photo-del', function () {
			if (!confirm('사진을 삭제 하시겠습니까?')) {
				return;
			}
			callAjax(dataUrl, { case: 'member-photo-delete', sid: $(this).data('sid') });
		});
	</script>
@endsection
