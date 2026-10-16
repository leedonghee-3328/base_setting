@if($list->isNotEmpty())
	<div class="popup-wrap type3" id="site-board-popup" style="display: block;">
		@if($list->count() > 1)
			<div class="popup-rolling-wrap js-popup-rolling inner-layer {{ $list->count() >= 3 ? 'n3' : '' }}">
				@foreach($list as $board)
					@include('common.board.popup.contents', ['board' => $board, 'popup' => $board->popups, 'rolling' => true])
				@endforeach
			</div>
		@else
			@php $board = $list->first(); @endphp
			@include('common.board.popup.contents', ['board' => $board, 'popup' => $board->popups, 'rolling' => false])
		@endif
	</div>
	<script>
		function popupRolling() {
			var $rolling = $('.js-popup-rolling');
			var count = $rolling.find('.popup-contents').length;

			if (count < 2) {
				return;
			}

			$rolling.slick({
				dots: false,
				arrows: true,
				autoplay: true,
				autoplaySpeed: 3000,
				speed: 1000,
				infinite: false,
				adaptiveHeight: true,
				slidesToShow: 3,
				responsive: [
					{
						breakpoint: 9999,
						settings: count > 3 ? '' : 'unslick',
					},
					{
						breakpoint: 1024,
						settings: { slidesToShow: 2 },
					},
					{
						breakpoint: 768,
						settings: { slidesToShow: 1 },
					},
				],
			});
		}

		function setCookie24(name, value, expiredays) {
			var today = new Date();
			today.setDate(today.getDate() + expiredays);
			document.cookie = name + '=' + escape(value) + '; path=/; expires=' + today.toGMTString() + ';';
		}

		function closeBoardPopup(el) {
			var $box = $(el).closest('.popup-contents');
			var $wrap = $(el).closest('.popup-wrap');
			var $rolling = $box.closest('.js-popup-rolling');

			if ($rolling.length && $rolling.hasClass('slick-initialized')) {
				var idx = $box.closest('.slick-slide').not('.slick-cloned').data('slick-index');
				if (idx === undefined) {
					idx = $box.index();
				}
				$rolling.slick('slickRemove', idx);
				if ($rolling.find('.popup-contents').length < 1) {
					$wrap.remove();
				}
				return;
			}

			$box.remove();
			if ($wrap.find('.popup-contents').length < 1) {
				$wrap.remove();
			}
		}

		$(function () {
			popupRolling();

			$(document).on('click', '#site-board-popup .btn-pop-close, #site-board-popup .full-right', function () {
				closeBoardPopup(this);
			});

			$(document).on('click', '#site-board-popup .btn-pop-today-close', function () {
				var id = $(this).closest('.popup-contents').attr('id');
				if (id) {
					setCookie24(id, 'done', 1);
				}
				closeBoardPopup(this);
			});
		});
	</script>
@endif
