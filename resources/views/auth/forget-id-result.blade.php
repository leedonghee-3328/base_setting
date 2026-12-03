@if (!empty($user))
	<div class="find-result-con type-blue">
		{{ $name }}님의 아이디는 <span class="text-blue">{{ $user->uid }}</span> 입니다.
	</div>
@else
	<div class="find-result-con type-red">
		일치하는 정보가 없습니다. 가입 정보를 다시 확인해 주세요.
		<div class="btn-wrap mt-10">
			<a href="{{ route('join', ['step' => '1']) }}" class="btn btn-type2 color-type2">
				회원가입
				<span class="icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
						<path d="M5.625 3.125L10 7.5L5.625 11.875" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
					</svg>
				</span>
			</a>
		</div>
	</div>
@endif
