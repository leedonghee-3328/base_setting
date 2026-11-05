@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include('about.tab')

			@if($groups->isEmpty())
				<p>등록된 위원회가 없습니다.</p>
			@else
				<div class="sub-tab-wrap">
					<ul class="sub-tab-menu type-committee js-tab-menu">
						@foreach($groups as $group)
							<li class="{{ $loop->first ? 'on' : '' }}"><a href="javascript:;">{{ $group->name }}</a></li>
						@endforeach
					</ul>
				</div>

				@foreach($groups as $group)
					<div class="sub-tab-con js-tab-con" style="{{ $loop->first ? 'display: block;' : 'display: none;' }}">
						<div class="sub-tit-wrap">
							<h4 class="sub-contit">{{ $group->name }}</h4>
						</div>
						<div class="table-wrap">
							<table class="cst-table">
								<caption class="hide">{{ $group->name }}</caption>
								<colgroup>
									<col style="width: 26%;">
									<col style="width: 37%;">
									<col style="width: 37%;">
								</colgroup>
								<thead>
									<tr>
										<th scope="col">직책</th>
										<th scope="col">이름</th>
										<th scope="col">소속</th>
									</tr>
								</thead>
								<tbody>
									@forelse($group->members as $member)
										<tr>
											<th class="bg-gray">{{ $member->position }}</th>
											<td>{{ $member->name_kr }}</td>
											<td>{{ $member->company }}</td>
										</tr>
									@empty
										<tr>
											<td colspan="3">등록된 명단이 없습니다.</td>
										</tr>
									@endforelse
								</tbody>
							</table>
						</div>
						@if($group->space_yn == 'Y')
							<div class="btn-wrap" style="margin-top: 20px;">
								<a href="{{ route('board', ['code' => 'committee-notice']) }}" class="btn btn-small color-type2">공지사항</a>
								<a href="{{ route('board', ['code' => 'committee-minutes']) }}" class="btn btn-small color-type2">회의록</a>
								<a href="{{ route('board', ['code' => 'committee-archive']) }}" class="btn btn-small color-type2">자료실</a>
							</div>
						@endif
					</div>
				@endforeach
			@endif
		</div>
	</article>
@endsection
