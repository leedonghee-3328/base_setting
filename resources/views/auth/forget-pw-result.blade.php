@if (!empty($user))
	<div class="find-result-con type-blue find-pw-result">
		<p>{{ $user->name_kr }}님의 초기화된 비밀번호</p>
		<div class="find-pw-value">
			<strong class="js-temp-password">{{ $tempPassword }}</strong>
			<button type="button" class="btn-copy-pw" data-password="{{ $tempPassword }}" aria-label="비밀번호 복사">
				<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
					<rect x="6.25" y="6.25" width="8.5" height="8.5" rx="1.4" stroke="currentColor" stroke-width="1.5"/>
					<path d="M11.75 6.25V4.4C11.75 3.63 11.12 3 10.35 3H4.4C3.63 3 3 3.63 3 4.4V10.35C3 11.12 3.63 11.75 4.4 11.75H6.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
				</svg>
			</button>
		</div>
		<span class="text-help text-gray js-pw-timer">노출되는 비밀번호는 5분 후 사라집니다.(00:05:00)</span>
	</div>
@else
	<div class="find-result-con type-red">
		<span class="text-red">일치하는 정보가 없습니다. 가입 정보를 다시 확인해 주세요.</span>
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
