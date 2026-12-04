@extends('admin.layouts.admin-layout')

@section('contents')
	<div class="sub-contents">
		@include('admin.layouts.include.sub-tit')

		<form id="searchF" action="{{ route('conference') }}" class="sch-form-wrap">
			<fieldset>
				<legend class="hide">학술대회 검색</legend>
				<input type="hidden" name="li_page" value="{{ $li_page }}">
				<div class="table-wrap">
					<table class="cst-table">
						<colgroup>
							<col style="width: 20%;">
							<col style="width: 80%;">
						</colgroup>
						<tbody>
							<tr>
								<th scope="row">행사명</th>
								<td class="text-left">
									<input type="text" name="name" value="{{ request()->name }}" class="form-item" style="width: 320px;">
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="btn-wrap text-center">
					<button type="submit" class="btn btn-type1 color-type17">검색</button>
					<a href="{{ route('conference') }}" class="btn btn-type1 color-type18">검색 초기화</a>
				</div>
			</fieldset>
		</form>

		<div class="list-contop text-right cf">
			<span class="cnt full-left">@include('admin.layouts.include.li_page', ['pageSizes' => $conferenceConfig['page_size']])</span>
			<a href="{{ route('conference.upsert') }}" class="btn btn-small btn-type1 color-type20 call-popup" data-width="860" data-height="860" data-name="conference-upsert">신규등록</a>
		</div>

		<div class="table-wrap" style="overflow-x: auto;">
			<table class="cst-table list-table">
				<caption class="hide">학술대회 목록</caption>
				<thead>
					<tr>
						<th scope="col" rowspan="2">No</th>
						<th scope="col" rowspan="2">행사명</th>
						<th scope="col" rowspan="2">행사일시</th>
						<th scope="col" colspan="3">사전등록</th>
						<th scope="col" colspan="3">초록접수</th>
						<th scope="col" rowspan="2">관리</th>
					</tr>
					<tr>
						<th scope="col">기간</th>
						<th scope="col">명단관리</th>
						<th scope="col">인원</th>
						<th scope="col">기간</th>
						<th scope="col">명단관리</th>
						<th scope="col">개수</th>
					</tr>
				</thead>
				<tbody>
					@forelse($list as $row)
						<tr data-sid="{{ $row->sid }}">
							<td>{{ $row->seq }}</td>
							<td><a href="{{ rtrim(config('site.app.web.url'), '/') }}/event/{{ $row->code }}" target="_blank">{{ $row->name }}</a></td>
							<td>
								{{ optional($row->event_start)->format('Y-m-d H:i:s') }}
								@if($row->event_start || $row->event_end)
									~
								@endif
								{{ optional($row->event_end)->format('Y-m-d H:i:s') }}
							</td>
							<td>
								{{ optional($row->reg_start)->format('Y-m-d H:i:s') }}
								@if($row->reg_start || $row->reg_end)
									~
								@endif
								{{ optional($row->reg_end)->format('Y-m-d H:i:s') }}
							</td>
							<td>
								<a href="{{ route('conference.registration.list', ['code' => $row->code]) }}" class="btn btn-small color-type2">명단관리</a>
							</td>
							<td>{{ number_format($row->reg_count) }}</td>
							@if($row->abs_yn == 'Y')
								<td>
									{{ optional($row->abs_start)->format('Y-m-d H:i:s') }}
									@if($row->abs_start || $row->abs_end)
										~
									@endif
									{{ optional($row->abs_end)->format('Y-m-d H:i:s') }}
								</td>
								<td>
									<a href="{{ route('conference.abstract.list', ['code' => $row->code]) }}" class="btn btn-small color-type2">명단관리</a>
								</td>
								<td>{{ number_format($row->abs_count) }}</td>
							@else
								<td></td>
								<td></td>
								<td></td>
							@endif
							<td>
								<a href="{{ route('conference.upsert', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="conference-upsert" data-width="860" data-height="860">
									<img src="/assets_admin/image/ic_modify.png" alt="수정">
								</a>
								<a href="javascript:void(0);" class="btn-admin js-conference-del" data-sid="{{ $row->sid }}">
									<img src="/assets_admin/image/ic_del.png" alt="삭제">
								</a>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="10">등록된 학술대회가 없습니다.</td>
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

		$(document).on('click', '.js-conference-del', function () {
			if (!confirm('정말 삭제하시겠습니까? 삭제한 행사와 관련된 모든 정보는 복구가 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, { case: 'delete', sid: $(this).data('sid') });
		});
	</script>
@endsection
