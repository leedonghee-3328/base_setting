@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_notice.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-notice-type1">
				<div class="sch-wrap text-center">
					<form action="{{ route('search') }}" method="get">
						<fieldset>
							<legend class="hide">검색</legend>
							<div class="form-group">
								<input type="text" name="keyword" value="{{ $keyword }}" class="form-item sch-key" placeholder="검색어를 입력하세요.">
								<button type="submit" class="btn btn-sch">검색</button>
							</div>
						</fieldset>
					</form>
				</div>

				<div class="total-count mb-5">
					검색결과 <strong class="text-red">{{ number_format($list->total()) }}</strong> 건
				</div>
				<ul class="board-list">
					@forelse($list as $row)
						<li>
							<div class="bbs-col-wide n-bar type-total-result">
								<span class="depth1">{{ $row->depth1 }}</span>
								@if($row->depth2 != '')
									<span class="icon ml-10 mr-10"><i class="fa-solid fa-angle-right"></i></span>
									<span class="depth2">{{ $row->depth2 }}</span>
								@endif
							</div>
							<div class="bbs-tit n-bar">
								<a href="{{ $row->resultUrl }}" class="ellipsis">{!! $row->subjectHtml !!}</a>
							</div>
						</li>
					@empty
						<li class="no-data text-center">
							<img src="{{ asset('assets/image/sub/img_nodata.png') }}" alt=""> <br>
							<p class="mt-10">일치하는 검색 결과가 없습니다.</p>
						</li>
					@endforelse
				</ul>

				{{ $list->links('pagination::custom') }}
			</div>
		</div>
	</article>
@endsection
