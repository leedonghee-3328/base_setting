@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_notice.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/editor.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-notice-type1">
				<div class="board-view">
					<div class="view-contop">
						<h4 class="view-tit">{{ $board->subject ?? '' }}</h4>
						<div class="view-info text-right">
							<span><strong>Hits : </strong>{{ number_format($board->ref ?? 0) }}</span>
							<span><strong>Date : </strong>{{ $board->created_at->format('Y-m-d') }}</span>
							@if($boardConfig['use']['link'] && !empty($board->link_url))
								<span class="view-link"><a href="{{ $board->link_url }}" target="_blank" rel="noopener">{{ $board->link_url }}</a></span>
							@endif
						</div>
					</div>

					<div class="view-contents editor-contents">
						@if($boardConfig['use']['contents'] && !empty($board->contents))
							{!! $board->contents !!}
						@endif
					</div>

					@if($boardConfig['use']['plupload'] && $board->files_count > 0)
						<div class="view-attach">
							<div class="view-attach-con">
								<div class="con">
									@foreach($board->files as $file)
										<a href="{{ $file->downloadUrl() }}" target="_blank">{{ $file->filename }} (다운로드 {{ number_format($file->download ?? 0) }}회)</a>
									@endforeach
								</div>
							</div>
						</div>
					@endif

					<div class="btn-wrap text-right">
						<a href="{{ route('board', ['code' => $code]) }}" class="btn btn-board btn-list">목록</a>
						@if(isAdmin())
							<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $board->sid]) }}" class="btn btn-board btn-modify">수정</a>
							<a href="javascript:;" class="btn btn-board btn-delete">삭제</a>
						@endif
					</div>

					<div class="view-move type2">
						<div class="view-move-con view-prev">
							<strong class="tit">이전</strong>
							<div class="con">
								@if(!empty($prev))
									<a href="{{ route('board.view', ['code' => $code, 'sid' => $prev->sid]) }}" class="ellipsis">{{ $prev->subject }}</a>
								@else
									이전 글이 없습니다.
								@endif
							</div>
						</div>
						<div class="view-move-con view-next">
							<strong class="tit">다음</strong>
							<div class="con">
								@if(!empty($next))
									<a href="{{ route('board.view', ['code' => $code, 'sid' => $next->sid]) }}" class="ellipsis">{{ $next->subject }}</a>
								@else
									다음 글이 없습니다.
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	@include('board.default-script')
	@if(isAdmin())
		<script>
			$(document).on('click', '.btn-delete', function () {
				if (confirm('삭제 하시겠습니까?')) {
					callAjax(dataUrl, { case: 'board-delete', sid: {{ $board->sid }} });
				}
			});
		</script>
	@endif
@endsection
