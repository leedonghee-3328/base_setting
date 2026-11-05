@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_accordion.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/editor.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="bg-box type-faq">
				<div class="icon"><img src="/assets/image/sub/ic_faq.png" alt=""></div>
				<div class="desc">
					<strong>현재 FAQ 기술된 내용 이외에 대해서 궁금한 점이 있으신 분은 관리자에게 연락 바랍니다.</strong>
					E-mail : <a href="mailto:webmaster@audiosoc.or.kr">webmaster@audiosoc.or.kr</a>
				</div>
			</div>

			<div class="sub-tab-wrap mb-20">
				<ul class="sub-tab-menu n4">
					@foreach($boardConfig['category']['item'] as $key => $name)
						<li class="{{ (string) request()->category == (string) $key ? 'on' : '' }}">
							<a href="{{ route('board', ['code' => $code, 'category' => $key]) }}">{{ $name }}</a>
						</li>
					@endforeach
				</ul>
			</div>

			<div id="board" class="board-wrap board-accordion-type1 type-faq">
				<ul class="acco-list js-acco-list">
					@forelse($list as $row)
						<li data-sid="{{ $row->sid }}">
							<div class="acco-tit">
								<a href="javascript:;">{{ $row->subject }}</a>
							</div>
							<div class="acco-con">
								@if(!empty($row->contents))
									<div class="view-contents editor-contents">
										{!! $row->contents !!}
									</div>
								@endif

								@if($row->files_count > 0)
									<div class="view-attach">
										<div class="view-attach-con">
											<strong class="tit">첨부파일</strong>
											<div class="con">
												@foreach($row->files as $file)
													<a href="{{ $file->downloadUrl() }}" target="_blank">{{ $file->filename }} (다운로드 : {{ number_format($file->download ?? 0) }}회)</a>
												@endforeach
											</div>
										</div>
									</div>
								@endif

								@if(isAdmin())
									<div class="bbs-admin">
										<select name="hide" class="form-item">
											@foreach($boardConfig['options']['hide'] as $key => $val)
												<option value="{{ $key }}" {{ $key == $row->hide ? 'selected' : '' }}>{{ $val }}</option>
											@endforeach
										</select>
										<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $row->sid, 'category' => $row->category]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
										<a href="javascript:;" class="btn btn-delete"><span class="hide">삭제</span></a>
									</div>
								@endif
							</div>
						</li>
					@empty
						<li class="no-data">등록된 게시글이 없습니다.</li>
					@endforelse
				</ul>

				@if(isAdmin())
					<div class="btn-wrap text-right">
						<a href="{{ route('board.upsert', ['code' => $code, 'category' => request()->category]) }}" class="btn btn-board btn-write">등록</a>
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
		$(document).on('click', '.js-acco-list .acco-tit', function (e) {
			e.preventDefault();
			$(this).next('.acco-con').stop().slideToggle();
			$(this).parent('li').toggleClass('on');
		});
	</script>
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
				if (confirm('삭제하시겠습니까?')) {
					callAjax(dataUrl, {
						case: 'board-delete',
						sid: getPK(this),
					});
				}
			});
		</script>
	@endif
@endsection
