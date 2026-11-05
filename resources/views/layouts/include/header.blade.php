<header id="header" class="js-header">
	<div class="util-menu-wrap">
		<div class="inner-layer">
			<div class="util-search-conbox">
				<form action="{{ route('search') }}" method="get">
					<fieldset>
						<legend class="hide">검색</legend>
						<input type="text" name="keyword" value="{{ request()->routeIs('search') ? request('keyword') : '' }}" class="form-item util-search" placeholder="검색어를 입력하세요.">
						<button type="submit" class="btn-search"><span class="hide">검색</span></button>
					</fieldset>
				</form>
				{{-- 위원회 회원으로 로그인 할 경우 노출하는 버튼 --}}
				@if(!empty($committeeSpace) && !empty($menu['main']['M9']))
					<a href="{{ $menuHref($menu['main']['M9']) }}" class="btn btn-small">{{ $menu['main']['M9']['name'] }}</a>
				@endif
			</div>
			<div class="util-menu-conbox">
				<ul class="util-menu type-sns">
					<li><a href="https://www.facebook.com/audiosoc/" target="_blank" rel="noopener" class="btn facebook">FACEBOOK</a></li>
					<li><a href="https://www.youtube.com/@KoreanAudiologicalSociety" target="_blank" rel="noopener" class="btn youtube">YOUTUBE</a></li>
					<li><a href="https://www.audiosociety.kr/" target="_blank" rel="noopener" class="btn eng">ENGLISH</a></li>
				</ul>
				<ul class="util-menu type-join">
					@guest('web')
						<li><a href="{{ route('join') }}" class="btn join">회원가입</a></li>
						<li><a href="{{ route('login') }}" class="btn login">로그인</a></li>
					@endguest
					@auth('web')
						@if(isAdmin())
							<li><a href="{{ config('site.app.admin.url') }}" class="btn admin" target="_blank" rel="noopener">관리자</a></li>
						@endif
						<li><a href="{{ route('mypage.intro') }}" class="btn mypage">마이페이지</a></li>
						<li><a href="javascript:logout();" class="btn logout">로그아웃</a></li>
					@endauth
				</ul>
			</div>
		</div>
	</div>

	<div id="dim" class="js-dim"></div>
	<div class="header-wrap inner-layer">
		<h1 class="header-logo">
			<a href="{{ route('main') }}"><img src="{{ asset('assets/image/common/h1_logo.png') }}" alt="대한청각학회"></a>
		</h1>
		<nav id="gnb">
			<div class="m-gnb-header">
				<div class="m-header-logo">
					<a href="{{ route('main') }}"><img src="{{ asset('assets/image/common/h1_logo.png') }}" alt="대한청각학회"></a>
				</div>
				<ul class="util-menu cf">
					<li class="eng"><a href="#n">ENGLISH</a></li>
					@guest('web')
						<li class="login"><a href="{{ route('login') }}">로그인</a></li>
						<li class="join"><a href="{{ route('join') }}">회원가입</a></li>
					@endguest
					@auth('web')
						<li class="logout"><a href="javascript:logout();">로그아웃</a></li>
						<li class="mypage"><a href="{{ route('mypage.intro') }}">마이페이지</a></li>
					@endauth
				</ul>
				@auth('web')
					@if(isAdmin())
						<a href="{{ config('site.app.admin.url') }}" class="btn util-btn-admin" target="_blank" rel="noopener">대한청각학회 관리자 페이지 이동 <span class="icon ml-10"><i class="fa-solid fa-chevron-right"></i></span></a>
					@endif
				@endauth
			</div>
			<div class="gnb-wrap inner-layer">
				<ul class="gnb js-gnb">
					@foreach($menu['main'] as $key => $val)
						@continue(!empty($val['continue']) || in_array($key, ['M8', 'M9']))
						<li>
							<a href="{{ $menuHref($val) }}" @if(!empty($val['blank'])) target="_blank" rel="noopener" @endif>{{ $val['name'] }}</a>
							@if(!empty($menu['sub'][$key]))
								<ul @if($key == 'M5') class="type-wide-depth" @endif>
									@if($key == 'M5')<li><ul>@endif
									@foreach($menu['sub'][$key] as $sVal)
										@continue(!empty($sVal['continue']))
										<li>
											<a href="{{ $menuHref($sVal) }}" @if(!empty($sVal['blank'])) target="_blank" rel="noopener" @endif>{{ $sVal['name'] }}</a>
										</li>
									@endforeach
									@if($key == 'M5')</ul></li>@endif
								</ul>
							@endif
						</li>
					@endforeach
				</ul>
			</div>
			<button type="button" class="btn btn-menu-close js-btn-menu-close"><span class="hide">메뉴 닫기</span></button>
		</nav>
		<button type="button" class="btn btn-menu-open sitemmap js-btn-sitemap-open">
			<span class="line"></span>
			<span class="line"></span>
			<span class="line"></span>
		</button>
		<button type="button" class="btn btn-menu-open mo-gnb js-btn-menu-open">
			<span class="line"></span>
			<span class="line"></span>
			<span class="line"></span>
		</button>
	</div>

	<div id="sitemap" class="popup-wrap" style="display: none;">
		<div class="popup-contents">
			<div class="popup-conbox inner-layer">
				<div class="popup-contit-wrap">
					<h2 class="sitemap-tit">SITE MAP</h2>
				</div>
				<div class="popup-con">
					<ul class="sitemap-menu">
						@foreach($menu['main'] as $key => $val)
							@continue(!empty($val['continue']) || in_array($key, ['M8', 'M9']))
							<li>
								<a href="{{ $menuHref($val) }}" @if(!empty($val['blank'])) target="_blank" rel="noopener" @endif>{{ $val['name'] }}</a>
								@if(!empty($menu['sub'][$key]))
									<ul>
										@foreach($menu['sub'][$key] as $sVal)
											@continue(!empty($sVal['continue']))
											<li>
												<a href="{{ $menuHref($sVal) }}" @if(!empty($sVal['blank'])) target="_blank" rel="noopener" @endif>{{ $sVal['name'] }}</a>
											</li>
										@endforeach
									</ul>
								@endif
							</li>
						@endforeach
					</ul>
				</div>
			</div>
			<button type="button" class="btn btn-pop-close js-btn-sitemap-close">
				<span class="hide">팝업 닫기</span>
			</button>
		</div>
	</div>
</header>
