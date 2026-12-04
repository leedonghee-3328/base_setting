@extends('admin.layouts.admin-layout')

@section('addStyle')
	<style>
		.entry-list { table-layout: fixed; width: 100%; }
		.entry-list th,
		.entry-list td { word-break: break-word; }
	</style>
@endsection

@section('contents')
	<div class="sub-contents">
		<div class="sub-tit-wrap">
			<h3 class="sub-tit">{{ $conference->name }}</h3>
		</div>

		<div class="sub-tab-wrap">
			<ul class="sub-tab-menu cf">
				<li>
					<a href="{{ route('conference.registration.list', ['code' => $conference->code]) }}">사전등록 현황</a>
				</li>
				<li class="on">
					<a href="{{ route('conference.abstract.list', ['code' => $conference->code]) }}">초록접수 현황</a>
				</li>
			</ul>
		</div>

<form id="searchF" action="{{ route('conference.abstract.list', ['code' => $conference->code]) }}" class="sch-form-wrap">
	<fieldset>
		<legend class="hide">초록 검색</legend>
		<input type="hidden" name="li_page" value="{{ $li_page }}">
		<div class="table-wrap">
			<table class="cst-table">
				<colgroup>
					<col style="width: 12%;">
					<col style="width: 21%;">
					<col style="width: 12%;">
					<col style="width: 21%;">
					<col style="width: 12%;">
					<col style="width: 22%;">
				</colgroup>
				<tbody>
					<tr>
						<th scope="row">접수자</th>
						<td class="text-left"><input type="text" name="applicant" value="{{ request()->applicant }}" class="form-item"></td>
						<th scope="row">접수번호</th>
						<td class="text-left"><input type="text" name="receipt_no" value="{{ request()->receipt_no }}" class="form-item"></td>
						<th scope="row">초록제목</th>
						<td class="text-left"><input type="text" name="subject" value="{{ request()->subject }}" class="form-item"></td>
					</tr>
					<tr>
						<th scope="row">발표자</th>
						<td class="text-left"><input type="text" name="presenter" value="{{ request()->presenter }}" class="form-item"></td>
						<th scope="row">발표자 소속</th>
						<td class="text-left"><input type="text" name="presenter_org" value="{{ request()->presenter_org }}" class="form-item"></td>
						<th scope="row"></th>
						<td></td>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="btn-wrap text-center">
			<button type="submit" class="btn btn-type1 color-type17">검색</button>
			<a href="{{ route('conference.abstract.list', ['code' => $conference->code]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
			<button type="button" class="btn btn-type1 color-type20" id="entry-excel">엑셀 백업</button>
		</div>
	</fieldset>
</form>

<div class="list-contop text-right cf">
	@include('admin.layouts.include.li_page', ['pageSizes' => $conferenceConfig['page_size']])
</div>

<div class="table-wrap" style="overflow-x: auto;">
	<table class="cst-table list-table entry-list">
		<caption class="hide">초록접수 명단</caption>
		<colgroup>
			<col style="width: 6%;">
			<col style="width: 6%;">
			<col style="width: 6%;">
			<col style="width: 18%;">
			<col style="width: 9%;">
			<col style="width: 9%;">
			<col style="width: 18%;">
			<col style="width: 10%;">
			<col style="width: 6%;">
			<col style="width: 6%;">
			<col style="width: 6%;">
		</colgroup>
		<thead>
			<tr>
				<th scope="col">No</th>
				<th scope="col">접수번호</th>
				<th scope="col">접수 상태</th>
				<th scope="col">초록제목</th>
				<th scope="col">접수자</th>
				<th scope="col">발표자</th>
				<th scope="col">발표자 소속</th>
				<th scope="col">초록접수일</th>
				<th scope="col">메일 재발송</th>
				<th scope="col">메모</th>
				<th scope="col">관리</th>
			</tr>
		</thead>
		<tbody>
			@forelse($list as $row)
				<tr data-sid="{{ $row->sid }}">
					<td>{{ $row->seq }}</td>
					<td>{{ $row->receipt_no }}</td>
					<td style="color: {{ $conferenceConfig['submit_status_color'][$row->submit_status ?? $conferenceConfig['code']['draft']] ?? '#c62828' }}; font-weight: 600;">{{ $conferenceConfig['submit_status'][$row->submit_status ?? $conferenceConfig['code']['draft']] ?? '작성중' }}</td>
					<td class="text-left">{{ $row->subject }}</td>
					<td>{{ $row->presenter_name }}</td>
					<td>{{ $row->pickedPresenterName() }}</td>
					<td>{{ $row->pickedPresenterOrg() }}</td>
					<td>
						@if($row->created_at)
							{{ $row->created_at->format('Y-m-d') }}<br>{{ $row->created_at->format('H:i:s') }}
						@endif
					</td>
					<td>
						@if($row->submit_status == $conferenceConfig['code']['submitted'])
							<a href="{{ route('conference.remail', ['code' => $conference->code, 'kind' => 'abs', 'entry' => $row->sid]) }}" class="btn btn-small color-type2 call-popup" data-name="conference-remail" data-width="860" data-height="900">재발송</a>
						@endif
					</td>
					<td>
						<a href="{{ route('conference.memo', ['code' => $conference->code, 'entry' => $row->sid, 'kind' => 'abs']) }}" class="btn btn-small {{ empty($row->memo) ? 'color-type18' : 'color-type2' }} call-popup" data-name="conference-memo" data-width="640" data-height="420">메모</a>
					</td>
					<td>
						<a href="{{ route('conference.abstract', ['code' => $conference->code, 'entry' => $row->sid]) }}" class="btn-admin call-popup" data-name="conference-abstract" data-width="1200" data-height="900">
							<img src="/assets_admin/image/ic_modify.png" alt="수정">
						</a>
						<a href="javascript:void(0);" class="btn-admin js-entry-del">
							<img src="/assets_admin/image/ic_del.png" alt="삭제">
						</a>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="11">등록된 내역이 없습니다.</td>
				</tr>
			@endforelse
		</tbody>
	</table>
</div>

{{ $list->links('pagination::custom') }}
	</div>
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('conference.data') }}';

		$(document).on('change', '#li_page', function () {
			$('input[name="li_page"]').val($(this).val());
			$('#searchF').trigger('submit');
		});

		$('#entry-excel').on('click', function () {
			const query = $('#searchF').serialize();
			location.href = $('#searchF').attr('action') + '?' + query + '&excel=1';
		});

		$(document).on('click', '.js-entry-del', function () {
			if (!confirm('삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, {
				case: 'entry-delete',
				sid: $(this).closest('tr').data('sid'),
				kind: 'abs'
			});
		});
	</script>
@endsection
