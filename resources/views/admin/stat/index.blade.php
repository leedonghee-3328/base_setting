@extends('admin.layouts.admin-layout')

@section('addStyle')
@endsection

@section('contents')
	@include('admin.layouts.include.sub-tit')
	<div class="sub-contents">
		<div class="text-right">
			<a href="{{ route('stat.referer') }}" class="btn btn-small btn-type1 color-type20">
				접속 경로
			</a>
		</div>
		<div class="table-wrap" style="display: flex; margin-top: 10px;">
			<table class="cst-table list-table" style="margin: 15px;">
				<caption class="hide">목록</caption>
				<colgroup>
					<col style="width: 16%">
					<col style="width: 21%">
					<col style="width: 21%">
					<col style="width: 21%">
					<col style="width: 21%">
				</colgroup>
				<thead>
					<tr>
						<th scope="col">
							<select id="yearSelect" style="width: 99%; text-align: center;">
								@foreach($years as $item)
									<option value="{{ $item }}" @selected($item == $year)>{{ $item }}</option>
								@endforeach
							</select>
						</th>
						<th scope="col">접속자</th>
						<th scope="col">(누적)</th>
						<th scope="col">페이지뷰</th>
						<th scope="col">(누적)</th>
					</tr>
				</thead>
				<tbody>
				@foreach($monthRows as $row)
					<tr>
						<th>{{ $row['label'] }}</th>
						<td>{{ $row['hit'] }}</td>
						<td>{{ $row['hitTotal'] }}</td>
						<td>{{ $row['page'] }}</td>
						<td>{{ $row['pageTotal'] }}</td>
					</tr>
				@endforeach
				</tbody>
			</table>
			<table class="cst-table list-table" style="margin: 15px;">
				<caption class="hide">목록</caption>
				<colgroup>
					<col style="width: 15%">
					<col style="width: 15%">
					<col style="width: 17%">
					<col style="width: 17%">
					<col style="width: 17%">
					<col style="width: 17%">
				</colgroup>
				<thead>
					<tr>
						<th scope="col" colspan="2">
							<select id="monthSelect" style="width: 100%; text-align: center;">
								@foreach($statConfig['month'] as $key => $val)
									<option value="{{ $key }}" @selected($key == $month)>{{ $val }}</option>
								@endforeach
							</select>
						</th>
						<th scope="col">접속자</th>
						<th scope="col">(누적)</th>
						<th scope="col">페이지뷰</th>
						<th scope="col">(누적)</th>
					</tr>
				</thead>
				<tbody>
				@foreach($dayRows as $row)
					<tr>
						<th>{{ $row['day'] }}</th>
						<th>{{ $row['yoil'] }}</th>
						<td>{{ $row['hit'] }}</td>
						<td>{{ $row['hitTotal'] }}</td>
						<td>{{ $row['page'] }}</td>
						<td>{{ $row['pageTotal'] }}</td>
					</tr>
				@endforeach
				</tbody>
			</table>
			<table class="cst-table list-table" style="margin: 15px;">
				<caption class="hide">목록</caption>
				<colgroup>
					<col style="width: 15%">
					<col style="width: 15%">
					<col style="width: 17%">
					<col>
				</colgroup>
				<thead>
					<tr>
						<th class="scope" colspan="2">
							<select id="daySelect" style="width: 99%; text-align: center;">
								@foreach($dayRows as $row)
									<option value="{{ $row['day'] }}" @selected($row['day'] == $day)>{{ $row['day'] }}({{ $row['yoil'] }})</option>
								@endforeach
							</select>
						</th>
						<th class="scope">접속자</th>
						<th class="scope">그래프</th>
					</tr>
				</thead>
				<tbody>
				@foreach($hourRows as $row)
					<tr>
						@if($row['period'])
							<th rowspan="12">{{ $row['period'] }}</th>
						@endif

						<th style="border-left:1px solid #dcdcdc !important;">{{ $row['hour'] }}</th>
						<td>
							@if($row['count'] != '')
								{{ $row['count'] }}
								<span style="color:#c0c0c0;font-family:arial;font-size:10px;">({{ $row['percent'] }}%)</span>
							@endif
						</td>
						<td>
							<div style="width: {{ $row['width'] }}%;height:10px;background:#194165;margin:0 3px 0 0;float:left;vertical-align:middle;"></div>
						</td>
					</tr>
				@endforeach
				</tbody>
			</table>
		</div>
	</div>
@endsection

@section('addScript')
	<script>
		const statUrl = '{{ route('stat') }}';
		const statMonthUrl = '{{ route('stat', ['year' => $year]) }}';
		const statDayUrl = '{{ route('stat', ['year' => $year, 'month' => $month]) }}';

		$(document).on('change', '#yearSelect', function() {
			location.replace(statUrl + '?year=' + $(this).val());
		});

		$(document).on('change', '#monthSelect', function() {
			location.replace(statMonthUrl + '&month=' + $(this).val());
		});

		$(document).on('change', '#daySelect', function() {
			location.replace(statDayUrl + '&day=' + $(this).val());
		});
	</script>
@endsection
