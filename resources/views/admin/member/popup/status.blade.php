@extends('admin.layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">
			@if(($user->license_number ?? '') != '')
				회원 정보: {{ $user->name_kr ?? '' }} | 면허번호 : {{ $user->license_number }} | {{ $user->name_eng ?? '' }}
			@else
				{{ $user->name_kr ?? '' }} | {{ $user->uid ?? '' }}
			@endif
		</h3>
	</div>

	@if($fees->isNotEmpty())
		<div class="sub-tit-wrap">
			<h4 class="sub-tit">회비납부현황</h4>
		</div>
		<div class="table-wrap scroll-x">
			<table class="cst-table list-table">
				<caption class="hide">회비 납부 현황</caption>
				<colgroup>
					<col style="width: 6%;">
					<col style="width: 9%;">
					<col style="width: 9%;">
					<col style="width: 10%;">
					<col style="width: 10%;">
					<col style="width: 10%;">
					<col style="width: 10%;">
					<col style="width: 7%;">
					<col style="width: 18%;">
					<col style="width: 8%;">
				</colgroup>
				<thead>
					<tr>
						<th scope="col">년도</th>
						<th scope="col">회비구분</th>
						<th scope="col">회비금액</th>
						<th scope="col">납부일</th>
						<th scope="col">결제수단</th>
						<th scope="col">입금자명</th>
						<th scope="col">납부상태</th>
						<th scope="col">영수증</th>
						<th scope="col">프린트횟수</th>
						<th scope="col">관리</th>
					</tr>
				</thead>
				<tbody>
					@foreach($fees as $row)
						<tr data-sid="{{ $row->sid }}">
							<td>{{ $row->year ?? '' }}</td>
							<td>{{ $feeConfig['category'][$row->category ?? ''] ?? '' }}</td>
							<td>{{ number_format($row->price ?? 0) }}</td>
							<td>
								@if(($row->payment_method ?? '') != 'F' && isValidTimestamp($row->payment_date))
									{{ \Carbon\Carbon::parse($row->payment_date)->format('Y-m-d') }}
								@endif
							</td>
							<td>{{ $feeConfig['payment_method'][$row->payment_method ?? ''] ?? '' }}</td>
							<td>{{ $row->depositor ?? '' }}</td>
							<td style="color: {{ $feeConfig['payment_status_color'][$row->payment_status ?? ''] ?? '#111111' }}; font-weight: 600;">
								{{ $feeConfig['payment_status'][$row->payment_status ?? ''] ?? '' }}
							</td>
							<td>
								@if(in_array($row->payment_status ?? '', $feeConfig['receipt_status'] ?? [], true) && !empty($row->tid))
									<a href="{{ route('fee.receipt', ['user_sid' => $user->sid, 'tid' => $row->tid]) }}" class="btn btn-small color-type2 call-popup" data-name="receipt-pop" data-width="600" data-height="650">영수증</a>
								@endif
							</td>
							<td>{!! $row->printHistoryText() !!}</td>
							<td>
								<a href="{{ route('fee.upsert', ['sid' => $row->sid, 'user_sid' => $user->sid]) }}" class="btn-admin call-popup" data-name="fee-upsert" data-width="1000" data-height="900">
									<img src="/assets_admin/image/ic_modify.png" alt="수정">
								</a>
								<a href="javascript:void(0);" class="btn-admin btn-del">
									<img src="/assets_admin/image/ic_del.png" alt="삭제">
								</a>
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	@endif

	@if($conferences->isNotEmpty())
		<div class="sub-tit-wrap" style="margin-top: 30px;">
			<h4 class="sub-tit">학술대회 참석현황</h4>
		</div>
		<div class="table-wrap scroll-x">
			<table class="cst-table list-table">
				<caption class="hide">학술대회 참석현황</caption>
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">행사명</th>
						<th scope="col">행사 일자</th>
						<th scope="col">등록비</th>
						<th scope="col">사전등록 납부일</th>
						<th scope="col">결제수단</th>
						<th scope="col">영수증</th>
					</tr>
				</thead>
				<tbody>
					@foreach($conferences as $index => $row)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $row->name ?? '' }}</td>
							<td>{{ $row->event_date ?? '' }}</td>
							<td>{{ number_format($row->price ?? 0) }}</td>
							<td>{{ $row->paid_at ?? '' }}</td>
							<td>{{ $row->payment_method ?? '' }}</td>
							<td>
								@if(!empty($row->receipt_url))
									<a href="{{ $row->receipt_url }}" class="btn btn-small color-type2 call-popup" data-name="conference-receipt" data-width="600" data-height="650">영수증</a>
								@endif
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	@endif
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('fee.data') }}';

		$(document).on('click', '.btn-del', function () {
			const sid = $(this).closest('tr').data('sid');

			if (confirm('삭제 하시겠습니까?')) {
				callAjax(dataUrl, {
					'case': 'fee-delete',
					'sid': sid,
				});
			}
		});
	</script>
@endsection
