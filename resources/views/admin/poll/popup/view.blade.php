@extends('admin.layouts.popup-layout')

@section('addStyle')
	<style>
		.poll-group { margin-top: 18px; }
		.poll-group h4 { margin: 0 0 8px; font-size: 15px; }
	</style>
@endsection

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">{{ $poll->hos_name }}</h3>
	</div>

	<p class="text-left">등록일시 {{ $poll->signedAt() }}</p>

	@foreach($pollConfig['groups'] as $group)
		<div class="poll-group">
			<h4>{{ $group['title'] }}</h4>
			<div class="table-wrap">
				<table class="cst-table">
					<caption class="hide">{{ $group['title'] }}</caption>
					<colgroup>
						<col style="width: 46%;">
						<col style="width: 54%;">
					</colgroup>
					<tbody>
						@foreach($group['columns'] as $column => $label)
							<tr>
								<th scope="row">{{ $label }}</th>
								<td class="text-left">{{ $poll->{$column} }}</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	@endforeach

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<a href="javascript:window.close();" class="btn btn-type1 color-type3">닫기</a>
	</div>
@endsection
