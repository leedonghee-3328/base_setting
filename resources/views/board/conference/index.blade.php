@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/event.css') }}">
	<style>
		.ev-wrap.type2 .ev-btn-wrap.ev-btn-right { justify-content: flex-end; }
	</style>
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="ev-wrap type2">
				<div class="sch-wrap type-hospital mt-0">
					<form action="{{ route('board', ['code' => $code]) }}" method="get">
						<fieldset>
							<legend class="hide">검색</legend>
							<div class="form-group">
								<select name="search" class="form-item sch-cate">
									@foreach($boardConfig['search'] as $key => $val)
										<option value="{{ $key }}" {{ (request()->search ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
									@endforeach
								</select>
								<input type="text" name="keyword" class="form-item sch-key" value="{{ request()->keyword ?? '' }}">
								<button type="submit" class="btn btn-sch">검색</button>
								<a href="{{ route('board', ['code' => $code]) }}" class="btn btn-refresh"><i class="fa-solid fa-rotate-right"></i></a>
							</div>
						</fieldset>
					</form>
				</div>

				@if(isAdmin())
					<div class="ev-btn-wrap ev-btn-right">
						<a href="{{ route('board.upsert', ['code' => $code]) }}" class="btn btn-type1 btn-ev-write color-type7">행사 등록</a>
					</div>
				@endif

				<ul class="ev-list">
					@forelse($list as $row)
						<li data-sid="{{ $row->sid }}">
							<div class="cate">
								<span class="btn-ev ev-cate01">{{ $row->listYear }}</span>
							</div>
							<div class="ev-list-con">
								<div class="ev-con-wrap">
									<a href="{{ route('board.view', ['code' => $code, 'sid' => $row->sid]) }}" class="ev-con text-left">
										<p class="tit">{{ $row->subject }}@if($row->listPeriod != '') | {{ $row->listPeriod }}@endif</p>
										@if(!empty($row->place))
											<p class="place">{{ $row->place }}</p>
										@endif
									</a>
									<div class="btn-wrap">
										<a href="{{ $row->homeUrl }}" class="btn btn-ev-more" @if(!empty($row->link_url)) target="_blank" rel="noopener" @endif>홈페이지 바로가기</a>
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
								</div>
							</div>
						</li>
					@empty
						<li class="no-data">등록된 일정이 없습니다.</li>
					@endforelse
				</ul>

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
				if (confirm('게시글을 삭제 하시겠습니까?')) {
					callAjax(dataUrl, { case: 'board-delete', sid: getPK(this) });
				}
			});
		</script>
	@endif
@endsection
