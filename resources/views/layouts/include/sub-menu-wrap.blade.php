@php
	$mainKey = $main_menu ?? '';
	$subKey = $sub_menu ?? '';
	$main_name = $menu['main'][$mainKey]['name'] ?? '';
	$sub_name = '';
	if ($subKey != '') {
		$sub_name = $menu['sub'][$mainKey][$subKey]['name'] ?? '';
	}
	if (($pageMain ?? '') != '') {
		$main_name = $pageMain;
	}
	if (($pageSub ?? '') != '') {
		$sub_name = $pageSub;
	}
@endphp

<article class="sub-visual">
	<div class="sub-visual-con inner-layer">
		<div class="sub-visual-text">
			@if($sub_name != '')
				<p class="desc ani1-01">{{ $main_name }}</p>
				<h3 class="page-tit ani1-02">{{ $sub_name }}</h3>
			@else
				<h3 class="page-tit ani1-02">{{ $main_name }}</h3>
			@endif
		</div>
	</div>
</article>

<article class="sub-menu-wrap">
	<div class="sub-menu inner-layer cf">
		<ul class="sub-menu-list js-sub-menu-list cf">
			<li class="sub-menu-depth01">
				<a href="javascript:;" class="btn-sub-menu js-btn-sub-menu">{{ $main_name }}</a>
				<ul>
					@foreach($menu['main'] ?? [] as $key => $val)
						@if($val['continue']) @continue @endif
						<li class="{{ $mainKey == $key ? 'on':'' }}"><a href="{{ empty($val['url']) ? route($val['route'], $val['param']) : $val['url'] }}" >{{ $val['name'] }}</a></li>
					@endforeach
				</ul>
			</li>

			@if($subKey != '' && !empty($menu['sub'][$mainKey][$subKey]))
				<li class="sub-menu-depth02">
					<a href="javascript:;" class="btn-sub-menu js-btn-sub-menu">{{ $sub_name }}</a>
					<ul>
						@foreach($menu['sub'][$mainKey] ?? [] as $sKey => $sVal)
							@if($sVal['continue']) @continue @endif
							<li class="{{ $subKey == $sKey ? 'on':'' }}"><a href="{{ empty($sVal['url']) ? route($sVal['route'], $sVal['param']) : $sVal['url'] }}" {{ $sVal['blank'] === true ? "target=_blank" : '' }} @if(($sVal['url'] ?? '') == '#popup-email') class="js-pop-open" @endif>{{ $sVal['name'] }}</a></li>
						@endforeach
					</ul>
				</li>
			@endif
		</ul>
	</div>
</article>