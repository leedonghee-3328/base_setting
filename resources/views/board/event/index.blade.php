@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/event.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="ev-wrap type2">
				<div class="ev-contop js-scroll-fixed">
					<a href="{{ route('board', ['code' => $code, 'year' => $year - 2, 'month' => $month]) }}" class="btn btn-ev-arrow btn-ev-first"><span class="hide">처음</span></a>
					<a href="{{ route('board', ['code' => $code, 'year' => $year - 1, 'month' => $month]) }}" class="btn btn-ev-arrow btn-ev-prev"><span class="hide">이전</span></a>
					<div class="ev-year">
						@for($i = $minYear; $i <= $maxYear; $i++)
							<a href="{{ route('board', ['code' => $code, 'year' => $i, 'month' => $month]) }}" class="{{ $year == $i ? 'active' : '' }}"><span>{{ $i }}년</span></a>
						@endfor
					</div>
					<a href="{{ route('board', ['code' => $code, 'year' => $year + 1, 'month' => $month]) }}" class="btn btn-ev-arrow btn-ev-next"><span class="hide">다음</span></a>
					<a href="{{ route('board', ['code' => $code, 'year' => $year + 2, 'month' => $month]) }}" class="btn btn-ev-arrow btn-ev-last"><span class="hide">마지막</span></a>
				</div>
				<div class="ev-btn-wrap">
					<div>
						<select name="month" id="event-month" class="form-item">
							<option value="">전체</option>
							@for($i = 1; $i <= 12; $i++)
								<option value="{{ $i }}" {{ (int) $month == $i ? 'selected' : '' }}>{{ $i }}월</option>
							@endfor
						</select>
						<div class="btn-wrap">
							<span class="btn-google-cal"><img src="{{ asset('assets/image/sub/ic_google_cal.png') }}" alt="Google Calendar"></span>
							<span class="help-text ml-10">아이콘을 클릭하시면 구글 캘린더에 일정이 추가 됩니다.</span>
						</div>
					</div>
					@if(isAdmin())
						<a href="{{ route('board.upsert', ['code' => $code]) }}" class="btn btn-type1 btn-ev-write color-type7">행사 등록</a>
					@endif
				</div>

				<ul class="ev-list">
					@forelse($list as $row)
						<li data-sid="{{ $row->sid }}">
							<div class="month">{{ $row->eventMonth }}</div>
							<div class="date">{{ $row->eventDate }}</div>
							<div class="ev-list-con">
								<div class="ev-con-wrap">
									<div class="ev-con text-left">
										<p class="tit">{{ $row->subject }}</p>
										@if(!empty($row->place))
											<p class="place">{{ $row->place }}</p>
										@endif
									</div>
									<div class="btn-wrap">
										@if($row->gcalUrl != '')
											<a href="{{ $row->gcalUrl }}" class="btn-google-cal" target="_blank" rel="noopener"><img src="{{ asset('assets/image/sub/ic_google_cal.png') }}" alt="Google Calendar"></a>
										@endif
										<a href="{{ route('board.view', ['code' => $code, 'sid' => $row->sid]) }}" class="btn btn-ev-more">자세히 보기</a>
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
	<script>
		$(document).on('change', '#event-month', function () {
			const month = $(this).val();
			const url = '{{ route('board', ['code' => $code, 'year' => $year]) }}' + (month == '' ? '' : '&month=' + month);
			location.href = url;
		});
	</script>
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
