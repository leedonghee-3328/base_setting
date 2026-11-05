@extends('admin.layouts.admin-layout')

@section('addStyle')
@endsection

@section('contents')
	<div class="sub-contents">

		@include('admin.layouts.include.sub-tit')

		<div class="sub-tab-wrap">
			<ul class="sub-tab-menu cf">
				@foreach($userConfig['list_case'] as $key => $item)
					@php $case = $key == 'all' ? '' : $key; @endphp
					<li class="{{ (request()->case ?? '') == $case ? 'on' : '' }}">
						<a href="{{ $case == '' ? route('member') : route('member', ['case' => $case]) }}">{{ $item['name'] }}</a>
					</li>
				@endforeach
			</ul>
		</div>

		<form id="searchF" name="searchF" action="{{ route('member', $memberCase) }}" class="sch-form-wrap">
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
						@if(request()->case != 'out')
							<tr>
								<th scope="row">회원등급</th>
								<td class="text-left">
									<select name="level" class="form-item">
										<option value="">전체</option>
										@foreach(['W', 'A', 'B', 'M'] as $key)
											<option value="{{ $key }}" {{ (request()->level ?? '') == $key ? 'selected' : '' }}>{{ $userConfig['level'][$key] }}</option>
										@endforeach
									</select>
								</td>
								<th scope="row">회원상태</th>
								<td class="text-left">
									<select name="confirm" class="form-item">
										<option value="">전체</option>
										@foreach($userConfig['confirm'] as $key => $val)
											<option value="{{ $key }}" {{ (request()->confirm ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
										@endforeach
									</select>
								</td>
							</tr>
						@endif
						<tr>
							<th scope="row">이름</th>
							<td class="text-left">
								<input type="text" name="name_kr" value="{{ request()->name_kr ?? '' }}" class="form-item">
							</td>
							<th scope="row">아이디</th>
							<td class="text-left">
								<input type="text" name="id" value="{{ request()->id ?? '' }}" class="form-item">
							</td>
						</tr>
						<tr>
							<th scope="row">이메일</th>
							<td class="text-left" @if(request()->case == 'out') colspan="3" @endif>
								<input type="text" name="email" value="{{ request()->email ?? '' }}" class="form-item">
							</td>
							@if(request()->case != 'out')
								<th scope="row">휴대폰번호</th>
								<td class="text-left">
									<input type="text" name="phone" value="{{ request()->phone ?? '' }}" class="form-item">
								</td>
							@endif
						</tr>
						@if(request()->case != 'out')
							<tr>
								<th scope="row">면허번호</th>
								<td class="text-left">
									<input type="text" name="license_number" value="{{ request()->license_number ?? '' }}" class="form-item">
								</td>
								<th scope="row">근무처정보</th>
								<td class="text-left">
									<input type="text" name="company" value="{{ request()->company ?? '' }}" class="form-item">
								</td>
							</tr>
						@endif
						</tbody>
					</table>
				</div>

				<input type="hidden" name="li_page" value="{{ $li_page }}" readonly>

				<div class="btn-wrap text-center">
					<button type="submit" class="btn btn-type1 color-type17">검색</button>
					<a href="{{ route('member', $memberCase) }}" class="btn btn-type1 color-type18">검색 초기화</a>
					<a href="{{ route('member.excel', request()->except(['page']) + $memberCase) }}" class="btn btn-type1 color-type19">데이터 엑셀 백업</a>
				</div>
			</fieldset>
		</form>

		<div class="table-wrap mb-50" style="margin-top: 10px;">
			<table class="cst-table list-table">
				<caption class="hide">인원 통계</caption>
				<thead>
					<tr>
						<th colspan="7" scope="col">
							통계
							<button type="button" class="btn btn-small btn-line color-type17" id="member-stat-toggle" style="padding: 4px 10px; margin-left: 10px; font-size: 1.2rem; vertical-align: middle;">열기</button>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="7" style="padding: 0;">
							<div id="member-stat" style="display: none;">
								<table class="cst-table abs-info-table" style="width: 100%;">
									<colgroup>
										<col style="width: calc(100% / 7);">
										<col style="width: calc(100% / 7);">
										<col style="width: calc(100% / 7);">
										<col style="width: calc(100% / 7);">
										<col style="width: calc(100% / 7);">
										<col style="width: calc(100% / 7);">
										<col style="width: calc(100% / 7);">
									</colgroup>
									<thead>
										<tr>
											<th>구분</th>
											<th>전체회원<br>(탈퇴/삭제 회원 제외)</th>
											<th>대기자</th>
											<th>정회원</th>
											<th>준회원</th>
											<th>탈퇴·삭제회원</th>
											<th>관리자</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>인원수</td>
											<td><a href="{{ route('member') }}">{{ number_format($levelCnt['total']) }}</a></td>
											<td><a href="{{ route('member', ['case' => 'levelW']) }}">{{ number_format($levelCnt['W'] ?? 0) }}</a></td>
											<td><a href="{{ route('member', ['case' => 'levelA']) }}">{{ number_format($levelCnt['A'] ?? 0) }}</a></td>
											<td><a href="{{ route('member', ['case' => 'levelB']) }}">{{ number_format($levelCnt['B'] ?? 0) }}</a></td>
											<td><a href="{{ route('member', ['case' => 'out']) }}">{{ number_format($levelCnt['out'] ?? 0) }}</a></td>
											<td><a href="{{ route('member', ['case' => 'admin']) }}">{{ number_format($levelCnt['admin'] ?? 0) }}</a></td>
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
				[총 <strong>{{ number_format($list->total()) }}</strong>명]
			</span>

			@include('admin.layouts.include.li_page', ['pageSizes' => [15, 30, 50, 100]])
		</div>

		@if(request()->case == 'out')
			@include('admin.member.include.out-list')
		@else
			@include('admin.member.include.default-list')
		@endif

		{{ $list->links('pagination::custom') }}
	</div>
@endsection

@section('addScript')
	<script>
		$(document).ready(function () {
			$('#member-stat-toggle').on('click', function () {
				const $wrapper = $('#member-stat');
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

		const dataUrl = '{{ route('member.data') }}';

		const getPK = (_this) => {
			return $(_this).closest('tr').data('sid');
		}

		$(document).on('change', '#li_page', function () {
			$('input[name="li_page"]').val($(this).val());
			$('#searchF').submit();
		});

		$(document).on('change', '.select-confirm', function () {
			callAjax(dataUrl, {
				'case': 'change-confirm',
				'sid': getPK(this),
				'field': 'confirm',
				'value': $(this).val(),
			});
		});

		//회원등급 변경
		$(document).on('change', '.select-level', function () {
			callAjax(dataUrl, {
				'case': 'change-level',
				'sid': getPK(this),
				'value': $(this).val(),
			});
		});

		//해당 회원 로그인
		$(document).on('click', '.user-login', function() {
			callAjax(dataUrl, {
				'case': 'user-login',
				'sid': getPK(this),
			});
		});
	</script>

	@yield('memberScript')
@endsection
