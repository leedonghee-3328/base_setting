@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/event.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/editor.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="ev-wrap type2">
				<div class="ev-view-wrap">
					<div class="ev-view-contop">
						<h3 class="ev-view-tit">{{ $board->subject ?? '' }}</h3>
						<div class="ev-view-info">
							<ul>
								@if($board->eventViewDate != '')
									<li>일자 : {{ $board->eventViewDate }}</li>
								@endif
								@if(!empty($board->place))
									<li>장소 : {{ $board->place }}</li>
								@endif
							</ul>
							@if(!empty($board->link_url))
								<p class="text-right">
									Homepage : <a href="{{ $board->link_url }}" target="_blank" rel="noopener">{{ $board->link_url }}</a>
								</p>
							@endif
						</div>
					</div>
					<div class="ev-view-contents editor-contents">
						{!! $board->contents !!}
					</div>
					@if($board->files_count > 0)
						<div class="ev-view-attach">
							<div class="view-attach-con">
								<div class="tit">첨부파일</div>
								<div class="con">
									@foreach($board->files as $file)
										<a href="{{ $file->downloadUrl() }}" target="_blank">{{ $file->filename }} <img src="{{ asset('assets/image/sub/ic_ev_file.png') }}" alt=""></a>
									@endforeach
								</div>
							</div>
						</div>
					@endif
					<div class="btn-wrap text-right">
						<a href="{{ route('board', ['code' => $code]) }}" class="btn btn-type1 btn-list full-left">목록</a>
						@if(isAdmin())
							<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $board->sid]) }}" class="btn btn-type1 btn-modify">수정</a>
							<a href="javascript:;" class="btn btn-type1 btn-delete">삭제</a>
						@endif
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
				if (confirm('게시글을 삭제 하시겠습니까?')) {
					callAjax(dataUrl, { case: 'board-delete', sid: {{ $board->sid }} });
				}
			});
		</script>
	@endif
@endsection
