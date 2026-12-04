<div class="sub-tab-wrap">
	<ul class="sub-tab-menu n{{ count($children) }}">
		@foreach($children as $child)
			<li class="{{ !empty($child['full']) ? 'full' : '' }} {{ $child['key'] == $sub ? 'on' : '' }}">
				<a href="{{ $child['url'] }}">{{ $child['label'] }}</a>
			</li>
		@endforeach
	</ul>
</div>
