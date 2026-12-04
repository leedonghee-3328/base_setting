@extends('admin.layouts.admin-layout')

@section('addStyle')
	<style>
		.entry-certified { color: #124f90; font-weight: 700; }
		.entry-select { width: 100%; max-width: 100%; min-width: 0; }
		.entry-list { table-layout: fixed; width: 100%; }
		.entry-list th,
		.entry-list td { word-break: break-word; }
		.entry-reg-list th,
		.entry-reg-list td { padding: 8px 3px; }
		.entry-reg-list .btn-small { padding: 4px 6px; }
		.entry-reg-list .entry-select { padding-left: 4px; padding-right: 2px; }
	</style>
@endsection

@section('contents')
	<div class="sub-contents">
		<div class="sub-tit-wrap">
			<h3 class="sub-tit">{{ $conference->name }}</h3>
		</div>

		<div class="sub-tab-wrap">
			<ul class="sub-tab-menu cf">
				<li class="on">
					<a href="{{ route('conference.registration.list', ['code' => $conference->code]) }}">사전등록 현황</a>
				</li>
				<li>
					<a href="{{ route('conference.abstract.list', ['code' => $conference->code]) }}">초록접수 현황</a>
				</li>
			</ul>
		</div>

<form id="searchF" action="{{ route('conference.registration.list', ['code' => $conference->code]) }}" class="sch-form-wrap">
	<fieldset>
		<legend class="hide">접수 검색</legend>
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
						<th scope="row">이름</th>
						<td class="text-left"><input type="text" name="name" value="{{ request()->name }}" class="form-item"></td>
						<th scope="row">아이디</th>
						<td class="text-left"><input type="text" name="uid" value="{{ request()->uid }}" class="form-item"></td>
						<th scope="row">결제상태</th>
						<td class="text-left">
							<select name="payment_status" class="form-item">
								<option value="">전체</option>
								@foreach($conferenceConfig['payment_status'] as $key => $label)
									<option value="{{ $key }}" {{ request()->payment_status == $key ? 'selected' : '' }}>{{ $label }}</option>
								@endforeach
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">회원구분</th>
						<td class="text-left">
							<select name="member_type" class="form-item">
								<option value="">전체</option>
								@foreach($conferenceConfig['member_type'] as $key => $label)
									<option value="{{ $key }}" {{ request()->member_type == $key ? 'selected' : '' }}>{{ $label }}</option>
								@endforeach
							</select>
						</td>
						<th scope="row">등록구분</th>
						<td class="text-left">
							<select name="category" class="form-item">
								<option value="">전체</option>
								@foreach($conferenceConfig['price'] as $key => $price)
									<option value="{{ $key }}" {{ request()->category == $key ? 'selected' : '' }}>{{ $conferenceConfig['category'][$key] ?? $key }}</option>
								@endforeach
							</select>
						</td>
						<th scope="row">결제수단</th>
						<td class="text-left">
							<select name="payment_method" class="form-item">
								<option value="">전체</option>
								@foreach($conferenceConfig['payment_method'] as $key => $label)
									<option value="{{ $key }}" {{ request()->payment_method == $key ? 'selected' : '' }}>{{ $label }}</option>
								@endforeach
							</select>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="btn-wrap text-center">
			<button type="submit" class="btn btn-type1 color-type17">검색</button>
			<a href="{{ route('conference.registration.list', ['code' => $conference->code]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
			<button type="button" class="btn btn-type1 color-type20" id="entry-excel">엑셀 백업</button>
			<a href="{{ route('conference.registration.create', ['code' => $conference->code]) }}" class="btn btn-type1 color-type5 call-popup" data-name="conference-registration" data-width="860" data-height="860">임의 등록</a>
		</div>
	</fieldset>
</form>

<div class="table-wrap mb-20" style="margin-top: 10px;">
	<table class="cst-table list-table">
		<caption class="hide">사전등록 통계</caption>
		<thead>
			<tr>
				<th colspan="2" scope="col">
					통계
					<button type="button" class="btn btn-small btn-line color-type17" id="entry-stat-toggle" style="padding: 4px 10px; margin-left: 10px; font-size: 1.2rem; vertical-align: middle;">열기</button>
				</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td colspan="2" style="padding: 0;">
					<div id="entry-stat" style="display: none;">
						<table class="cst-table" style="width: 100%;">
							<colgroup>
								<col style="width: 16%;">
								<col style="width: 84%;">
							</colgroup>
							<tbody>
								<tr>
									<th scope="row">등록비</th>
									<td class="text-left">
										입금: {{ number_format($stats['paid']) }}원
										| 미입금: {{ number_format($stats['unpaid']) }}원
										| 취소: {{ number_format($stats['cancel']) }}원
									</td>
								</tr>
								<tr>
									<th scope="row">구분</th>
									<td class="text-left">
										@foreach($stats['lines'] as $line)
											{{ $line['label'] }}: {{ number_format($line['total']) }}명 ({{ $line['text'] }})
											@if(!$loop->last)
												<br>
											@endif
										@endforeach
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
</div>

<div class="list-contop text-right cf">
	@include('admin.layouts.include.li_page', ['pageSizes' => $conferenceConfig['page_size']])
</div>

<div class="table-wrap">
	<table class="cst-table list-table entry-list entry-reg-list">
		<caption class="hide">사전등록 명단</caption>
		<colgroup>
			<col style="width: 3%;">
			<col style="width: 5%;">
			<col style="width: 5%;">
			<col style="width: 7%;">
			<col style="width: 4%;">
			<col style="width: 4%;">
			<col style="width: 4%;">
			<col style="width: 5%;">
			<col style="width: 5%;">
			<col style="width: 6%;">
			<col style="width: 5%;">
			<col style="width: 6%;">
			<col style="width: 6%;">
			<col style="width: 6%;">
			<col style="width: 6%;">
			<col style="width: 6%;">
			<col style="width: 4%;">
			<col style="width: 4%;">
			<col style="width: 4%;">
			<col style="width: 4%;">
			<col style="width: 5%;">
		</colgroup>
		<thead>
			<tr>
				<th scope="col">No</th>
				<th scope="col">접수번호</th>
				<th scope="col">회원구분</th>
				<th scope="col">등록구분</th>
				<th scope="col">회원인증</th>
				<th scope="col">아이디</th>
				<th scope="col">이름</th>
				<th scope="col">면허번호</th>
				<th scope="col">소속</th>
				<th scope="col">휴대폰번호</th>
				<th scope="col">총금액</th>
				<th scope="col">결제수단</th>
				<th scope="col">결제상태</th>
				<th scope="col">입금자명<br>(송금 예정일)</th>
				<th scope="col">결제완료일</th>
				<th scope="col">등록일</th>
				<th scope="col">전표</th>
				<th scope="col">영수증</th>
				<th scope="col">재발송</th>
				<th scope="col">메모</th>
				<th scope="col">관리</th>
			</tr>
		</thead>
		<tbody>
			@forelse($list as $row)
				<tr data-sid="{{ $row->sid }}">
					<td>{{ $row->seq }}</td>
					<td>{{ ($row->submit_status ?? $conferenceConfig['code']['submitted']) == $conferenceConfig['code']['draft'] ? '작성중' : $row->receipt_no }}</td>
					<td>{{ $conferenceConfig['member_type'][$row->member_type] ?? '' }}</td>
					<td>{{ $conferenceConfig['category'][$row->category] ?? '' }}</td>
					<td>
						@if($row->member_type == $conferenceConfig['code']['member'] && $row->certified_yn == 'Y')
							<span class="entry-certified">인증</span>
						@endif
					</td>
					<td>{{ $row->certified_yn == 'Y' ? $row->uid : '' }}</td>
					<td>{{ $row->name_kr }}</td>
					<td>{{ $row->license_number }}</td>
					<td>{{ $row->company }}</td>
					<td>{{ $row->phone }}</td>
					<td>{{ number_format((int) $row->amount) }}</td>
					<td>
						@if(($row->submit_status ?? $conferenceConfig['code']['submitted']) == $conferenceConfig['code']['draft'])
						@else
							<select class="form-item entry-select js-entry-method">
								<option value="">선택</option>
								@foreach($conferenceConfig['payment_method'] as $key => $label)
									<option value="{{ $key }}" {{ $row->payment_method == $key ? 'selected' : '' }}>{{ $label }}</option>
								@endforeach
							</select>
						@endif
					</td>
					<td>
						@if(($row->submit_status ?? $conferenceConfig['code']['submitted']) == $conferenceConfig['code']['draft'])
							작성중
						@else
							<select class="form-item entry-select js-entry-status" style="color: {{ $conferenceConfig['payment_status_color'][$row->payment_status] ?? '#111111' }};">
								<option value="">선택</option>
								@foreach($conferenceConfig['payment_status'] as $key => $label)
									<option value="{{ $key }}" {{ $row->payment_status == $key ? 'selected' : '' }}>{{ $label }}</option>
								@endforeach
							</select>
						@endif
					</td>
					<td>
						@if($row->payment_method == $conferenceConfig['code']['bank'])
							{{ $row->depositor }}
							@if($row->deposit_due)
								<br>({{ $row->deposit_due->format('Y-m-d') }})
							@endif
						@endif
					</td>
					<td>
						@if(in_array($row->payment_status, $conferenceConfig['paid_status'], true) && $row->paid_at)
							{{ $row->paid_at->format('Y-m-d') }}<br>{{ $row->paid_at->format('H:i:s') }}
						@endif
					</td>
					<td>
						@if($row->created_at)
							{{ $row->created_at->format('Y-m-d') }}<br>{{ $row->created_at->format('H:i:s') }}
						@endif
					</td>
					<td>
						@if($row->payment_method == $conferenceConfig['code']['card'] && !empty($row->tid))
							<a href="{{ $conferenceConfig['kcp_bill_url'] . $row->tid }}" class="btn btn-small color-type2 call-popup" data-name="kcp-bill" data-width="720" data-height="800">전표</a>
						@endif
					</td>
					<td>
						@if(in_array($row->payment_status, $conferenceConfig['paid_status'], true))
							<a href="{{ route('conference.receipt', ['code' => $conference->code, 'entry' => $row->sid]) }}" class="btn btn-small color-type2 call-popup" data-name="conference-receipt" data-width="720" data-height="900">영수증</a>
						@endif
					</td>
					<td>
						@if(($row->submit_status ?? '') == $conferenceConfig['code']['submitted'])
							<a href="{{ route('conference.remail', ['code' => $conference->code, 'kind' => 'reg', 'entry' => $row->sid]) }}" class="btn btn-small color-type2 call-popup" data-name="conference-remail" data-width="860" data-height="900">재발송</a>
						@endif
					</td>
					<td>
						<a href="{{ route('conference.memo', ['code' => $conference->code, 'entry' => $row->sid]) }}" class="btn btn-small {{ empty($row->memo) ? 'color-type18' : 'color-type2' }} call-popup" data-name="conference-memo" data-width="640" data-height="420">메모</a>
					</td>
					<td>
						<a href="{{ route('conference.registration', ['code' => $conference->code, 'entry' => $row->sid]) }}" class="btn-admin call-popup" data-name="conference-registration" data-width="860" data-height="860">
							<img src="/assets_admin/image/ic_modify.png" alt="수정">
						</a>
						<a href="javascript:void(0);" class="btn-admin js-entry-del">
							<img src="/assets_admin/image/ic_del.png" alt="삭제">
						</a>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="20">등록된 내역이 없습니다.</td>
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
		const statusColor = @json($conferenceConfig['payment_status_color']);

		$(document).on('change', '#li_page', function () {
			$('input[name="li_page"]').val($(this).val());
			$('#searchF').trigger('submit');
		});

		$('#entry-excel').on('click', function () {
			const query = $('#searchF').serialize();
			location.href = $('#searchF').attr('action') + '?' + query + '&excel=1';
		});

		$('#entry-stat-toggle').on('click', function () {
			const $stat = $('#entry-stat');
			if ($stat.is(':visible')) {
				$stat.slideUp();
				$(this).text('열기');
				return;
			}
			$stat.slideDown();
			$(this).text('닫기');
		});

		$(document).on('change', '.js-entry-status', function () {
			const value = $(this).val();
			if (value == '') {
				return;
			}
			$(this).css('color', statusColor[value] || '#111111');
			callAjax(dataUrl, {
				case: 'entry-status',
				sid: $(this).closest('tr').data('sid'),
				value: value
			});
		});

		$(document).on('change', '.js-entry-method', function () {
			const value = $(this).val();
			if (value == '') {
				return;
			}
			callAjax(dataUrl, {
				case: 'entry-method',
				sid: $(this).closest('tr').data('sid'),
				value: value
			});
		});

		$(document).on('click', '.js-entry-del', function () {
			if (!confirm('삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, {
				case: 'entry-delete',
				sid: $(this).closest('tr').data('sid'),
				kind: 'reg'
			});
		});
	</script>
@endsection
