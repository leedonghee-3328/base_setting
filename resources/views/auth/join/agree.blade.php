<div class="bg-box type-big type-signup">
	<p>
		안녕하십니까? <br>
		{{ config('app.name') }}입니다.
	</p>
	<p>
		홈페이지 회원가입을 환영합니다. 회원 가입 후 공지, 학술행사, 회원 서비스 등을 이용하실 수 있습니다.
	</p>
	<p>
		아래 개인정보 수집 및 이용 내용을 확인하신 뒤 동의해 주시기 바랍니다.
	</p>
	<p class="text-right">
		<strong>{{ config('app.name') }}</strong>
	</p>
</div>
<form id="register-frm" action="" method="post" onsubmit="return false;" data-case="join-step1">
	<input type="hidden" name="step" value="1">
	<fieldset>
		<legend class="hide">개인정보 취급방침</legend>
		<div class="term-tit-wrap">
			개인정보의 수집 및 이용 목적 및 활용 동의
		</div>
		<div class="term-wrap scroll-y">
			<div class="term-conbox">
				@include('auth.include.privacy-terms')
			</div>
		</div>

		<p class="mt-20">
			학회는 보다 나은 서비스 제공과 고객 편의 제공 등 업무수행을 원활하게 하기 위해 고객의 개인정보를 제한된 범위 내에서 다음과 같이 타 업체에 수집, 보관, 처리 등을 위탁하여 처리하고 있습니다. 학회는 고객과 체결된 서비스를 제공하기 위하여 반드시 필요한 업무 범위내에서 위탁하여 처리하고 있으며, 보다 자세한 사항은 개인정보취급방침을 통해 고지하고 있습니다. 학회가 고객의 개인정보를 위탁하는 현황은 다음과 같습니다.
		</p>

		<div class="table-wrap mt-20">
			<table class="cst-table">
				<colgroup>
					<col style="width: 40%;">
					<col style="width: 60%;">
				</colgroup>
				<thead>
					<tr>
						<th>수탁자</th>
						<th>위탁업무의 내용</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>홈페이지 유지보수 업체</td>
						<td>홈페이지 시스템 개발 및 유지보수, 회원관리</td>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="checkbox-wrap cst">
			<label for="chk1" class="checkbox-group"><input type="checkbox" name="chk1" id="chk1"> {{ config('app.name') }} 회원가입 약관에 동의합니다.</label>
		</div>
	</fieldset>
</form>
<div class="btn-wrap text-center">
	<a href="javascript:;" id="btn-join-step1" class="btn btn-type1 color-type1">등록</a>
</div>
