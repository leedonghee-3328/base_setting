@extends('layouts.web-layout')

@section('addStyle')
	<link rel="stylesheet" href="{{ asset('assets/css/board_gallery.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/editor.css') }}">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div id="board" class="board-wrap board-gallery-type1">
				<div class="board-view">
					<div class="view-contop">
						<h4 class="view-tit">{{ $board->subject }}</h4>
						<div class="view-info text-right">
							<span>{{ $board->created_at->format('Y.m.d') }}</span>
							<span>조회수 : {{ number_format($board->ref ?? 0) }}</span>
						</div>
					</div>
					<div class="gall-view-wrap">
						<img src="{{ $images[0]['src'] }}" alt="" id="big-img">
						<a href="{{ $images[0]['down'] }}" class="btn-img-down" title="사진 다운로드" id="big-down" @if($images[0]['down'] != '') download @endif><img src="{{ asset('assets/image/board/gallery/ic_gall_down.png') }}" alt=""></a>
					</div>
					<div class="gall-rolling-wrap">
						<div class="gall-cnt-wrap">
							<strong class="current">1</strong>
							<span class="total">{{ count(array_chunk($images, 10)) }}</span>
						</div>
						<button type="button" class="btn-gall btn-gall-prev"><span class="hide">이전</span></button>
						<button type="button" class="btn-gall btn-gall-next"><span class="hide">다음</span></button>
						<div class="gall-view-rolling">
							<div class="js-view-rolling">
								@foreach(array_chunk($images, 10) as $slide)
									<div class="gall-view-con">
										@foreach($slide as $image)
											<a href="{{ $image['src'] }}" data-down="{{ $image['down'] }}"><img src="{{ $image['src'] }}" alt=""></a>
										@endforeach
									</div>
								@endforeach
							</div>
						</div>
					</div>
					<div class="view-contents editor-contents">{!! $board->contents !!}</div>
					<div class="btn-wrap text-right">
						<a href="{{ route('board', ['code' => $code]) }}" class="btn btn-board btn-list">목록</a>
						@if(isAdmin())
							<a href="{{ route('board.upsert', ['code' => $code, 'sid' => $board->sid]) }}" class="btn btn-board btn-modify">수정</a>
							<a href="javascript:;" class="btn btn-board btn-delete">삭제</a>
						@endif
					</div>
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	@include('board.default-script')
	<script>
		$(function () {
			if (!$('.js-view-rolling').length) {
				return;
			}
			$('.js-view-rolling').on('init reInit afterChange', function (event, slick, currentSlide) {
				var i = (currentSlide ? currentSlide : 0) + 1;
				$('.gall-cnt-wrap .total').text(slick.slideCount);
				$('.gall-cnt-wrap .current').text(i);
			});
			$('.js-view-rolling').not('.slick-initialized').slick({
				arrows: true,
				prevArrow: $('.btn-gall-prev'),
				nextArrow: $('.btn-gall-next'),
				dots: false,
				autoplay: false,
				autoplaySpeed: 3000,
				speed: 1000,
				infinite: false,
				slidesToShow: 1,
				slidesToScroll: 1,
			});
			$(document).on('click', '.js-view-rolling .gall-view-con > a', function (e) {
				e.preventDefault();
				var imgLink = $(this).children('img').attr('src');
				$('#big-img').attr('src', imgLink);
				$('#big-down').attr('href', $(this).data('down') || imgLink);
			});
		});
	</script>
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
