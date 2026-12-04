<article class="sub-visual">
	<div class="sub-visual-con inner-layer">
		<div class="sub-visual-text text-center">
			<img src="/assets/event/image/sub/img_subvisual_text.png" alt="{{ $conference->name }}">
		</div>
	</div>
</article>
<article class="sub-menu-wrap js-scroll-sub-sticky">
	<div class="sub-menu inner-layer cf">
		<ul class="sub-menu-list js-sub-menu-list cf">
			<li class="sub-menu-depth01">
				<a href="#n" class="btn-sub-menu js-btn-sub-menu">{{ $activeLabel }}</a>
				<ul>
					@foreach($menus as $menu)
						<li class="{{ $menu['key'] == $active ? 'on' : '' }}"><a href="{{ $menu['url'] }}">{{ $menu['label'] }}</a></li>
					@endforeach
				</ul>
			</li>
			<li class="sub-menu-depth02">
				<a href="#n" class="btn-sub-menu js-btn-sub-menu">{{ $subLabel }}</a>
				<ul>
					@foreach($children as $child)
						<li class="{{ $child['key'] == $sub ? 'on' : '' }}"><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
					@endforeach
				</ul>
			</li>
		</ul>
	</div>
</article>
