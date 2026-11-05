@extends('admin.layouts.popup-layout')

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">회원검색</h3>
	</div>

	<form id="searchF" action="{{ route('mail.address.detail.upsert', ['ma_sid' => request()->ma_sid, 'type' => 'search']) }}" class="sch-form-wrap">
		<div class="table-wrap">
			<table class="cst-table">
				<tbody>
					<tr>
						<th scope="row" style="width: 30%;">검색</th>
						<td class="text-left">
							<select name="field" class="form-item" style="width: 120px;">
								<option value="name" {{ (request()->field ?? 'name') != 'email' ? 'selected' : '' }}>이름</option>
								<option value="email" {{ request()->field == 'email' ? 'selected' : '' }}>이메일</option>
							</select>
							<input type="text" name="keyword" value="{{ request()->keyword }}" class="form-item" style="width: 220px;" autocomplete="off">
							<button type="submit" class="btn btn-small color-type5" style="height: 40px; margin-left: 6px; vertical-align: middle;">검색</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</form>

	<div class="table-wrap" style="margin-top: 12px;">
		<table class="cst-table list-table">
			<caption class="hide">회원 검색 결과</caption>
			<thead>
				<tr>
					<th scope="col">아이디</th>
					<th scope="col">성명</th>
					<th scope="col">이메일</th>
					<th scope="col">등록</th>
				</tr>
			</thead>
			<tbody>
				@forelse($users as $user)
					@php
						$emailKey = mb_strtolower(trim((string) $user->email));
						$registered = $emailKey != '' && in_array($emailKey, $registeredEmails ?? [], true);
					@endphp
					<tr>
						<td>{{ $user->uid }}</td>
						<td>{{ $user->name_kr }}</td>
						<td>{{ $user->email }}</td>
						<td>
							@if(!$registered)
								<button type="button" class="btn btn-small color-type2 js-member-add" data-sid="{{ $user->sid }}">등록</button>
							@endif
						</td>
					</tr>
				@empty
					<tr>
						<td colspan="4">검색 결과가 없습니다.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>

	<div class="btn-wrap text-center" style="margin-top: 16px;">
		<a href="javascript:window.close();" class="btn btn-type1 color-type3">닫기</a>
	</div>
@endsection

@section('addScript')
	<script>
		$(document).on('click', '.js-member-add', function () {
			callAjax('{{ route('mail.address.data') }}', {
				case: 'member-create',
				ma_sid: '{{ request()->ma_sid }}',
				user_sid: $(this).data('sid')
			});
		});
	</script>
@endsection