<div class="step-list-wrap type3">
	<ol class="step-list">
		<li class="{{ ($joinStep ?? '') == 'agree' ? 'on' : '' }}">
			<span class="icon"></span>
			<span class="tit">약관 동의</span>
		</li>
		<li class="{{ ($joinStep ?? '') == 'form' ? 'on' : '' }}">
			<span class="icon"></span>
			<span class="tit">정보 입력</span>
		</li>
		<li class="{{ ($joinStep ?? '') == 'complete' ? 'on' : '' }}">
			<span class="icon"></span>
			<span class="tit">가입 완료</span>
		</li>
	</ol>
</div>
