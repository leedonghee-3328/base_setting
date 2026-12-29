$(function (e) {
	$width = $(window).innerWidth(),
    wWidth = windowWidth();

	$(document).ready(function (e) {
        btnTop();
        layerPopup();
        fileUpload();
        datepicker();
        imgMap();
        conHeight();
        invitedRolling();
        sponsorRolling();
        visualEffect();
        subMenu();
        tabMenu();
        allMenu();

		resEvt();
	});

	// resize
	function resEvt() {	
		if (wWidth < 769) {
			touchHelp();
		} else {
            $('.js-sub-menu-list ul').removeAttr('style');
            $('.js-sub-menu, .js-tab-menu, .js-btn-tab-menu + ul, .js-inner-tab-menu').removeAttr('style');
        }
        if (wWidth < 1025){
            if($('.js-dim').hasClass('mobile')){
				$('html, body').addClass('ovh');
                $('.js-dim').show();
                $('#gnb').css('right','0');
			}
			mGnb();
        }
        else{
            $('#gnb, .js-gnb, .js-gnb > li > ul').removeAttr('style');
            if($('.js-dim').hasClass('mobile')){
                $('.js-dim').hide();
				$('html, body').removeClass('ovh');
			}
            gnb();
        }
	}

	$(window).resize(function (e) {
		$width = $(window).innerWidth(),
		wWidth = windowWidth();
		resEvt();
	});

	$(window).scroll(function(e){
		if($(this).scrollTop() > 200){
			$('.js-btn-top').addClass('on');
		}else{
			$('.js-btn-top').removeClass('on');
		}
	});
});

function Mobile() {
  return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

function windowWidth() {
	if ($(document).innerHeight() > $(window).innerHeight()) {
		if (Mobile()) {
			return $(window).innerWidth();
		} else {
			return $(window).innerWidth() + 17;
		}
	} else {
		return $(window).innerWidth();
	}
}

function conHeight(){
    $(document).ready(function(e){
        var subConHeight = $(window).outerHeight() - $('#footer').outerHeight();
        setTimeout(function(e){
            $('.sub-contents').css('min-height',subConHeight);
        },100);
    });	
}

function gnb() {
    $('.js-gnb > li > a').off('click');
	$('.js-gnb > li').off('mouseenter').on('mouseenter',function(e){
        $('.js-header').addClass('active');
    });
    $('.js-gnb').off('mouseleave').on('mouseleave', function(e){
        $('.js-header').removeClass('active');
    });
}

function mGnb(){
	$('.js-header').removeAttr('style');
    $('.js-gnb > li').off('mouseenter');
    $('.js-gnb').off('mouseleave');
    $('.js-gnb > li > a').off().on('click',function(e){
        if($(this).next('ul').length){
            $(this).parent('li').toggleClass('on');
            $('.js-gnb > li > a').not(this).parent('li').removeClass('on');
            $(this).next('ul').stop().slideToggle();
            $('.js-gnb > li > a').not(this).next('ul').stop().slideUp();
            return false;
        }
    });
    
    $('.js-btn-menu-open').on('click',function(e){
        $('html, body').addClass('ovh');
        $('.js-dim').addClass('mobile').stop().fadeIn(100);
        $('#gnb').stop().animate({'right':0},400); 
    });
    $('.js-btn-menu-close, .js-dim').on('click',function(e){
        $('html, body').removeClass('ovh');
        $('.js-dim').removeClass('mobile').stop().fadeOut(100);
        $('#gnb').stop().animate({'right':'-100%'},400);
    });
}


function invitedRolling(){
    $('.js-invited-rolling').not('.slick-initialized').slick({
        dots: false,
        arrows: true,
        prevArrow: $('.btn-slick-prev'),
        nextArrow: $('.btn-slick-next'),
        autoplay: true,
        autoplaySpeed: 3000,
        speed: 1000,
        infinite: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        responsive: [{
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }
        ]
    });
}

function sponsorRolling(){
	if (!$('.js-sponsor-rolling').length) {
		return;
	}

	$('.js-sponsor-rolling').not('.slick-initialized').slick({
		dots: false,
		arrows: false,
		autoplay: true,
		autoplaySpeed: 0,
		speed: 5000,
		cssEase: 'linear',
		infinite: true,
		slidesToShow: 6,
		slidesToScroll: 1,
		pauseOnHover: true,
		responsive: [{
			breakpoint: 1024,
			settings: {
				slidesToShow: 4
			}
		},{
			breakpoint: 768,
			settings: {
				slidesToShow: 2
			}
		}]
	});
}

function allMenu(){
	$('.js-allmenu-open').off('click').on('click', function(e){
		$('.js-allmenu').addClass('on');
		$('html, body').addClass('ovh');
	});
	$('.js-allmenu-close').off('click').on('click', function(e){
		$('.js-allmenu').removeClass('on');
		$('html, body').removeClass('ovh');
	});
}

function btnTop(){
	$('.js-btn-top').on('click',function(e){
	  $('html, body').stop().animate({'scrollTop':0},400);
		return false;
	});
}

function touchHelp(){
	$('.scroll-x').each(function(e){
		if($(this).height() < 180){
			$(this).addClass('small');
		}
		$(this).scroll(function(e){
			$(this).removeClass('touch-help');
		});
	});
}

function fileUpload(option=null){
    $('.file-upload').each(function(e){
        $(this).parent().find('.upload-name').attr('readonly','readonly');
        $(this).on('change',function(){
            var fileName = $(this).val();
            $(this).parent().find('.upload-name').val(fileName);
        });
    });
}

function layerPopup(){
    $('.js-btn-pop-open').on('click',function(e){
        var popupTit = $(this).data('title');
        var ifrLink = $(this).parent().next().find('a').attr('href');
        $('.js-popup-wrap .popup-tit').text(popupTit);
        $('.js-popup-wrap .popup-conbox').children('iframe').attr('src',ifrLink);
        $('html, body').addClass('ovh');
        $('.js-popup-wrap').stop().fadeIn();
        return false;
    });
    $('.js-btn-pop-close').on('click',function(e){
        $('.js-popup-wrap .popup-conbox').children('iframe').attr('src','');
        $('html, body').removeClass('ovh');
        $('.js-popup-wrap').stop().fadeOut();
        $('.js-popup-view').removeClass('mobile');
        $('.js-btn-resize').removeClass('on')
        $('.js-btn-resize.pc').addClass('on');
    });
    $('.js-btn-resize').each(function(e){
        $(this).on('click',function(e){
            $(this).addClass('on').siblings().removeClass('on');
            if($(this).hasClass('pc')){
                $('.js-popup-view').removeClass('pc mobile').addClass('pc');
            }else{
                $('.js-popup-view').removeClass('pc mobile').addClass('mobile');
            }
        });
    });
}

function datepicker(){
	if($('.datepicker').length){
		$('.datepicker').datepicker({
			dateFormat : "yy-mm-dd",
			dayNamesMin : ["월", "화", "수", "목", "금", "토", "일"],
			monthNamesShort : ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"],
			showMonthAfterYear: true, 
			changeMonth : true,
			changeYear : true
		});
	}
}

function imgMap(){
    $('img[usemap]').each(function(e){
        $('img[usemap]').rwdImageMaps();
    });
}

function scrollFixed(){
	$('.js-scroll-fixed').each(function(e){
		var fixedPosition = $('.js-scroll-fixed').offset().top;
		$(window).scroll(function(e){
			if($(window).scrollTop() + fixedPosition > $(document).height()) { 
                $('.js-scroll-fixed').addClass('fixed bottom');
            }else if(fixedPosition < $(window).scrollTop()){
                $('.js-scroll-fixed').removeClass('bottom'); 
                $('.js-scroll-fixed').addClass('fixed');
            }else{
                $('.js-scroll-fixed').removeClass('fixed bottom');
            }
		});
	});
}

function tabMenu(){
    $('.js-tab-menu').each(function(e){
        var cnt = $(this).children('li').length;
        $(this).addClass('n'+cnt+'');
    });

    var btnTabMenu = $('.js-btn-tab-menu'),
        tabMenu = $('.js-tab-menu'),
        tabCon = $('.js-tab-con');

    btnTabMenu.next('ul').children('li').off('click');
    tabMenu.children('li').off().on('click',function(e){
        var cnt = $(this).index();
        $(this).addClass('on');
        $(this).siblings().removeClass('on');
        tabCon.hide().eq(cnt).stop().fadeIn();
        $('.js-img-rolling').slick('setPosition');
        //return false;
    });
}

function mTabMenu(){
    $('.js-btn-tab-menu').each(function(e){
        var activeTab = $(this).next('ul').find('li.on > a').html();
        $(this).html(activeTab);

        $(this).off().on('click',function(e){
            $(this).toggleClass('on');
            $(this).next('ul').stop().slideToggle();
            return false;
        });
        $(this).next('ul').find('li').off().on('click',function(e){
            var currentTab = $(this).html();
            var cnt = $(this).index();
            $(this).parents('.sub-tab-wrap').find('.js-btn-tab-menu').html(currentTab);

            $(this).addClass('on');
            $(this).siblings().removeClass('on');

            $(this).parent('ul').stop().slideUp();
            $('.js-btn-tab-menu').removeClass('on');
            $('.js-tab-con').hide().eq(cnt).stop().fadeIn();
        });
    });
}

function visualEffect(){
    const subvisual = document.querySelector('.js-visual') || document.querySelector('.js-sub-visual');
    if (!subvisual) {
        return;
    }

    setTimeout(function(e){
        $(subvisual).addClass('on');
    },100);

    const starCount = 20;
    const stars = [];


    for (let i = 0; i < starCount; i++) {
        const star = document.createElement('div');
        star.classList.add('star');

        const left = Math.random() * subvisual.clientWidth;
        const top = Math.random() * subvisual.clientHeight;

        star.style.position = 'absolute';
        star.style.left = left + 'px';
        star.style.top = top + 'px';

        star.style.animationDuration = (1 + Math.random() * 2) + 's';
        star.style.animationDelay = (Math.random() * 5) + 's';

        subvisual.appendChild(star);
        stars.push(star);
    }

    let resizeTimer;

    window.addEventListener('resize', () => {
        stars.forEach(star => {
            star.style.opacity = '0';
        });

        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            stars.forEach(star => {
                star.style.opacity = '';

                // 위치도 다시 계산
                star.style.left = Math.random() * subvisual.clientWidth + 'px';
                star.style.top = Math.random() * subvisual.clientHeight + 'px';
            });
        }, 300);
    });
}

function subMenu(){
	$('.js-btn-sub-menu').off().on('click', function (e) {
		$(this).next('ul').stop().slideToggle();
		$(this).toggleClass('on');
		$('.js-btn-sub-menu').not(this).removeClass('on').next('ul').stop().slideUp();
		return false;
	});
	$('body').off().on('click', function (e) {
		if ($('.js-sub-menu-list').has(e.target).length == 0) {
			$('.js-btn-sub-menu').removeClass('on');
			$('.js-btn-sub-menu:visible +  ul').stop().slideUp();
		}
	});
}