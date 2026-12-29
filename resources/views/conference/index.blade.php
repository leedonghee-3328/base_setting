@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include('layouts.include.sub-tit-wrap')

			<div class="conf-list-wrap">
				<table class="conf-list">
					<caption class="hide">학술대회 목록</caption>
					<thead>
						<tr>
							<th scope="col">행사명</th>
							<th scope="col">행사일시</th>
							<th scope="col">장소</th>
						</tr>
					</thead>
					<tbody>
						@forelse($list as $row)
							<tr>
								<td class="text-left">
									<a href="{{ route('event.intro', ['code' => $row->code]) }}">{{ $row->name }}</a>
								</td>
								<td>
									{{ optional($row->event_start)->format('Y-m-d') }}
									@if($row->event_start || $row->event_end)
										~
									@endif
									{{ optional($row->event_end)->format('Y-m-d') }}
								</td>
								<td>{{ $row->place }}</td>
							</tr>
						@empty
							<tr>
								<td colspan="3">등록된 학술대회가 없습니다.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</article>
@endsection
