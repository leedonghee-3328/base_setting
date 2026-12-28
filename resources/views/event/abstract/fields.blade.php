<div class="sub-tit-wrap">
	<h4 class="sub-tit">초록정보</h4>
</div>
<div class="write-wrap">
	<ul>
		@if(!empty($abstract->receipt_no))
			<li>
				<div class="form-tit">접수번호</div>
				<div class="form-con">{{ $abstract->receipt_no }}</div>
			</li>
		@endif
		<li>
			<div class="form-tit"><strong class="required">*</strong> 발표구분</div>
			<div class="form-con">
				<div class="radio-wrap cst">
					@foreach($config['present_type'] as $key => $label)
						<label class="radio-group">
							<input type="radio" name="present_type" value="{{ $key }}" @checked(($abstract->present_type ?? '') == $key || (($abstract->present_type ?? '') == '' && count($config['present_type']) == 1))> {{ $label }}
						</label>
					@endforeach
				</div>
			</div>
		</li>
		{{-- 사용자는 접수·수정마다 비밀번호를 다시 입력한다. 관리자는 비우면 기존 값을 유지한다. --}}
		<li>
			<div class="form-tit">@if(empty($isAdmin))<strong class="required">*</strong> @endif비밀번호</div>
			<div class="form-con">
				<input type="password" name="password" id="password" class="form-item" autocomplete="off" value="">
				@if(!empty($isAdmin))
					<div class="help-text mt-10 text-red">비워 두면 기존 비밀번호가 유지됩니다.</div>
				@else
					<div class="help-text mt-10 text-red">{{ $config['password']['help'] }}</div>
				@endif
			</div>
		</li>
	</ul>
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit active"><strong class="required">*</strong> 발표자 정보</div>
			<div class="form-con">
				<ul class="write-wrap">
					<li class="n2">
						<div class="form-tit">성명</div>
						<div class="form-con">
							<input type="text" name="presenter_name" id="presenter_name" class="form-item" value="{{ $abstract->presenter_name ?? '' }}">
						</div>
						<div class="form-tit">소속</div>
						<div class="form-con">
							<input type="text" name="presenter_org" id="presenter_org" class="form-item" value="{{ $abstract->presenter_org ?? '' }}">
						</div>
					</li>
					<li class="n2">
						<div class="form-tit">이메일</div>
						<div class="form-con">
							<input type="text" name="presenter_email" id="presenter_email" class="form-item" value="{{ $abstract->presenter_email ?? '' }}">
						</div>
						<div class="form-tit">휴대폰 번호</div>
						<div class="form-con">
							<input type="text" name="presenter_phone" id="presenter_phone" class="form-item" value="{{ $abstract->presenter_phone ?? '' }}" maxlength="13" phoneHyphen></div>
					</li>
				</ul>
			</div>
		</li>
		<li>
			<div class="form-con bg-gray">
				<div class="checkbox-wrap cst">
					<label class="checkbox-group">
						<input type="checkbox" id="same-presenter" @checked(
							($abstract->presenter_name ?? '') != ''
							&& ($abstract->presenter_name ?? '') == ($abstract->corresponding_name ?? '')
							&& ($abstract->presenter_org ?? '') == ($abstract->corresponding_org ?? '')
							&& ($abstract->presenter_email ?? '') == ($abstract->corresponding_email ?? '')
							&& ($abstract->presenter_phone ?? '') == ($abstract->corresponding_phone ?? '')
						)> 발표자와 정보가 동일한 경우 체크해주세요.</label>
				</div>
			</div>
		</li>
		<li>
			<div class="form-tit active"><strong class="required">*</strong> 교신저자 정보</div>
			<div class="form-con">
				<ul class="write-wrap">
					<li class="n2">
						<div class="form-tit">성명</div>
						<div class="form-con">
							<input type="text" name="corresponding_name" id="corresponding_name" class="form-item" value="{{ $abstract->corresponding_name ?? '' }}">
						</div>
						<div class="form-tit">소속</div>
						<div class="form-con">
							<input type="text" name="corresponding_org" id="corresponding_org" class="form-item" value="{{ $abstract->corresponding_org ?? '' }}">
						</div>
					</li>
					<li class="n2">
						<div class="form-tit">이메일</div>
						<div class="form-con">
							<input type="text" name="corresponding_email" id="corresponding_email" class="form-item" value="{{ $abstract->corresponding_email ?? '' }}">
						</div>
						<div class="form-tit">휴대폰 번호</div>
						<div class="form-con">
							<input type="text" name="corresponding_phone" id="corresponding_phone" class="form-item" value="{{ $abstract->corresponding_phone ?? '' }}" maxlength="13" phoneHyphen>
						</div>
					</li>
				</ul>
			</div>
		</li>
	</ul>
	</div>
	<div class="info-box type-abst-guide">
		<div class="text-skyblue">
			<img src="{{ asset('assets/event/image/sub/ic_abst_info.png') }}" alt=""> 초록 관련 공지는 초록 발표자에게만 안내됩니다.(안내 메일, 문자 등)
		</div>
	</div>
	<div class="help-text text-red">
		<img src="{{ asset('assets/event/image/sub/ic_check_red.png') }}" alt="" class="ic-check"> 발표자를 포함한 저자 소속의 수를 선택해 주세요.
	</div>
	<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit active">
				소속
				<div class="mt-10">
					<select id="aff-count" class="form-item w-10p">
						@for($i = 1; $i <= $config['person_max']; $i++)
							<option value="{{ $i }}" @selected(count($affiliations) == $i)>{{ $i }}</option>
						@endfor
					</select>
				</div>
			</div>
			<div class="form-con">
				<div class="inner-table-wrap scroll-x touch-help">
					<table class="cst-table">
						<caption class="hide">저자 정보</caption>
						<colgroup>
							<col style="width: 10%;">
							<col>
							<col style="width: 12%;">
						</colgroup>
						<thead>
							<tr>
								<th scope="col">번호</th>
								<th scope="col">소속</th>
								<th scope="col">관리</th>
							</tr>
						</thead>
						<tbody id="aff-body">
							@foreach($affiliations as $row)
								<tr>
									<td class="row-no">{{ $loop->iteration }}</td>
									<td class="text-left">
										<div class="form-group n2">
											<input type="text" class="form-item aff" placeholder="Affiliation" value="{{ $row['affiliation'] ?? '' }}">
											<input type="text" class="form-item dept" placeholder="Department" value="{{ $row['department'] ?? '' }}">
										</div>
									</td>
									<td>
										<a href="javascript:void(0);" class="btn-arrow top aff-up"></a>
										<a href="javascript:void(0);" class="btn-arrow bottom aff-down"></a>
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
					<template id="aff-row">
						<tr>
							<td class="row-no"></td>
							<td class="text-left">
								<div class="form-group n2">
									<input type="text" class="form-item aff" placeholder="Affiliation">
									<input type="text" class="form-item dept" placeholder="Department">
								</div>
							</td>
							<td>
								<a href="javascript:void(0);" class="btn-arrow top aff-up"></a>
								<a href="javascript:void(0);" class="btn-arrow bottom aff-down"></a>
							</td>
						</tr>
					</template>
				</div>
			</div>
		</li>
	</ul>
</div>
<div class="help-text text-red mt-40 mb-10">
	<img src="{{ asset('assets/event/image/sub/ic_check_red.png') }}" alt="" class="ic-check"> 발표자, 교신저자를 포함한 모든 저자의 숫자를 선택해 주세요. 번호는 저자 게재 순서입니다.
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit active">
				저자 정보
				<div class="mt-10">
					<select id="author-count" class="form-item w-10p">
						@for($i = 1; $i <= $config['person_max']; $i++)
							<option value="{{ $i }}" @selected(count($authors) == $i)>{{ $i }}</option>
						@endfor
					</select>
				</div>
			</div>
			<div class="form-con">
				<div class="inner-table-wrap scroll-x touch-help">
					<table class="cst-table">
						<caption class="hide">저자 정보</caption>
						<colgroup>
							<col style="width: 10%;">
							<col>
							<col>
							<col style="width: 12%;">
							<col style="width: 25%;">
							<col style="width: 12%;">
						</colgroup>
						<thead>
							<tr>
								<th scope="col">번호</th>
								<th scope="col">First Name</th>
								<th scope="col">Last Name</th>
								<th scope="col">Presenter</th>
								<th scope="col">Affiliation</th>
								<th scope="col">관리</th>
							</tr>
						</thead>
						<tbody id="author-body">
							@foreach($authors as $row)
								<tr>
									<td class="row-no">{{ $loop->iteration }}</td>
									<td>
										<input type="text" class="form-item first" placeholder="First Name" value="{{ $row['first'] ?? '' }}"></td>
									<td>
										<input type="text" class="form-item last" placeholder="Last Name" value="{{ $row['last'] ?? '' }}"></td>
									<td>
										<div class="radio-wrap cst text-center">
											<label class="radio-group empty">
												<input type="radio" name="presenter_pick" @checked(($row['presenter'] ?? '') == 'Y')></label>
										</div>
									</td>
									<td class="text-left">
										<div class="form-group n2">
											<select class="form-item aff1"><option value="">선택</option></select>
											<select class="form-item aff2"><option value="">선택</option></select>
										</div>
									</td>
									<td>
										<a href="javascript:void(0);" class="btn-arrow top author-up"></a>
										<a href="javascript:void(0);" class="btn-arrow bottom author-down"></a>
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
					<template id="aff-option">
						<option value=""></option>
					</template>
					<template id="author-row">
						<tr>
							<td class="row-no"></td>
							<td>
								<input type="text" class="form-item first" placeholder="First Name"></td>
							<td>
								<input type="text" class="form-item last" placeholder="Last Name"></td>
							<td>
								<div class="radio-wrap cst text-center">
									<label class="radio-group empty">
										<input type="radio" name="presenter_pick"></label>
								</div>
							</td>
							<td class="text-left">
								<div class="form-group n2">
									<select class="form-item aff1"><option value="">선택</option></select>
									<select class="form-item aff2"><option value="">선택</option></select>
								</div>
							</td>
							<td>
								<a href="javascript:void(0);" class="btn-arrow top author-up"></a>
								<a href="javascript:void(0);" class="btn-arrow bottom author-down"></a>
							</td>
						</tr>
					</template>
				</div>
			</div>
		</li>
	</ul>
</div>
<div class="sub-tit-wrap">
	<h4 class="sub-tit">초록본문</h4>
</div>
<div class="write-wrap">
	<ul>
		<li>
			<div class="form-tit">
				<strong class="required">*</strong> 초록제목
			</div>
			<div class="form-con">
				<input type="text" name="subject" id="subject" class="form-item" value="{{ $abstract->subject ?? '' }}">
			</div>
		</li>
		<li>
			<div class="form-tit text-left">
				<p> 본문 작성순서는 목적,방법,결과,결론 으로 구분하여 공란 포함 <strong class="text-red">글자크기 10pt, A4용지는 한 장 이내</strong>로 작성하여 주십시오. </p>
				<div class="form-group full-right">
					<input type="text" id="body-count" class="form-item w-10p" value="0" readonly> / {{ $config['content_max'] }}자
				</div>
			</div>
		</li>
		@foreach($config['content_section'] as $no => $label)
			<li id="content{{ $no }}-field" tabindex="-1">
				<div class="form-tit">
					<strong class="required">*</strong> {{ $label }}
				</div>
				<div class="form-con">
					<textarea name="content{{ $no }}" id="content{{ $no }}" class="tinymce">{{ $abstract->{'content'.$no} ?? '' }}</textarea>
				</div>
			</li>
		@endforeach
	</ul>
</div>
@if(empty($isAdmin) && empty($revise))
	<div class="sub-tit-wrap">
		<h4 class="sub-tit">개인정보 수집 및 활용 동의</h4>
	</div>
	<div class="term-wrap scroll-y">
		<div class="term-conbox">
			<ul class="list-type list-type-dot">
				<li>
					<span class="fw-500">수집 및 활용처 :</span> <strong>{{ config('app.name') }}</strong>
				</li>
				<li>
					<span class="fw-500">이용목적 :</span> 학술대회 초록접수 관한 사전·사후관리, 공지사항 전달 등 커뮤니케이션 및 기타 업무처리에 필요한 동의·철회 등 의사확인, 업무위탁, 범령 등에서 정하는 바에 따른 자료제공, 기타 업무처리
				</li>
				<li>
					<span class="fw-500">이용항목 :</span> 국문 이름, 소속, 연락처, 이메일 등
				</li>
				<li>
					<span class="fw-500">보유 및 이용기간 :</span> 학술대회 홈페이지 오픈 일시부터 본 학회 폐업시까지. 단, 학회가 새로운 조직을 개설 또는 변경 후 개인정보의 파기를 하지 않고 개설자가 보유 이용할 수 있고, 개설자가 개설 또는 변경한 조직으로 개인정보를 이관하여 이용할 수 있습니다.
				</li>
				<li>학회는 개인정보를 포함한 학회내 데이터베이스의 변환 및 복구, 회원관리업무 등 일부 업무를 위탁할 수 있으며, 위탁한 업무의 수행을 위하여 필요한 최소한의 개인정보를 해당 업체나 기관에 제공할 수 있습니다.</li>
				<li>본 수집 및 활용동의에 미동의 하실 초록접수를 하실 수 없습니다</li>
			</ul>
		</div>
	</div>
	<div class="checkbox-wrap cst type-abst">
		<label class="checkbox-group">
		<input type="checkbox" name="privacy" id="privacy" value="Y">개인정보 취급 방침에 동의합니다.</label>
	</div>
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">자동화 프로그램 입력 방지</h3>
	</div>
	<div class="write-wrap">
		<ul>
			<li>
				<div class="form-con">
					<p class="text-red help-text mb-10">* 정보 보안을 위해 아래 적힌 문자를 입력하신 후 등록 가능합니다.</p>
					@include('components.captcha')
				</div>
			</li>
		</ul>
	</div>
@endif
