<div class="sub-tab-wrap">
	<ul class="sub-tab-menu">
		<li class="{{ ($findTab ?? 'id') == 'id' ? 'on' : '' }}">
			<a href="{{ route('findId') }}">아이디 찾기</a>
		</li>
		<li class="{{ ($findTab ?? 'id') == 'pw' ? 'on' : '' }}">
			<a href="{{ route('findPw') }}">비밀번호 찾기</a>
		</li>
	</ul>
</div>
