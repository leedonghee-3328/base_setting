@extends('admin.layouts.admin-layout')

@section('addStyle')
	<style>
		#renew-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			text-align: center;
			padding-left: 20px;
			padding-right: 20px;
		}
		#renew-btn:before,
		#renew-btn:after { content: none; }
	</style>
@endsection

@section('contents')
	<div class="sub-contents">

		@include('admin.layouts.include.sub-tit')

		<div class="sub-tab-wrap">
			<ul class="sub-tab-menu cf">
				<li class="{{ empty($feeCase) ? 'on' : '' }}">
					<a href="{{ route('fee') }}">전체 ({{ $caseCnt['total'] ?? 0 }}명)</a>
				</li>

				<li class="{{ request()->case == 'full' ? 'on' : '' }}">
					<a href="{{ route('fee', ['case' => 'full']) }}">완납회원 ({{ $caseCnt['Y'] ?? 0 }}명)</a>
				</li>

				<li class="{{ request()->case == 'unpaid' ? 'on' : '' }}">
					<a href="{{ route('fee', ['case' => 'unpaid']) }}">미납회원 ({{ $caseCnt['N'] ?? 0 }}명)</a>
				</li>
			</ul>
		</div>

		<form id="searchF" name="searchF" action="{{ route('fee', $feeCase) }}" class="sch-form-wrap">
			<fieldset>
				<legend class="hide">검색</legend>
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
							<th scope="row">회원등급</th>
							<td class="text-left" >
								<select name="level" class="form-item">
									<option value="">전체</option>

									@foreach($userConfig['level'] as $key => $val)
										<option value="{{ $key }}" {{ (request()->level ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
									@endforeach
								</select>
							</td>

							<th scope="row">이름</th>
							<td class="text-left">
								<input type="text" name="name_kr" value="{{ request()->name_kr ?? '' }}" class="form-item">
							</td>

						</tr>

						<tr>
							<th scope="row">회원 ID</th>
							<td class="text-left">
								<input type="text" name="id" value="{{ request()->id ?? '' }}" class="form-item">
							</td>

							<th scope="row">면허번호</th>
							<td class="text-left">
								<input type="text" name="license_number" value="{{ request()->license_number ?? '' }}" class="form-item">
							</td>
						</tr>

						<tr>
							<th scope="row">회비 구분</th>
							<td class="text-left">
								<select name="category" class="form-item">
									<option value="">전체</option>

									@foreach($feeConfig['category'] as $key => $val)
										<option value="{{ $key }}" {{ (request()->category ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
									@endforeach
								</select>
							</td>

							<th scope="row">납부 상태</th>
							<td class="text-left">
								<select name="payment_status" class="form-item">
									<option value="">전체</option>

									@foreach($feeConfig['payment_status'] as $key => $val)
										<option value="{{ $key }}" {{ (request()->payment_status ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
									@endforeach
								</select>
							</td>


						</tr>

						<tr>
							<th scope="row">납부방법</th>
							<td class="text-left">
								<select name="payment_method" class="form-item">
									<option value="">전체</option>

									@foreach($feeConfig['payment_method'] as $key => $val)
										<option value="{{ $key }}" {{ (request()->payment_method ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
									@endforeach
								</select>
							</td>

							<th scope="row">회비 셋팅 연도</th>
							<td class="text-left">
								<div style="display: flex; justify-content: space-between; align-items: center;">
									<select name="sYear" class="form-item n2">
										<option value="">전체</option>

										@foreach($feeConfig['year'] as $key => $val)
											<option value="{{ $key }}" {{ (request()->sYear ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
										@endforeach
									</select>
									<span>~</span>
									<select name="eYear" class="form-item n2">
										<option value="">전체</option>

										@foreach($feeConfig['year'] as $key => $val)
											<option value="{{ $key }}" {{ (request()->eYear ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
										@endforeach
									</select>
								</div>

							</td>
						</tr>
						</tbody>
					</table>
				</div>

				<input type="hidden" name="li_page" value="{{ $li_page }}" readonly>

				<div class="btn-wrap text-center">
					<button type="submit" class="btn btn-type1 color-type17">검색</button>
					<a href="{{ route('fee', $feeCase) }}" class="btn btn-type1 color-type18">검색 초기화</a>
					<a href="{{ route('fee.excel', request()->except(['page']) + $feeCase) }}" class="btn btn-type1 color-type19">데이터 엑셀 백업</a>
					<a href="{{ route('fee.upsert') }}" class="btn btn-type1 color-type20 call-popup" data-width="850" data-name="fee-upsert">회비 등록</a>
				</div>
			</fieldset>
		</form>

		<div class="table-wrap mb-20" style="margin-top: 10px;">
			<table class="cst-table list-table">
				<caption class="hide">회비 통계</caption>
				<thead>
					<tr>
						<th colspan="3" scope="col">
							회비 통계
							<button type="button" class="btn btn-small btn-line color-type17" id="fee-stat-toggle" style="padding: 4px 10px; margin-left: 10px; font-size: 1.2rem; vertical-align: middle;">열기</button>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="3" style="padding: 0;">
							<div id="fee-stat" style="display: none;">
								<table class="cst-table abs-info-table" style="width: 100%;">
									<colgroup>
										<col style="width: 20%;">
										<col style="width: 40%;">
										<col style="width: 40%;">
									</colgroup>
									<thead>
										<tr>
											<th>총 등록 수</th>
											<th>완납</th>
											<th>미납</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>{{ number_format($caseCnt['total'] ?? 0) }}</td>
											<td>{{ number_format($caseCnt['Y'] ?? 0) }}</td>
											<td>{{ number_format($caseCnt['N'] ?? 0) }}</td>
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
			<span class="cnt full-left">
				[총 <strong>{{ number_format($list->total()) }}</strong>개]
			</span>

			<a href="javascript:void(0);" class="btn btn-type1 color-type20" id="renew-btn">회비갱신</a>
			@include('admin.layouts.include.li_page')
		</div>

		<div class="table-wrap" style="margin-top: 10px;">
			<table class="cst-table list-table">
				<caption class="hide">목록</caption>

				<colgroup>
					<col style="width: 3%;">
					<col style="width: 4%;">
					<col style="width: 4%;">
					<col style="width: 5%;">
					<col style="width: 4%;">

					<col style="width: 7%;">
					<col style="width: 4%;">
					<col style="width: 7%;">
					<col style="width: 5%;">
					<col style="width: 5%;">

					<col style="width: 6%;">
					<col style="width: 6%;">
					<col style="width: 5%;">
					<col style="width: 6%;">
					<col style="width: 4%;">

				</colgroup>

				<thead>
				<tr>
					<th scope="col">NO</th>
					<th scope="col">회원등급</th>
					<th scope="col">성명</th>
					<th scope="col">아이디</th>
					<th scope="col">회비년도</th>
					<th scope="col">회비구분</th>
					<th scope="col">회비금액</th>
					<th scope="col">결제상태</th>
					<th scope="col">결제방법</th>
					<th scope="col">결제완료일</th>
					<th scope="col">영수증</th>
					<th scope="col">비고</th>
					<th scope="col">프린트 횟수</th>
					<th scope="col">회비내역</th>
					<th scope="col">관리</th>
				</tr>
				</thead>

				<tbody>
				@forelse($list as $row)
					<tr data-sid="{{ $row->sid }}">
						<td>{{ $row->seq }}</td>
						<td>{{ $userConfig['level'][$row->level ?? optional($row->user)->level ?? ''] ?? '' }}</td>
						<td>{{ optional($row->user)->name_kr ?? '' }}</td>
						<td>{{ optional($row->user)->uid ?? '' }}</td>
						<td>{{ $row->year ?? '' }}</td>
						<td>{{ $feeConfig['category'][$row->category ?? ''] ?? '' }}</td>
						<td>{{ number_format($row->price ?? 0) }}</td>
						<td>
							<select class="form-item payment-status" style="color: {{ $feeConfig['payment_status_color'][$row->payment_status ?? ''] ?? '#111111' }}; font-weight: 600;">
								@foreach($feeConfig['payment_status'] as $key => $val)
									<option value="{{ $key }}" style="color: {{ $feeConfig['payment_status_color'][$key] ?? '#111111' }};" {{ ($row->payment_status ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
								@endforeach
							</select>
						</td>
						<td>{{ $feeConfig['payment_method'][$row->payment_method ?? ''] ?? '' }}</td>
						<td>
							@if(($row->payment_method ?? '') != 'F' && isValidTimestamp($row->payment_date))
								{{ \Carbon\Carbon::parse($row->payment_date)->format('Y-m-d') }}
							@endif
						</td>
						<td>
							@if(in_array($row->payment_status ?? '', $feeConfig['receipt_status'] ?? [], true) && !empty(optional($row->user)->sid) && !empty($row->tid))
								<a href="{{ route('fee.receipt', ['user_sid' => $row->user->sid, 'tid' => $row->tid]) }}" class="btn btn-small color-type2 call-popup" data-name="receipt-pop" data-width="600" data-height="650">영수증</a>
							@endif
						</td>
						<td class="text-left" style="word-break: break-all;">{{ $row->memo ?? '' }}</td>
						<td>{!! $row->printHistoryText() !!}</td>
						<td>
							<a href="{{ route('fee.popup.all-list', ['user_sid' => $row->user_sid]) }}" class="btn btn-small color-type5 call-popup" data-width="1400" data-height="800" data-name="fee-all-list">
								전체내역
							</a>
						</td>
						<td>
							<a href="{{ route('fee.upsert', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-popup_name="fee-upsert" data-width="950" data-height="900">
								<img src="/assets_admin/image/ic_modify.png" alt="수정">
							</a>

							<a href="javascript:void(0);" class="btn-admin btn-del">
								<img src="/assets_admin/image/ic_del.png" alt="삭제">
							</a>
						</td>
					</tr>
				@empty
					<tr>
						<td colspan="15">회비내역이 없습니다.</td>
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
		$(document).ready(function () {
			$('#fee-stat-toggle').on('click', function () {
				const $wrapper = $('#fee-stat');
				const $btn = $(this);

				if ($wrapper.is(':visible')) {
					$wrapper.slideUp();
					$btn.text('열기');
				} else {
					$wrapper.slideDown();
					$btn.text('닫기');
				}
			});
		});

		const dataUrl = '{{ route('fee.data') }}';
		const statusColor = @json($feeConfig['payment_status_color']);

		const getPK = (_this) => {
			return $(_this).closest('tr').data('sid');
		}

		$(document).on('click', '#renew-btn', function () {
			if (confirm('회비를 갱신 하시겠습니까?')) {
				callAjax(dataUrl, {
					'case': 'fee-renew',
				});
			}
		});

		// $(document).on('change', '.payment-status', function () {
		//     const _this = this;
		//     const sid = getPK(_this);
		//
		//     callAjax(dataUrl, {
		//         'case': 'db-change',
		//         'sid': sid,
		//         'field': 'payment_status',
		//         'value': $(_this).val(),
		//     });
		// });

		$(document).on('change', '.payment-status', function () {
			$(this).css('color', statusColor[$(this).val()] || '#111111');
			callAjax(dataUrl, {
				'case': 'change-payment_status',
				'sid': getPK(this),
				'value': $(this).val(),
			});
		});

		$(document).on('click', '.btn-del', function () {
			const _this = this;
			const sid = getPK(_this);

			if (confirm('삭제 하시겠습니까?')) {
				callAjax(dataUrl, {
					'case': 'fee-delete',
					'sid': sid,
				});
			}
		});
	</script>
@endsection
