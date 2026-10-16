@php
	$member = $user ?? null;
	$adminEdit = !empty($adminEdit);
@endphp

<div class="sub-tit-wrap mt-0">
	<h3 class="sub-contit">회원 구분 선택</h3>
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit">정회원</div>
			<div class="form-con">
				<div class="radio-wrap cst full">
					@foreach($userConfig['gubun']['A'] as $key => $text)
						<label class="radio-group" for="gubun_A{{ $key }}"><input type="radio" name="gubun" id="gubun_A{{ $key }}" value="A{{ $key }}" @checked(($member->gubun ?? '') == 'A'.$key)>{{ $text }}</label>
					@endforeach
				</div>
				<ul class="list-type list-type-check mt-10 text-red">
					<li>평생회비({{ $feeGuide['A']['lifetime'] }}) 또는 입회비({{ $feeGuide['A']['entrance'] }})+연회비({{ $feeGuide['A']['annual'] }}) : {{ $feeGuide['A']['total'] }}</li>
				</ul>
			</div>
		</li>
		<li>
			<div class="form-tit">준회원</div>
			<div class="form-con">
				<div class="radio-wrap cst full">
					@foreach($userConfig['gubun']['B'] as $key => $text)
						<label class="radio-group" for="gubun_B{{ $key }}"><input type="radio" name="gubun" id="gubun_B{{ $key }}" value="B{{ $key }}" @checked(($member->gubun ?? '') == 'B'.$key)>{{ $text }}</label>
					@endforeach
				</div>
				<ul class="list-type list-type-check mt-10 text-red">
					<li>입회비({{ $feeGuide['B']['entrance'] }})+연회비({{ $feeGuide['B']['annual'] }}) : {{ $feeGuide['B']['total'] }}</li>
				</ul>
			</div>
		</li>
	</ul>
</div>

<div class="sub-tit-wrap">
	<h3 class="sub-contit">회원 기본정보</h3>
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 아이디</div>
			<div class="form-con">
				<div class="form-group has-btn">
					<input type="text" class="form-item" name="uid" id="uid" maxlength="14" value="{{ $member->uid ?? '' }}" data-chk="{{ $adminEdit ? 'Y' : 'N' }}" @if($adminEdit) readonly @endif noneSpace>
					@if($adminEdit)
						<button type="button" id="pw-reset" class="btn btn-small color-type5">비밀번호 초기화</button>
					@else
						<button type="button" id="uid_chk" class="btn btn-small color-type3">중복확인</button>
					@endif
				</div>
				@if(!$adminEdit)
					<div class="help-text mt-5 text-red">5~14자 이내의 영문 소문자와 숫자/기호 중 두가지 이상 혼합하여 입력 해주세요.</div>
				@endif
			</div>
		</li>
		@if(!$adminEdit)
			<li>
				<div class="form-tit"><strong class="required">*</strong> 비밀번호</div>
				<div class="form-con">
					<input type="password" name="password" id="password" class="form-item" maxlength="14">
					<div class="help-text mt-5 text-red">8~14자 이내의 영문 소문자와 숫자/기호 중 두가지 이상 혼합하여 입력 해주세요.</div>
				</div>
			</li>
			<li>
				<div class="form-tit"><strong class="required">*</strong> 비밀번호 확인</div>
				<div class="form-con">
					<input type="password" name="password_confirmation" id="password_confirmation" class="form-item" maxlength="14">
				</div>
			</li>
		@endif
		<li>
			<div class="form-tit"><strong class="required">*</strong> 이름 (한글)</div>
			<div class="form-con"><input type="text" name="name_kr" id="name_kr" class="form-item" value="{{ $member->name_kr ?? '' }}" onlyKo noneSpace></div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 이름 (영문)</div>
			<div class="form-con"><input type="text" name="name_eng" id="name_eng" class="form-item" value="{{ $member->name_eng ?? '' }}" placeholder="예) Hong, Gil Dong" enname></div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 생년월일</div>
			<div class="form-con"><input type="text" name="birthday" id="birthday" class="form-item" value="{{ empty($member->birthday) ? '' : $member->birthday->format('Y-m-d') }}" placeholder="예) 2000-01-01" maxlength="10" autocomplete="off" datepicker birthHyphen></div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 성별</div>
			<div class="form-con">
				<div class="radio-wrap cst">
					@foreach($userConfig['sex'] as $key => $text)
						<label class="radio-group" for="sex_{{ $key }}"><input type="radio" name="sex" id="sex_{{ $key }}" value="{{ $key }}" @checked(($member->sex ?? '') == $key)>{{ $text }}</label>
					@endforeach
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 휴대폰 번호</div>
			<div class="form-con"><input type="text" name="phone" id="phone" class="form-item" value="{{ $member->phone ?? '' }}" maxlength="13" phoneHyphen></div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 이메일</div>
			<div class="form-con"><input type="text" name="email" id="email" class="form-item" value="{{ $member->email ?? '' }}"></div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 직책 구분</div>
			<div class="form-con">
				<div class="form-group form-group-text">
					<select name="position" id="position" class="form-item">
						<option value="">선택</option>
						@foreach($userConfig['position'] as $key => $text)
							<option value="{{ $key }}" @selected(($member->position ?? '') == $key)>{{ $text }}</option>
						@endforeach
					</select>
					<input type="text" name="position_etc" id="position_etc" class="form-item" value="{{ $member->position_etc ?? '' }}" placeholder="기타 입력" @if(($member->position ?? '') != 'Z') style="display: none;" @endif>
				</div>
			</div>
		</li>
		<li class="n2">
			<div class="form-tit"><strong class="required">*</strong> 의사면허번호</div>
			<div class="form-con"><input type="text" name="license_number" id="license_number" class="form-item" value="{{ $member->license_number ?? '' }}"></div>
			<div class="form-tit"><strong class="required">*</strong> 취득년도</div>
			<div class="form-con"><input type="text" name="license_year" id="license_year" class="form-item" value="{{ $member->license_year ?? '' }}" maxlength="4"></div>
		</li>
		<li class="n2">
			<div class="form-tit"><strong class="required js-special-mark" @if(substr((string) ($member->gubun ?? ''), 0, 1) != 'A') style="display: none;" @endif>*</strong> 전문의번호</div>
			<div class="form-con"><input type="text" name="special_number" id="special_number" class="form-item" value="{{ $member->special_number ?? '' }}"></div>
			<div class="form-tit"><strong class="required js-special-mark" @if(substr((string) ($member->gubun ?? ''), 0, 1) != 'A') style="display: none;" @endif>*</strong> 취득년도</div>
			<div class="form-con"><input type="text" name="special_year" id="special_year" class="form-item" value="{{ $member->special_year ?? '' }}" maxlength="4"></div>
		</li>
	</ul>
</div>

<div class="sub-tit-wrap">
	<h3 class="sub-contit">근무처 및 자택 정보</h3>
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 근무처</div>
			<div class="form-con">
				<div class="radio-wrap cst">
					@foreach($userConfig['company'] as $key => $text)
						<label class="radio-group" for="company_{{ $key }}"><input type="radio" name="company" id="company_{{ $key }}" value="{{ $key }}" @checked(($member->company ?? '') == $key)>{{ $text }}</label>
					@endforeach
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 근무처명</div>
			<div class="form-con"><input type="text" name="company_name" id="company_name" class="form-item" value="{{ $member->company_name ?? '' }}"></div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 근무처 주소</div>
			<div class="form-con">
				<div class="form-group has-btn">
					<input type="text" name="company_zipcode" id="company_zipcode" value="{{ $member->company_zipcode ?? '' }}" onclick="callPostCode('company_'); return false;" class="form-item w-40p" readonly>
					<button type="button" class="btn btn-small color-type3" onclick="callPostCode('company_'); return false;">우편번호 찾기</button>
				</div>
				<div class="form-group mt-10">
					<input type="text" name="company_address" id="company_address" class="form-item" value="{{ $member->company_address ?? '' }}">
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 근무처 전화번호</div>
			<div class="form-con"><input type="text" name="company_tel" id="company_tel" class="form-item" value="{{ $member->company_tel ?? '' }}" maxlength="13" phoneHyphen></div>
		</li>
		<li>
			<div class="form-tit">근무처 팩스번호</div>
			<div class="form-con"><input type="text" name="company_fax" id="company_fax" class="form-item" value="{{ $member->company_fax ?? '' }}" numberHyphen></div>
		</li>
		<li>
			<div class="form-tit">자택 주소</div>
			<div class="form-con">
				<div class="form-group has-btn">
					<input type="text" name="home_zipcode" id="home_zipcode" value="{{ $member->home_zipcode ?? '' }}" onclick="callPostCode('home_'); return false;" class="form-item w-40p" readonly>
					<button type="button" class="btn btn-small color-type3" onclick="callPostCode('home_'); return false;">우편번호 찾기</button>
				</div>
				<div class="form-group mt-10">
					<input type="text" name="home_address" id="home_address" class="form-item" value="{{ $member->home_address ?? '' }}">
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit">자택 전화번호</div>
			<div class="form-con"><input type="text" name="home_tel" id="home_tel" class="form-item" value="{{ $member->home_tel ?? '' }}" numberHyphen></div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 우편물 수령지</div>
			<div class="form-con">
				<div class="radio-wrap cst">
					@foreach($userConfig['mail_pickup'] as $key => $text)
						<label class="radio-group" for="mail_pickup_{{ $key }}"><input type="radio" name="mail_pickup" id="mail_pickup_{{ $key }}" value="{{ $key }}" @checked(($member->mail_pickup ?? '') == $key)>{{ $text }}</label>
					@endforeach
				</div>
			</div>
		</li>
	</ul>
</div>

<div class="sub-tit-wrap">
	<h3 class="sub-contit">학력 정보</h3>
</div>
<div class="table-wrap scroll-x touch-help">
	<table class="cst-table">
		<caption class="hide">학력 정보</caption>
		<colgroup>
			<col style="width: 20%;">
			<col>
			<col>
			<col style="width: 20%;">
			<col style="width: 12%; min-width: 140px;">
		</colgroup>
		<thead>
			<tr>
				<th scope="col">구분</th>
				<th scope="col">대학교</th>
				<th scope="col">학과</th>
				<th scope="col">수료여부</th>
				<th scope="col">학년</th>
			</tr>
		</thead>
		<tbody>
			@foreach($userConfig['education'] as $code => $education)
				<tr>
					<th>{{ $education['text'] }}</th>
					<td><input type="text" name="{{ $code }}_university" class="form-item w-100p" value="{{ $member->{$code.'_university'} ?? '' }}"></td>
					<td><input type="text" name="{{ $code }}_depart" class="form-item w-100p" value="{{ $member->{$code.'_depart'} ?? '' }}"></td>
					<td>
						<div class="radio-wrap cst text-center">
							@foreach($education['status'] as $key => $text)
								<label class="radio-group"><input type="radio" name="{{ $code }}_status" value="{{ $key }}" @checked(($member->{$code.'_status'} ?? '') == $key)>{{ $text }}</label>
							@endforeach
						</div>
					</td>
					<td>
						<div class="form-group form-group-text n2 text-center">
							<input type="text" name="{{ $code }}_year" class="form-item w-10p" value="{{ $member->{$code.'_year'} ?? '' }}" maxlength="4" onlyNumber>
							<span class="text">년</span>
						</div>
					</td>
				</tr>
			@endforeach
			<tr>
				<th><strong class="required">*</strong> 출신교</th>
				<td colspan="4"><input type="text" name="origin_school" id="origin_school" class="form-item w-100p" value="{{ $member->origin_school ?? '' }}"></td>
			</tr>
			<tr>
				<th><strong class="required">*</strong> 최종 학위</th>
				<td colspan="4"><input type="text" name="final_degree" id="final_degree" class="form-item w-100p" value="{{ $member->final_degree ?? '' }}"></td>
			</tr>
			<tr>
				<th><strong class="required">*</strong> 전공</th>
				<td colspan="4"><input type="text" name="major" id="major" class="form-item w-100p" value="{{ $member->major ?? '' }}"></td>
			</tr>
		</tbody>
	</table>
</div>

<div class="sub-tit-wrap">
	<h3 class="sub-contit">경력 정보</h3>
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit">경력</div>
			<div class="form-con"><textarea name="experience" id="experience" class="form-item">{{ $member->experience ?? '' }}</textarea></div>
		</li>
		<li>
			<div class="form-tit">관심 분야</div>
			<div class="form-con"><textarea name="interest" id="interest" class="form-item">{{ $member->interest ?? '' }}</textarea></div>
		</li>
	</ul>
</div>

<div class="sub-tit-wrap">
	<h3 class="sub-contit">동의 여부</h3>
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit"><strong class="required">*</strong> SMS 수신</div>
			<div class="form-con">
				<div class="mb-10">학회모임 및 사전등록 결과 안내 등 학회 공지사항 발송. 거부 가능하며 거부 시 학회에서 발송하는 SMS를 받을 수 없음.</div>
				<div class="radio-wrap cst">
					@foreach($userConfig['sms_yn'] as $key => $text)
						<label class="radio-group"><input type="radio" name="sms_yn" value="{{ $key }}" @checked(($member->sms_yn ?? '') == $key)>{{ $text }}</label>
					@endforeach
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 안내 메일 수신</div>
			<div class="form-con">
				<div class="mb-10">학회 및 관련 학회, 병원의 설문, 학술정보 등 소식을 발송합니다. 거부 가능하며 거부 시 학술정보를 받을 수 없습니다.</div>
				<div class="radio-wrap cst">
					@foreach($userConfig['mail_yn'] as $key => $text)
						<label class="radio-group"><input type="radio" name="mail_yn" value="{{ $key }}" @checked(($member->mail_yn ?? '') == $key)>{{ $text }}</label>
					@endforeach
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 고유식별번호 동의</div>
			<div class="form-con">
				<div class="mb-10">의사면허번호, 전문의 번호는 평점 부여, 본인확인과 개인식별 등 안내를 위해 수집합니다. 의사면허번호, 전문의 번호 제공에 동의하십니까?</div>
				<div class="radio-wrap cst">
					@foreach($userConfig['unique_yn'] as $key => $text)
						<label class="radio-group"><input type="radio" name="unique_yn" value="{{ $key }}" @checked(($member->unique_yn ?? '') == $key)>{{ $text }}</label>
					@endforeach
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit"><strong class="required">*</strong> 회원 검색 동의</div>
			<div class="form-con">
				<div class="mb-10">회원 검색에 공개되는 정보는 성명, 소속, 이메일입니다. 본인의 정보가 공개되는 것에 동의합니다.</div>
				<div class="radio-wrap cst">
					@foreach($userConfig['search_yn'] as $key => $text)
						<label class="radio-group"><input type="radio" name="search_yn" value="{{ $key }}" @checked(($member->search_yn ?? '') == $key)>{{ $text }}</label>
					@endforeach
				</div>
			</div>
		</li>
		@if(!$adminEdit)
			<li>
				<div class="form-tit"><strong class="required">*</strong> 자동화 프로그램 입력 방지</div>
				<div class="form-con">
					<div class="help-text text-red mb-10">정보 보안을 위해 아래 적힌 문자를 입력하신 후 회원 가입이 가능합니다.</div>
					@include('components.captcha')
				</div>
			</li>
		@endif
	</ul>
</div>
