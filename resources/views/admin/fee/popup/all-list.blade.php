@extends('admin.layouts.popup-layout')

@section('addStyle')
	<style>
		.print-history {
			white-space: normal;
			overflow-wrap: anywhere;
		}
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ $user->name_kr ?? '' }}님({{ $user->name_eng ?? '' }}) 회비 납부 현황</h3>
	</div>

	<div class="list-contop text-right cf">
		<a href="{{ route('fee.upsert',['user_sid' => $user->sid]) }}" class="btn btn-small color-type6 call-popup" data-width="1000" data-height="900" data-name="fee-upsert">
			추가등록
		</a>
	</div>

	<div class="table-wrap scroll-x">
		<table class="cst-table list-table">
			<caption class="hide">회비 납부 목록</caption>
			<colgroup>
				<col style="width: 5%;">
				<col style="width: 9%;">
				<col style="width: 8%;">
				<col style="width: 11%;">
				<col style="width: 8%;">
				<col style="width: 7%;">
				<col style="width: 10%;">
				<col style="width: 11%;">
				<col style="width: 15%;">
				<col style="width: 10%;">
				<col style="width: 6%;">
			</colgroup>

			<thead>
			<tr>
				<th scope="col">년도</th>
				<th scope="col">회비구분</th>
				<th scope="col">회비금액</th>
				<th scope="col">결제완료일</th>
				<th scope="col">결제수단</th>
				<th scope="col">입금자명</th>
				<th scope="col">결제상태</th>
				<th scope="col">영수증</th>
				<th scope="col">비고</th>
				<th scope="col">프린트<br>횟수</th>
				<th scope="col">관리</th>
			</tr>
			</thead>

			<tbody>
			@forelse($list as $row)
				<tr data-sid="{{ $row->sid }}">
					<td>{{ $row->year ?? '' }}</td>
					<td>{{ $feeConfig['category'][$row->category ?? ''] ?? '' }}</td>
					<td>{{ number_format($row->price ?? 0) }}</td>
					<td style="white-space: nowrap;">
						@if(($row->payment_method ?? '') != 'F' && isValidTimestamp($row->payment_date))
							{{ \Carbon\Carbon::parse($row->payment_date)->format('Y-m-d') }}
						@endif
					</td>
					<td>{{ $feeConfig['payment_method'][$row->payment_method ?? ''] ?? '' }}</td>
					<td style="word-break: break-all;">{{ $row->depositor ?? '' }}</td>
					<td>
						<select name="payment_status" class="form-item payment-status" style="color: {{ $feeConfig['payment_status_color'][$row->payment_status ?? ''] ?? '#111111' }}; font-weight: 600;">
							@foreach($feeConfig['payment_status'] as $key => $val)
								<option value="{{ $key }}" style="color: {{ $feeConfig['payment_status_color'][$key] ?? '#111111' }};" {{ ($row->payment_status ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
							@endforeach
						</select>
					</td>
					<td style="white-space: nowrap;">
						@if(in_array($row->payment_status ?? '', $feeConfig['receipt_status'] ?? [], true))
							<a href="{{ route('fee.receipt', ['user_sid' => $user->sid, 'tid' => $row->tid, 'sid' => $row->sid]) }}" class="btn btn-small color-type2 call-popup" data-name="receipt-pop" data-width="600" data-height="650">영수증</a>
						@endif
					</td>
					<td class="text-left" style="word-break: break-all;">{{ $row->memo ?? '' }}</td>
					<td class="print-history">{!! $row->printHistoryText() !!}</td>
					<td>
						<a href="{{ route('fee.upsert', ['sid' => $row->sid,'user_sid'=>$user->sid]) }}" class="btn-admin call-popup" data-popup_name="fee-upsert" data-width="1000" data-height="900">
							<img src="/assets_admin/image/ic_modify.png" alt="수정">
						</a>

						<a href="javascript:void(0);" class="btn-admin btn-del">
							<img src="/assets_admin/image/ic_del.png" alt="삭제">
						</a>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="11">회비 내역이 없습니다.</td>
				</tr>
			@endforelse
			</tbody>
		</table>
	</div>

	{{ $list->links('pagination::custom') }}
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('fee.data') }}';
		const statusColor = @json($feeConfig['payment_status_color']);

		const getPK = (_this) => {
			return $(_this).closest('tr').data('sid');
		}

		$(document).on('change', '[name="payment_status"]', function () {
			$(this).css('color', statusColor[$(this).val()] || '#111111');
			callAjax(dataUrl, {
				'case': 'change-payment_status',
				'sid': getPK(this),
				'value': $(this).val(),
			});
		});

		$(document).on('click', '.btn-del', function () {
			const sid = $(this).closest('tr').data('sid');

			if (confirm('삭제 하시겠습니까?')) {
				callAjax('{{ route('fee.data') }}', {
					'case': 'fee-delete',
					'sid': sid,
				})
			}
		});
	</script>
@endsection
