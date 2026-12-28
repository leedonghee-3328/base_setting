<header id="header" class="js-header">
	<div id="dim" class="js-dim"></div>
	<div class="header-wrap inner-layer">
		<h1 class="header-logo">
			<a href="{{ route('event.intro', ['code' => $conference->code]) }}"><img src="/assets/event/image/common/h1_logo.png" alt="{{ config('app.name') }}"></a>
		</h1>
		<nav id="gnb">
			<div class="m-gnb-header">
				<div class="dday-conbox">
					<span class="icon"><img src="/assets/event/image/main/ic_dday.png" alt=""></span>
					<strong class="dday">{{ $dday }}</strong>
					<p>Today <br>{{ $today }}</p>
				</div>
			</div>
			<div class="gnb-wrap inner-layer">
				<ul class="gnb js-gnb">
					@foreach($menus as $menu)
						<li class="{{ $menu['key'] == $active ? 'on' : '' }}">
							<a href="{{ $menu['url'] }}">{{ $menu['label'] }}</a>
						</li>
					@endforeach
				</ul>
			</div>
			<button type="button" class="btn btn-menu-close js-btn-menu-close"><span class="hide">메뉴 닫기</span></button>
		</nav>
		<button type="button" class="btn btn-menu-open js-btn-menu-open"><span class="hide">메뉴 열기</span></button>
	</div>
</header>
