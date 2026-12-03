<div class="step-list-wrap">
	<ol class="step-list">
		<li class="{{ (int) ($currentStep ?? request()->step ?? 1) == 1 ? 'on' : '' }}">
			<span class="icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
					<path d="M8.66699 4.66675H19.3337L24.667 10.0001V27.3334H8.66699V4.66675Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#8A94A6"/>
					<path d="M19.3333 4.66675V10.0001H24.6667M12 18.6667L14.6667 21.3334L20 16.0001" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#8A94A6"/>
				</svg>
			</span>
			<span class="tit">Step 1. 약관동의</span>
		</li>
		<li class="{{ (int) ($currentStep ?? request()->step ?? 1) == 2 ? 'on' : '' }}">
			<span class="icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
					<path d="M6.66699 6H20.0003C21.1049 6 22.0003 6.89543 22.0003 8V25.3333C22.0003 26.4379 21.1049 27.3333 20.0003 27.3333H6.66699C5.56242 27.3333 4.66699 26.4379 4.66699 25.3333V8C4.66699 6.89543 5.56242 6 6.66699 6Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#8A94A6"/>
					<path d="M9.33301 12H17.333M9.33301 16.6667H14.6663M18.6663 27.3333L19.9997 22.6667L27.333 15.3333L30.6663 18.6667L23.333 26L18.6663 27.3333Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#8A94A6"/>
				</svg>
			</span>
			<span class="tit">Step 2. 정보입력</span>
		</li>
		<li class="{{ (int) ($currentStep ?? request()->step ?? 1) == 3 ? 'on' : '' }}">
			<span class="icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
					<path d="M5.33301 16.6667L11.9997 23.3334L26.6663 8.66675" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#8A94A6"/>
				</svg>
			</span>
			<span class="tit">Step 3. 가입완료</span>
		</li>
	</ol>
</div>
