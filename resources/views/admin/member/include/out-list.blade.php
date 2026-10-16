<div class="table-wrap" style="margin-top: 10px;">
	<table class="cst-table list-table">
		<caption class="hide">목록</caption>
		<thead>
			<tr>
				<th scope="col">NO</th>
				<th scope="col">아이디</th>
				<th scope="col">성명(국문)</th>
				<th scope="col">성명(영문)</th>
				<th scope="col">자격구분</th>
				<th scope="col">소속</th>
				<th scope="col">탈퇴 신청일</th>
				<th scope="col">탈퇴 완료일</th>
				<th scope="col">관리</th>
			</tr>
		</thead>
		<tbody>
		@forelse($list as $row)
			<tr data-sid="{{ $row->sid }}">
				<td>{{ $row->seq }}</td>
				<td>{{ $row->uid }}</td>
				<td>{{ $row->name_kr ?? '' }}</td>
				<td>{{ $row->name_eng ?? '' }}</td>
				<td>{{ $row->qualificationLabel() }}</td>
				<td>{{ $row->company_name ?? '' }}</td>
				<td>
					{{ empty($row->requested_at) ? '' : $row->requested_at->format('Y-m-d') }}
					@if(($row->by_admin ?? '') == 'Y')
						<br>(관리자 삭제)
					@endif
				</td>
				<td>{{ empty($row->completed_at) ? '' : $row->completed_at->format('Y-m-d') }}</td>
				<td>
					@if(empty($row->completed_at))
						<a href="javascript:void(0);" class="btn-admin btn-restore">
							<img src="/assets_admin/image/restore.png" alt="복원">
						</a>
						<a href="javascript:void(0);" class="btn-admin btn-out-del">
							<img src="/assets_admin/image/ic_del.png" alt="삭제">
						</a>
					@else
						탈퇴 완료
					@endif
				</td>
			</tr>
		@empty
			<tr>
				<td colspan="9">회원정보가 없습니다.</td>
			</tr>
		@endforelse
		</tbody>
	</table>
</div>

@section('memberScript')
	<script>
		$(document).on('click', '.btn-restore', function () {
			if (confirm('회원 정보를 복원 하시겠습니까?')) {
				callAjax(dataUrl, {
					'case': 'user-restore',
					'sid': getPK(this),
				});
			}
		});

		$(document).on('click', '.btn-out-del', function () {
			if (confirm('탈퇴 처리를 완료 하시겠습니까?')) {
				callAjax(dataUrl, {
					'case': 'user-eliminationDelete',
					'sid': getPK(this),
				});
			}
		});
	</script>
@endsection
