@extends('admin.layouts.admin-layout')

@section('contents')
	<div class="sub-contents">
		@include('admin.layouts.include.sub-tit')

		<form id="searchF" action="{{ route('mail') }}" class="sch-form-wrap">
			<fieldset>
				<legend class="hide">메일 검색</legend>
				<div class="table-wrap">
					<table class="cst-table">
						<colgroup>
							<col style="width: 20%;">
							<col style="width: 30%;">
							<col style="width: 20%;">
							<col style="width: 30%;">
						</colgroup>
						<tbody>
							<tr>
								<th scope="row">메일제목</th>
								<td class="text-left">
									<input type="text" name="subject" value="{{ request()->subject }}" class="form-item" autocomplete="off">
								</td>
								<th scope="row">발송자명</th>
								<td class="text-left">
									<input type="text" name="sender_name" value="{{ request()->sender_name }}" class="form-item" autocomplete="off">
								</td>
							</tr>
							<tr>
								<th scope="row">작성일</th>
								<td class="text-left">
									<div style="display: flex; justify-content: space-between; align-items: center;">
										<input type="text" id="create_sdate" name="create_sdate" value="{{ request()->create_sdate }}" class="form-item" autocomplete="off" datepicker style="width: 47%">
										<span>~</span>
										<input type="text" id="create_edate" name="create_edate" value="{{ request()->create_edate }}" class="form-item" autocomplete="off" datepicker style="width: 47%">
									</div>
								</td>
								<th scope="row">발송일</th>
								<td class="text-left">
									<div style="display: flex; justify-content: space-between; align-items: center;">
										<input type="text" id="send_sdate" name="send_sdate" value="{{ request()->send_sdate }}" class="form-item" autocomplete="off" datepicker style="width: 47%">
										<span>~</span>
										<input type="text" id="send_edate" name="send_edate" value="{{ request()->send_edate }}" class="form-item" autocomplete="off" datepicker style="width: 47%">
									</div>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="btn-wrap text-center">
					<button type="submit" class="btn btn-type1 color-type17">검색</button>
					<a href="{{ route('mail') }}" class="btn btn-type1 color-type18">검색 초기화</a>
				</div>
			</fieldset>
		</form>

		<div class="list-contop cf">
			<span class="full-left" style="color: #c62828; font-weight: 700;">*발송율 갱신중에는 시간이 소요될 수 있으니 잠시 기다려주시기 바랍니다</span>
			<a href="{{ route('mail.upsert') }}" class="btn btn-small btn-type1 color-type20 call-popup" data-name="mail-upsert" data-width="900" data-height="900" style="float: right;">등록</a>
		</div>

		<div class="table-wrap" style="margin-top: 10px;">
			<table class="cst-table list-table">
				<caption class="hide">메일 발송 목록</caption>
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">제목</th>
						<th scope="col">발송자명</th>
						{{-- 수신확인(Read) 미구현
						<th scope="col">Read/Send</th>
						--}}
						<th scope="col">발송률<br><span style="color: #c62828;">실패</span>/<span style="color: #000;">대기</span>/<span style="color: #124F90;">성공</span></th>
						<th scope="col">발송률갱신</th>
						<th scope="col">발송횟수</th>
						<th scope="col">재발송</th>
						<th scope="col">작성일</th>
						<th scope="col">최종발송일</th>
						<th scope="col">관리</th>
					</tr>
				</thead>
				<tbody>
					@forelse($list as $row)
						@php
							$doneCount = (int) $row->failCnt + (int) $row->sucCnt;
							$rate = $doneCount > 0 ? round(((int) $row->sucCnt / $doneCount) * 100) : null;
						@endphp
						<tr data-sid="{{ $row->sid }}">
							<td>{{ $row->seq }}</td>
							<td>{{ $row->subject }}</td>
							<td>{{ $row->sender_name }}</td>
							{{-- 수신확인(Read) 미구현
							<td>0 / {{ number_format((int) $row->readyCnt + (int) $row->failCnt + (int) $row->sucCnt) }}</td>
							--}}
							<td>
								{{ $rate === null ? '-' : $rate.'%' }}<br>
								<span style="color: #c62828;">{{ number_format($row->failCnt) }}</span>
								/
								<span style="color: #000;">{{ number_format($row->readyCnt) }}</span>
								/
								<span style="color: #124F90;">{{ number_format($row->sucCnt) }}</span>
							</td>
							<td>
								<a href="javascript:void(0);" class="btn btn-small color-type1 send-renew">갱신</a>
							</td>
							<td>{{ number_format($row->thread) }}</td>
							<td>
								<a href="{{ route('mail.upsert', ['sid' => $row->sid]) }}" class="btn btn-small color-type15 call-popup" data-name="mail-upsert" data-width="900" data-height="900">재발송</a>
							</td>
							<td>{{ optional($row->created_at)->format('Y-m-d H:i:s') }}</td>
							<td>{{ optional($row->send_date)->format('Y-m-d H:i:s') }}</td>
							<td>
								<a href="javascript:void(0);" class="btn-admin btn-del">
									<img src="/assets_admin/image/ic_del.png" alt="삭제">
								</a>
							</td>
						</tr>
					@empty
						<tr>
							<td colspan="10">등록된 메일이 없습니다.</td>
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
		const dataUrl = '{{ route('mail.data') }}';

		$(document).on('click', '.send-renew', function () {
			callAjax(dataUrl, {
				case: 'send-renew',
				sid: $(this).closest('tr').data('sid')
			});
		});

		$(document).on('click', '.btn-del', function () {
			if (!confirm('정말 삭제하시겠습니까?')) {
				return;
			}
			callAjax(dataUrl, {
				case: 'mail-delete',
				sid: $(this).closest('tr').data('sid')
			});
		});
	</script>
@endsection
