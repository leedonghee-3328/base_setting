<div class="sub-tab-wrap">
	<ul class="sub-tab-menu type2">
		<li class="{{ ($tab ?? '') == 'executive' ? 'on' : '' }}"><a href="{{ route('about.executive') }}">임원진</a></li>
		<li class="{{ ($tab ?? '') == 'council' ? 'on' : '' }}"><a href="{{ route('about.council') }}">평의원</a></li>
		<li class="{{ ($tab ?? '') == 'committee' ? 'on' : '' }}"><a href="{{ route('about.committee') }}">위원회</a></li>
		<li class="{{ ($tab ?? '') == 'past' ? 'on' : '' }}"><a href="{{ route('about.past') }}">역대 임원 소개</a></li>
	</ul>
</div>
