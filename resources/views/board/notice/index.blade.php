@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_notice.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-notice-type1">
				<ul class="board-list">
					<li class="list-head">
						<div class="bbs-no bbs-col-xs n-bar">번호</div>
						@if($showCategory)
							<div class="bbs-cate bbs-col-m n-bar">{{ $boardConfig['category']['name'] }}</div>
						@endif
						<div class="bbs-tit n-bar">제목</div>
						<div class="bbs-file bbs-col-xs">파일</div>
						<div class="bbs-cate bbs-col-s n-bar">조회수</div>
						<div class="bbs-date bbs-col-m">작성일</div>
						@if(isAdmin())
							<div class="bbs-show bbs-col-s">공개여부</div>
							<div class="bbs-admin bbs-col-s">관리</div>
						@endif
					</li>

					@foreach($notice_list ?? [] as $row)
						<li class="active" data-sid="{{ $row->sid }}">
							<div class="bbs-no bbs-col-xs n-bar">
								<img src="{{ asset('assets/image/board/notice/ic_notice.png') }}" alt="공지" class="ic-notice">
							</div>
							@if($showCategory)
								<div class="bbs-cate bbs-col-m n-bar">{{ $boardConfig['category']['item'][$row->category] ?? '' }}</div>
							@endif
							<div class="bbs-tit n-bar">
								<a href="{{ route('board.view', ['code' => $code, 'sid' => $row->sid]) }}" class="ellipsis">{{ $row->subject }}</a>
								{!! $row->isNew() !!}
							</div>
							<div class="bbs-file bbs-col-xs">
								@if($row->files_count > 0)
									<img src="{{ asset('assets/image/board/notice/ic_attach_file.png') }}" alt="">
								@endif
							</div>
							<div class="bbs-hit bbs-col-s n-bar">{{ number_format($row->ref ?? 0) }}</div>
							<div class="bbs-date bbs-col-m">{{ $row->created_at->format('Y-m-d') }}</div>
							@if(isAdmin())
								<div class="bbs-show bbs-col-s">
									<select name="hide" class="form-item">
										@foreach($boardConfig['options']['hide'] as $key => $val)
											<option value="{{ $key }}" {{ $key == $row->hide ? 'selected' : '' }}>{{ $val }}</option>
										@endforeach
									</select>
								</div>
								<div class="bbs-admin bbs-col-s">
									<div class="btn-admin">
										<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $row->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
										<a href="javascript:;" class="btn btn-delete"><span class="hide">삭제</span></a>
									</div>
								</div>
							@endif
						</li>
					@endforeach

					@forelse($list as $row)
						<li data-sid="{{ $row->sid }}">
							<div class="bbs-no bbs-col-xs n-bar">{{ $row->seq }}</div>
							@if($showCategory)
								<div class="bbs-cate bbs-col-m n-bar">{{ $boardConfig['category']['item'][$row->category] ?? '' }}</div>
							@endif
							<div class="bbs-tit n-bar">
								<a href="{{ route('board.view', ['code' => $code, 'sid' => $row->sid]) }}" class="ellipsis">{{ $row->subject }}</a>
								{!! $row->isNew() !!}
							</div>
							<div class="bbs-file bbs-col-xs">
								@if($row->files_count > 0)
									<img src="{{ asset('assets/image/board/notice/ic_attach_file.png') }}" alt="">
								@endif
							</div>
							<div class="bbs-hit bbs-col-s n-bar">{{ number_format($row->ref ?? 0) }}</div>
							<div class="bbs-date bbs-col-m">{{ $row->created_at->format('Y-m-d') }}</div>
							@if(isAdmin())
								<div class="bbs-show bbs-col-s">
									<select name="hide" class="form-item">
										@foreach($boardConfig['options']['hide'] as $key => $val)
											<option value="{{ $key }}" {{ $key == $row->hide ? 'selected' : '' }}>{{ $val }}</option>
										@endforeach
									</select>
								</div>
								<div class="bbs-admin bbs-col-s">
									<div class="btn-admin">
										<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $row->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
										<a href="javascript:;" class="btn btn-delete"><span class="hide">삭제</span></a>
									</div>
								</div>
							@endif
						</li>
					@empty
						@if(empty($notice_list) || count($notice_list) == 0)
							<li class="no-data text-center">등록된 게시글이 없습니다.</li>
						@endif
					@endforelse
				</ul>

				@if(isAdmin())
					<div class="btn-wrap text-right">
						<a href="{{ route('board.upsert', ['code' => $code]) }}" class="btn btn-board btn-write">등록</a>
					</div>
				@endif

				{{ $list->links('pagination::custom') }}
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	@include('board.default-script')
	@if(isAdmin())
		<script>
			$(document).on('change', 'select[name=hide]', function () {
				callAjax(dataUrl, {
					case: 'db-change',
					sid: getPK(this),
					column: 'hide',
					value: $(this).val(),
				});
			});

			$(document).on('click', '.btn-delete', function () {
				if (confirm('삭제 하시겠습니까?')) {
					callAjax(dataUrl, {
						case: 'board-delete',
						sid: getPK(this),
					});
				}
			});
		</script>
	@endif
@endsection
