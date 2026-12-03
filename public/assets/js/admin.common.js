$(function () {
	btnTop();
	adminGnb();

	$(window).scroll(function () {
		if ($(this).scrollTop() > 200) {
			$('.js-btn-top').addClass('on');
		} else {
			$('.js-btn-top').removeClass('on');
		}
	});
});

function adminGnb() {
	$('.js-gnb > li').on('mouseenter', function () {
		$('.gnb-wrap').addClass('on');
	});
	$('.js-gnb').on('mouseleave', function () {
		$('.gnb-wrap').removeClass('on');
	});
}

function btnTop() {
	$('.js-btn-top').on('click', function () {
		$('html, body').stop().animate({ scrollTop: 0 }, 400);
		return false;
	});
}
