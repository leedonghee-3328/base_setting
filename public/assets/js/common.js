$(function (e) {
	$width = $(window).innerWidth(),
    wWidth = windowWidth();

	$(document).ready(function (e) {
		btnTop();
        datepicker();
        mainVisual();
        boardRolling();
        sponsorRolling();
		speakersRolling()
		popup();
        subMenu();
        tabMenu();
        slideTabMenu();
        fileUpload();
        imgMap();
		scrollFixed();

		if(wWidth < 1025){		
		}else{		
		}
		
		resEvt();
	});

	// resize
	function resEvt() {	
		if (wWidth < 1025) {
			mGnb();		
			subConHeight();
			mTabMenu();

            $('.js-tab-slidecon').height('');

			if($('.js-dim').hasClass('mobile')){
				$('.js-dim').show();
				$('html, body').addClass('ovh');
                $('#gnb').css('right','0');
			}
			
			$('.js-tab-menu').removeAttr('style');

            linkTabMenu(30);

			$('.main-quick-menu').appendTo($('.has-quick-menu'));
			
		} else {	
            gnb();	
			tabMenu();
			
			if($('.js-dim').hasClass('mobile')){
				$('.js-dim').hide();
				$('html, body').removeClass('ovh');
			}
            $('#gnb, .js-gnb > li > ul').removeAttr('style');
            $('.js-gnb > li').removeClass('on');
			$('.js-dim').removeClass('mobile');
            $('.js-dim').removeAttr('style');
            $('.sub-contents').removeAttr('style');

			$('.js-tab-menu, .js-tabcon-menu').removeAttr('style');	
			$('.js-btn-tab-menu, .js-btn-tabcon-menu').removeClass('on');
            
            linkTabMenu(50);

			$('.main-visual-text').append($('.main-quick-menu'));
		}


		if(wWidth < 769){
			touchHelp();
			
		}else{
			
			$('.js-sub-menu-list ul').removeAttr('style');
			$('.js-btn-sub-menu').removeClass('on');

			$('.js-tab-menu, .js-tabcon-menu').removeAttr('style');
			$('.js-btn-tab-menu, .js-btn-tabcon-menu').removeClass('on');

			$('.js-tab-menu.has-all > li').removeClass('on');
			$('.js-tab-menu.has-all > li.all').addClass('on');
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

function subConHeight(){
    $(document).ready(function(e){
        var subConHeight = $(window).outerHeight() - $('.js-header').outerHeight() - $('#footer').outerHeight();
        setTimeout(function(e){
            $('.sub-contents').css('min-height',subConHeight);
        },100);
    });	
}

function gnb() {
	var max_h = 0;
	var gnb_h = 0;
    $('.js-gnb > li > ul').each(function (e) {
        $(this).height('');
        var h = parseInt($(this).css('height'));
        if (max_h < h) {
            max_h = h;
        }
        gnb_h = max_h + 60;
    });
	
    $('.js-gnb > li > a').off('click');
	$('.js-gnb > li').on('mouseenter',function(e){
        $(this).children('ul').stop().fadeTo(150, 1);
        $(this).siblings().children('ul').stop().fadeOut(100);
    });
    $('.js-gnb').on('mouseleave', function(e){
        $('.js-gnb > li > ul').stop().fadeOut(100);
    });

	$('.js-btn-sitemap-open').on('click',function(e){
        $('html, body').addClass('ovh');
        $('#sitemap').stop().show(); 
    });
	$('.js-btn-sitemap-close').on('click',function(e){
        $('html, body').removeClass('ovh');
        $('#sitemap').stop().hide(); 
    });

}

function mGnb(){
    let scrollPos = 0; // 스크롤 위치 저장 변수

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
    
    // 메뉴 열기
    $('.js-btn-menu-open').off('click').on('click',function(e){
        scrollPos = $(window).scrollTop(); // 1. 현재 스크롤 위치 저장

        $('html, body').addClass('ovh').css({
            'position': 'fixed',
            'top': -scrollPos, // 2. 현재 위치만큼 위로 당겨서 고정
            'width': '100%'
        });

        $('.js-dim').addClass('mobile').stop().fadeIn(100);
        $('#gnb').stop().animate({'right':0},400); 
    });

    // 메뉴 닫기 (닫기 버튼 및 딤 클릭)
    $('.js-btn-menu-close, .js-dim').off('click').on('click',function(e){
        $('html, body').removeClass('ovh').removeAttr('style'); // 3. 고정 해제

        $(window).scrollTop(scrollPos); // 4. 저장했던 스크롤 위치로 복원

        $('.js-dim').removeClass('mobile').stop().fadeOut(100);
        $('#gnb').stop().animate({'right':'-100%'},400);
    });
}

/*function mGnb(){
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
}*/

function mainVisual(){
    if($('.js-main-visual .main-visual-con').length > 1){
        $('.js-main-visual').not('.slick-initialized').slick({
            dots: false,
            arrows: false,
			autoplay: true,
			autoplaySpeed: 3000,
			speed: 1000,
			infinite: true,
            fade: true
		});
    }
}

function boardRolling(){
    if($('.js-board-rolling > .main-board-con').length > 2){
        $('.js-board-rolling').not('.slick-initialized').slick({
            dots: false,
            arrows: true,
            autoplay: true,
            autoplaySpeed: 3000,
            speed: 1000,
            infinite: true,
            slidesToShow: 3,
            slidesToScroll: 1,
            adaptiveHeight: true,
            responsive: [{
				breakpoint: 1200,
				settings: {
				slidesToShow: 2,
				slidesToScroll: 1,
				}
			},
			{
				breakpoint: 768,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
				}
			}]
        });
	}
}

function speakersRolling(){
    if($('.js-speakers-rolling > .speakers-con').length > 1){
        $('.js-speakers-rolling').not('.slick-initialized').slick({
            dots: false,
            arrows: true,
            autoplay: true,
            autoplaySpeed: 3000,
            speed: 1000,
            infinite: true,
            slidesToShow: 2,
            slidesToScroll: 1,
            adaptiveHeight: true,
            responsive: [{
				breakpoint: 1025,
				settings: {
					slidesToShow: 1,
					slidesToScroll: 1,
				}
			}]
        });
	}
}

function sponsorRolling(){
    $('.js-sponsor-rolling').each(function(e){
		$(this).not('.slick-initialized').slick({
			dots: false,
			arrows: true,
			autoplay: true,
			autoplaySpeed: 3000,
			speed: 1000,
			infinite: true,
			slidesToShow: 6,
			slidesToScroll: 1,
			responsive: [
				{
					breakpoint: 1200,
					settings: {
						slidesToShow: 4,
						slidesToScroll: 1
					}
				},
				{
					breakpoint: 768,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 1
					}
				},
				{
					breakpoint: 480,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 1
					}
				}
			]
		});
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

function tabMenu(){
     $('.js-tab-menu').each(function(e){
        var cnt = $(this).children('li').length;
        $(this).addClass('n'+cnt+'');

		if($(this).children('li').hasClass('all')){
			$('.js-tab-con').show();
		}
    });

	$('.js-tab-menu > li').off('click');	
	$('.js-tab-menu > li').on('click',function(e){	
		var $tabMenu = $(this).parent();
		var $tabs = $tabMenu.children('li').not('.all');
		var isAll = $(this).hasClass('all');
		var tabIndex = $tabs.index(this);

		$(this).addClass('on');
		$(this).siblings().removeClass('on');

		if(!isAll){
			$('.js-tab-con').hide().eq(tabIndex).stop().fadeIn();
		}else{            
			$('.js-tab-con').stop().fadeIn();
		}
		return false;
	});
}

function mTabMenu(){
	var activeTab = $('.js-btn-tab-menu + .js-tab-menu > li.on > a').html();
	
	$('.js-btn-tab-menu').html(activeTab);
	$('.js-btn-tab-menu').off().on('click',function(e){
		$(this).toggleClass('on');
		$(this).next('ul').stop().slideToggle();
		return false;
	});

	$('.js-btn-tab-menu + .js-tab-menu > li').off('click').on('click', function(e) {
		var $this = $(this);
		var currentTab = $this.html();
		var $tabCons = $('.js-tab-con'); // 컨텐츠 영역 캐싱

		$('.js-btn-tab-menu').html(currentTab).removeClass('on');
		$this.parent('ul').stop().slideUp();
		$this.addClass('on').siblings().removeClass('on');

		// 전체보기가 있을 경우
		if ($this.hasClass('all')) {
			$tabCons.stop().fadeIn();
		} else {
			var hasAll = $this.siblings('.all').length > 0 || $this.hasClass('all');
			var targetIdx = hasAll ? $this.index() - 1 : $this.index();

			$tabCons.hide().eq(targetIdx).stop().fadeIn();
		}
	});
}

function slideTabMenu(){
    $('.js-tab-slide > li').on('click',function(e){        
        $(this).addClass('on');
        $('.js-tab-slide > li').not(this).removeClass('on');
        if(!$(this).hasClass('all')){
            var cnt = $(this).index() - 1;
            $('.js-tab-slidecon').stop().slideUp().eq(cnt).stop().slideDown();
        }else{
            $('.js-tab-slidecon').stop().slideDown();
        }
        return false;
    });
}

function linkTabMenu(h){
    $('.js-tab-link > li > a').on('click',function(e){
        $(this).parent('li').addClass('on');
        $('.js-tab-link > li > a').not(this).parent('li').removeClass('on');
        if($(this).attr('href')){
            $('html, body').stop().animate({
                scrollTop: $(this.hash).offset().top - h
            }, 400);
        }
        return false;
    });
}

function quickMenu(){
	var currentPosition = parseInt($('.js-quick-menu').css('top')); 
	$(window).scroll(function() { 		
		$('.js-quick-menu').show();
		var position = $(window).scrollTop();
		
		if($(window).scrollTop() + $(window).height() > $(document).height() - 200){ 
			$('.js-quick-menu').stop().animate({'top':position + currentPosition - 200 + "px"},800); 
		}else{
			$('.js-quick-menu').stop().animate({'top':position + currentPosition + "px"},800); 
		}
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

function popup(){
    $('.js-pop-open').on('click',function(e){
        var popCnt = $(this).attr('href');
        $('html, body').addClass('ovh');
        $(popCnt).css('display','flex');
        return false;
    });
    $('.js-pop-close').on('click',function(e){
        $('html, body').removeClass('ovh');
        $(this).parents('.popup-wrap').css('display','none');
        return false;
    });
    // $('.popup-wrap').off().on('click', function (e){
    // 	if ($('.popup-contents').has(e.target).length == 0){
    // 		$('html, body').removeClass('ovh');
    // 		$('.popup-wrap').css('display','none');
    // 	}
    // });
}

function imgMap(){
    $('img[usemap]').each(function(e){
        $('img[usemap]').rwdImageMaps();
    });
}

function popupRolling(){
	$('.js-pop-close').each(function(e){
		$(this).on('click',function(e){
			$(this).parents('.popup-contents').remove();
		});
	});
}

function scrollFixed(){
    if($('.js-scroll-fixed').length){
        var $target = $('.js-scroll-fixed'),
            $targetWrap = $target.parent('.sub-conbox'),
            fixedPosition = $target.offset().top,
            fixedHeight = $target.outerHeight();

        $(window).on('resize', function (){
            fixedPosition = $targetWrap.offset().top;
            fixedHeight = $target.outerHeight();
        });

        $(window).on('scroll', function (){
            if ($(window).scrollTop() > fixedPosition){
                $target.addClass('fixed');
                $targetWrap.height(fixedHeight);
            }else{
                $target.removeClass('fixed');
                $targetWrap.height('100%');
            }

            $('.js-tab-link > li').each(function(e){
                var hash = $(this).find('a').attr('href'),
                    $scrollTarget = $(hash);
                if($scrollTarget.length){
                    var targetTop = $scrollTarget.offset().top - fixedHeight - 100,
                        targetBottom = targetTop + $scrollTarget.outerHeight();
                    if ($(window).scrollTop() >= targetTop && $(window).scrollTop() < targetBottom){
                        $('.js-tab-link > li').removeClass('on');
                        $(this).addClass('on');
                    }
                }
            });
        });
    }
}