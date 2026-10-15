@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_gallery.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-gallery-type1">
				<ul class="gall-list">
					@forelse($list as $row)
						<li data-sid="{{ $row->sid }}">
							<a href="{{ route('board.view', ['code' => $code, 'sid' => $row->sid]) }}">
								<div class="gall-img">
									<img src="{{ $row->thumbUrl }}" alt="{{ $row->subject }}">
								</div>
								<div class="gall-text">
									<span class="gall-tit ellipsis2">{{ $row->subject }}</span>
									<div class="gall-con">
										<span class="gall-date">{{ $row->created_at->format('Y-m-d') }}</span>
										<span class="gall-hit">View {{ number_format($row->ref ?? 0) }}</span>
									</div>
								</div>
							</a>
							@if(isAdmin())
								<div class="bbs-admin">
									@if(isAdmin())
										<select name="hide" class="form-item">
											@foreach($boardConfig['options']['hide'] as $key => $val)
												<option value="{{ $key }}" {{ $key == $row->hide ? 'selected' : '' }}>{{ $val }}</option>
											@endforeach
										</select>
									@endif
									<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $row->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
									<a href="javascript:;" class="btn btn-delete"><span class="hide">삭제</span></a>
								</div>
							@endif
						</li>
					@empty
						<li class="no-data">등록된 게시글이 없습니다.</li>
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
				callAjax(dataUrl, { case: 'db-change', sid: getPK(this), column: 'hide', value: $(this).val() });
			});
			$(document).on('click', '.btn-delete', function () {
				if (confirm('삭제 하시겠습니까?')) {
					callAjax(dataUrl, { case: 'board-delete', sid: getPK(this) });
				}
			});
		</script>
	@endif
@endsection
