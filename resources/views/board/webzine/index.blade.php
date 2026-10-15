@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_brochure.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-brochure-type2">
				<ul class="brochure-list">
					@forelse($list as $row)
						<li class="ef02 {{ empty($row->thumbnail_realfile) ? 'no-thumb' : '' }}" data-sid="{{ $row->sid }}">
							<div class="list-con">
								<div class="img-wrap">
									<img src="{{ $row->thumbUrl }}" alt="">
								</div>
								<div class="text-wrap">
									<a href="{{ $row->openUrl }}" @if(!empty($row->link_url)) target="_blank" rel="noopener" @endif title="View more"><span class="hide">웹진 바로가기</span></a>
								</div>
								@if(isAdmin())
									<div class="bbs-admin">
										<select name="hide" class="form-item">
											@foreach($boardConfig['options']['hide'] as $key => $val)
												<option value="{{ $key }}" {{ $key == $row->hide ? 'selected' : '' }}>{{ $val }}</option>
											@endforeach
										</select>
										<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $row->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
										<a href="javascript:;" class="btn btn-delete"><span class="hide">삭제</span></a>
									</div>
								@endif
							</div>
							<div class="btn-wrap">
								<div class="list-tit">
									<span>{{ $row->subject }}</span><span>{{ $row->yearText }}</span>
								</div>
								@if(isAdmin())
									<div class="view-count">View {{ number_format($row->ref ?? 0) }}</div>
								@endif
							</div>
						</li>
					@empty
						<li class="no-data">등록된 웹진이 없습니다.</li>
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
	<script>
		$(document).on('click', '.brochure-list .text-wrap > a', function (e) {
			if ($(this).attr('href') == 'javascript:;') {
				e.preventDefault();
				alert('준비중입니다.');
			}
		});
		$(document).on('click', '.brochure-list > li[data-sid] .list-tit', function () {
			var $link = $(this).closest('li').find('.text-wrap > a');
			if ($link.attr('href') == 'javascript:;') {
				alert('준비중입니다.');
				return;
			}
			window.open($link.attr('href'), '_blank', 'noopener');
		});
	</script>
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
