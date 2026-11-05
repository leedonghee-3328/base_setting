@extends('admin.layouts.admin-layout')

@section('contents')
	<div class="sub-contents">
		@include('admin.layouts.include.sub-tit')

		<div class="list-contop text-right cf">
			<span class="cnt full-left">@include('admin.layouts.include.li_page', ['pageSizes' => $pollConfig['page_size']])</span>
			<a href="{{ route('poll.excel') }}" class="btn btn-small btn-type1 color-type19">엑셀 백업</a>
		</div>

		<div class="table-wrap" style="margin-top: 10px;">
			<table class="cst-table list-table">
				<caption class="hide">설문조사 목록</caption>
				<thead>
					<tr>
						<th scope="col">No</th>
						@foreach($pollConfig['list'] as $label)
							<th scope="col">{{ $label }}</th>
						@endforeach
					</tr>
				</thead>
				<tbody>
					@forelse($list as $row)
						<tr>
							<td>{{ $row->seq }}</td>
							<td>
								<a href="{{ route('poll.view', ['sid' => $row->sid]) }}" class="call-popup" data-name="poll-view" data-width="760" data-height="800">{{ $row->hos_name }}</a>
							</td>
							<td>{{ $row->info01 }}</td>
							<td>{{ $row->info02 }}</td>
							<td>{{ $row->info03 }}</td>
							<td>{{ $row->info04 }}</td>
							<td>{{ $row->info05 }}</td>
							<td>{{ $row->info06 }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="8">등록된 설문조사가 없습니다.</td>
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
		$(document).on('change', '#li_page', function () {
			const params = new URLSearchParams(window.location.search);
			params.set('li_page', $(this).val());
			params.delete('page');
			location.href = '{{ route('poll') }}?' + params.toString();
		});
	</script>
@endsection
