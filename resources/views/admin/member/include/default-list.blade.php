<div class="table-wrap" style="margin-top: 10px;">
	<table class="cst-table list-table">
		<caption class="hide">목록</caption>
		<colgroup>
			<col style="width: 4%;">
			<col style="width: 10%;">
			<col style="width: 7%;">
			<col style="width: 7%;">
			<col style="width: 8%;">
			<col style="width: 15%;">
			<col style="width: 8%;">
			<col style="width: 7%;">
			<col style="width: 10%;">
			<col style="width: 10%;">
			<col style="width: 7%;">
			<col style="width: 7%;">
		</colgroup>
		<thead>
			<tr>
				<th scope="col">NO</th>
				<th scope="col">아이디</th>
				<th scope="col">이름</th>
				<th scope="col">직책</th>
				<th scope="col">면허번호</th>
				<th scope="col">소속</th>
				<th scope="col">회원등급</th>
				<th scope="col">승인여부</th>
				<th scope="col">회원가입일/수정일</th>
				<th scope="col">회비/참석현황</th>
				<th scope="col">로그인</th>
				<th scope="col">관리</th>
			</tr>
		</thead>
		<tbody>
			@forelse($list as $row)
				<tr data-sid="{{ $row->sid }}">
					<td>{{ $row->seq }}</td>
					<td>{{ $row->uid }}</td>
					<td>
						<a href="{{ route('member.upsert', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="member-upsert" data-width="1100" data-height="900">
							{{ $row->name_kr }}
						</a>
					</td>
					<td>{{ $row->positionLabel() }}</td>
					<td>{{ $row->license_number ?? '' }}</td>
					<td>{{ $row->company_name ?? '' }}</td>
					<td>
						<select class="form-item select-level">
							@foreach(['W', 'A', 'B', 'M'] as $key)
								<option value="{{ $key }}" {{ ($row->level ?? '') == $key ? 'selected' : '' }}>{{ $userConfig['level'][$key] }}</option>
							@endforeach
							@if(!in_array($row->level, ['W', 'A', 'B', 'M'], true))
								<option value="{{ $row->level }}" selected>{{ $userConfig['level'][$row->level] ?? $row->level }}</option>
							@endif
						</select>
					</td>
					<td>
						<select class="form-item select-confirm">
							@foreach($userConfig['confirm'] as $key => $val)
								<option value="{{ $key }}" {{ ($row->confirm_yn ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
							@endforeach
						</select>
					</td>
					<td style="white-space: nowrap;">
						{{ empty($row->created_at) ? '' : $row->created_at->format('Y-m-d H:i:s') }}
						@if($row->hasEditedAt())
							<br>/ {{ $row->updated_at->format('Y-m-d H:i:s') }}
						@endif
					</td>
					<td>
						<a href="{{ route('member.popup.status', ['sid' => $row->sid]) }}" class="btn btn-small color-type1 call-popup" data-name="member-status" data-width="1400" data-height="800">회비/참석현황</a>
					</td>
					<td>
						<a href="javascript:void(0);" class="btn btn-small color-type5 user-login">로그인</a>
					</td>
					<td>
						<a href="{{ route('member.upsert', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="member-upsert" data-width="1100" data-height="900">
							<img src="/assets_admin/image/ic_modify.png" alt="수정">
						</a>
						<a href="javascript:void(0);" class="btn-admin btn-del">
							<img src="/assets_admin/image/ic_del.png" alt="삭제">
						</a>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="12">회원정보가 없습니다.</td>
				</tr>
			@endforelse
		</tbody>
	</table>
</div>

@section('memberScript')
	<script>
		$(document).on('click', '.btn-del', function () {
			if (confirm('회원을 탈퇴 완료 처리 하시겠습니까?')) {
				callAjax(dataUrl, {
					'case': 'user-delete',
					'sid': getPK(this),
				});
			}
		});
	</script>
@endsection
