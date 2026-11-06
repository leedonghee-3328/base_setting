@if (!empty($user))
	<p class="tit">{{ $name }}님의 아이디는 <strong class="text-pink">{{ $user->id }}</strong> 입니다.</p>
@else
	<p class="tit">일치하는 정보가 없습니다. <br>가입 정보를 다시 확인 해주세요.</p>
	<div class="btn-wrap">
		<a href="{{ route('join', ['step' => '1']) }}" class="btn btn-type1 color-type1">회원가입<span class="icon"><img src="/assets/image/sub/ic_btn_join.png" alt=""></span></a>
	</div>
@endif
