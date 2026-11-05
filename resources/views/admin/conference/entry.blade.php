@extends('admin.layouts.admin-layout')

@section('addStyle')
	<style>
		.entry-certified { color: #124f90; font-weight: 700; }
		.entry-stat { display: none; margin-top: 12px; }
		.entry-stat.open { display: block; }
	</style>
@endsection

@section('contents')
	<div class="sub-contents">
		<div class="sub-tit-wrap">
			<h3 class="sub-tit">{{ $conference->name }}</h3>
		</div>

		<div class="sub-tab-wrap">
			<ul class="sub-tab-menu cf">
				<li class="{{ $kind == 'reg' ? 'on' : '' }}">
					<a href="{{ route('conference.entry', ['sid' => $conference->sid, 'kind' => 'reg']) }}">사전등록 현황</a>
				</li>
				<li class="{{ $kind == 'abs' ? 'on' : '' }}">
					<a href="{{ route('conference.entry', ['sid' => $conference->sid, 'kind' => 'abs']) }}">초록접수 현황</a>
				</li>
			</ul>
		</div>

		<form id="searchF" action="{{ route('conference.entry', ['sid' => $conference->sid, 'kind' => $kind]) }}" class="sch-form-wrap">
			<fieldset>
				<legend class="hide">접수 검색</legend>
				<input type="hidden" name="li_page" value="{{ $li_page }}">
				<div class="table-wrap">
					<table class="cst-table">
						<colgroup>
							<col style="width: 16%;">
							<col style="width: 34%;">
							<col style="width: 16%;">
							<col style="width: 34%;">
						</colgroup>
						<tbody>
							<tr>
								<th scope="row">이름</th>
								<td class="text-left"><input type="text" name="name" value="{{ request()->name }}" class="form-item"></td>
								<th scope="row">아이디</th>
								<td class="text-left"><input type="text" name="uid" value="{{ request()->uid }}" class="form-item"></td>
							</tr>
							<tr>
								<th scope="row">결제상태</th>
								<td class="text-left">
									<select name="payment_status" class="form-item">
										<option value="">전체</option>
										@foreach($conferenceConfig['payment_status'] as $key => $label)
											<option value="{{ $key }}" {{ request()->payment_status == $key ? 'selected' : '' }}>{{ $label }}</option>
										@endforeach
									</select>
								</td>
								<th scope="row">회원구분</th>
								<td class="text-left">
									<select name="member_type" class="form-item">
										<option value="">전체</option>
										@foreach($conferenceConfig['member_type'] as $key => $label)
											<option value="{{ $key }}" {{ request()->member_type == $key ? 'selected' : '' }}>{{ $label }}</option>
										@endforeach
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row">등록구분</th>
								<td class="text-left" colspan="3">
									<select name="category" class="form-item">
										<option value="">전체</option>
										@foreach($conferenceConfig['category'] as $key => $label)
											<option value="{{ $key }}" {{ request()->category == $key ? 'selected' : '' }}>{{ $label }}</option>
										@endforeach
									</select>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="btn-wrap text-center">
					<button type="submit" class="btn btn-type1 color-type17">검색</button>
					<a href="{{ route('conference.entry', ['sid' => $conference->sid, 'kind' => $kind]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
					<button type="button" class="btn btn-type1 color-type20" id="entry-excel">엑셀 백업</button>
					<button type="button" class="btn btn-type1 color-type5" id="entry-manual">임의 등록</button>
				</div>
			</fieldset>
		</form>

		<div class="list-contop cf">
			<button type="button" class="btn btn-small color-type2" id="entry-stat-toggle">통계 열기</button>
			<div class="entry-stat" id="entry-stat">
				<table class="cst-table">
					<caption class="hide">접수 통계</caption>
					<tbody>
						<tr>
							<th scope="row">등록비</th>
							<td class="text-left">
								입금 {{ number_format($stats['paid']) }} |
								미입금 {{ number_format($stats['unpaid']) }} |
								취소 {{ number_format($stats['cancel']) }}
							</td>
						</tr>
						<tr>
							<th scope="row">구분</th>
							<td class="text-left">
								회원: {{ number_format($stats['member']) }}명
								@php
									$memberStat = [];
									foreach ($conferenceConfig['member_category'] as $code) {
										$memberStat[] = $conferenceConfig['category'][$code] . ':' . number_format($stats['member_detail'][$code] ?? 0) . '명';
									}
								@endphp
								({{ implode(' | ', $memberStat) }})
								<br>비회원: {{ number_format($stats['nonmember']) }}명
								<br>학생/전공의: {{ number_format($stats['student']) }}명
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>

		<div class="list-contop text-right cf">
			<span class="cnt full-left">@include('admin.layouts.include.li_page', ['pageSizes' => $conferenceConfig['page_size']])</span>
		</div>

		<div class="table-wrap" style="overflow-x: auto;">
			<table class="cst-table list-table">
				<caption class="hide">{{ $kind == 'abs' ? '초록접수' : '사전등록' }} 명단</caption>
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
						<th scope="col">메모</th>
						<th scope="col">관리</th>
					</tr>
				</thead>
				<tbody>
					@forelse($list as $row)
						<tr data-sid="{{ $row->sid }}">
							<td>{{ $row->seq }}</td>
							<td>{{ $row->receipt_no }}</td>
							<td>{{ $conferenceConfig['member_type'][$row->member_type] ?? '' }}</td>
							<td>{{ $conferenceConfig['category'][$row->category] ?? '' }}</td>
							<td>
								@if($row->member_type == 'M' && $row->certified_yn == 'Y')
									<span class="entry-certified">인증</span>
								@endif
							</td>
							<td>{{ $row->certified_yn == 'Y' ? $row->uid : '' }}</td>
							<td>{{ $row->name_kr }}</td>
							<td>{{ $row->license_number }}</td>
							<td>{{ $row->company }}</td>
							<td>{{ $row->phone }}</td>
							<td>{{ number_format($row->amount) }}</td>
							<td>{{ $conferenceConfig['payment_method'][$row->payment_method] ?? '' }}</td>
							<td>
								<select class="form-item js-entry-status" style="color: {{ $conferenceConfig['payment_status_color'][$row->payment_status] ?? '#111111' }};">
									<option value="">선택</option>
									@foreach($conferenceConfig['payment_status'] as $key => $label)
										<option value="{{ $key }}" {{ $row->payment_status == $key ? 'selected' : '' }}>{{ $label }}</option>
									@endforeach
								</select>
							</td>
							<td>
								@if($row->payment_method == 'B')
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
							<td>{{ optional($row->created_at)->format('Y-m-d') }}</td>
							<td>
								@if($row->payment_method == 'C' && !empty($row->tid))
									<a href="{{ $conferenceConfig['kcp_bill_url'] . $row->tid }}" class="btn btn-small color-type2 call-popup" data-name="kcp-bill" data-width="720" data-height="800">전표</a>
								@endif
							</td>
							<td>
								@if(in_array($row->payment_status, $conferenceConfig['paid_status'], true))
									<button type="button" class="btn btn-small color-type2 js-ready">영수증</button>
								@endif
							</td>
							<td>
								<a href="{{ route('conference.memo', ['sid' => $conference->sid, 'entry' => $row->sid]) }}" class="btn btn-small {{ empty($row->memo) ? 'color-type18' : 'color-type2' }} call-popup" data-name="conference-memo" data-width="640" data-height="420">메모</a>
							</td>
							<td>
								<button type="button" class="btn-admin js-ready">
									<img src="/assets_admin/image/ic_modify.png" alt="수정">
								</button>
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

		$('#entry-manual, .js-ready').on('click', function () {
			alert('준비중입니다.');
		});

		$('#entry-stat-toggle').on('click', function () {
			const $stat = $('#entry-stat');
			$stat.toggleClass('open');
			$(this).text($stat.hasClass('open') ? '통계 닫기' : '통계 열기');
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

		$(document).on('click', '.js-entry-del', function () {
			if (!confirm('삭제 하시겠습니까? 삭제 후 복구 불가능합니다.')) {
				return;
			}
			callAjax(dataUrl, {
				case: 'entry-delete',
				sid: $(this).closest('tr').data('sid')
			});
		});
	</script>
@endsection
