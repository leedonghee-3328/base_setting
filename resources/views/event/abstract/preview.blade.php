@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	<div class="write-form-wrap type-abst">
		@if($entry->submit_status == $config['code']['submitted'])
			<div class="info-box type-regi-guide">
				<div>초록 접수번호 : <strong>{{ $entry->receipt_no }}</strong></div>
			</div>
		@endif
		<div class="sub-tit-wrap">
			<h4 class="sub-tit">초록정보</h4>
		</div>
		<div class="write-wrap">
			<ul>
				@if(!empty($entry->receipt_no))
					<li>
						<div class="form-tit">접수번호</div>
						<div class="form-con">{{ $entry->receipt_no }}</div>
					</li>
				@endif
				<li>
					<div class="form-tit">발표구분</div>
					<div class="form-con">
						<div class="radio-wrap cst">{{ $config['present_type'][$abstract->present_type] ?? '' }}</div>
					</div>
				</li>
			</ul>
		</div>
		<div class="write-wrap">
			<ul>
				<li>
					<div class="form-tit active">발표자 정보</div>
					<div class="form-con">
						<ul class="write-wrap">
							<li class="n2">
								<div class="form-tit">성명</div>
								<div class="form-con">{{ $abstract->presenter_name }}</div>
								<div class="form-tit">소속</div>
								<div class="form-con">{{ $abstract->presenter_org }}</div>
							</li>
							<li class="n2">
								<div class="form-tit">이메일</div>
								<div class="form-con">{{ $abstract->presenter_email }}</div>
								<div class="form-tit">휴대폰 번호</div>
								<div class="form-con">{{ $abstract->presenter_phone }}</div>
							</li>
						</ul>
					</div>
				</li>
				<li>
					<div class="form-con bg-gray">
						<div class="checkbox-wrap cst">
							<label class="checkbox-group">
								<input type="checkbox" disabled @checked(
									($abstract->presenter_name ?? '') == ($abstract->corresponding_name ?? '')
									&& ($abstract->presenter_org ?? '') == ($abstract->corresponding_org ?? '')
									&& ($abstract->presenter_email ?? '') == ($abstract->corresponding_email ?? '')
									&& ($abstract->presenter_phone ?? '') == ($abstract->corresponding_phone ?? '')
								)> 발표자와 정보가 동일한 경우 체크해주세요.
							</label>
						</div>
					</div>
				</li>
				<li>
					<div class="form-tit active">교신저자 정보</div>
					<div class="form-con">
						<ul class="write-wrap">
							<li class="n2">
								<div class="form-tit">성명</div>
								<div class="form-con">{{ $abstract->corresponding_name }}</div>
								<div class="form-tit">소속</div>
								<div class="form-con">{{ $abstract->corresponding_org }}</div>
							</li>
							<li class="n2">
								<div class="form-tit">이메일</div>
								<div class="form-con">{{ $abstract->corresponding_email }}</div>
								<div class="form-tit">휴대폰 번호</div>
								<div class="form-con">{{ $abstract->corresponding_phone }}</div>
							</li>
						</ul>
					</div>
				</li>
			</ul>
		</div>
		<div class="write-wrap">
			<ul>
				<li>
					<div class="form-tit active">소속</div>
					<div class="form-con">
						<div class="inner-table-wrap scroll-x touch-help">
							<table class="cst-table">
								<caption class="hide">저자 정보</caption>
								<colgroup>
									<col style="width: 10%;">
									<col>
								</colgroup>
								<thead>
									<tr>
										<th scope="col">번호</th>
										<th scope="col">소속</th>
									</tr>
								</thead>
								<tbody>
									@foreach($abstract->affiliations ?? [] as $row)
										<tr>
											<td>{{ $row['no'] ?? $loop->iteration }}</td>
											<td class="text-left">{{ $row['affiliation'] ?? '' }}, {{ $row['department'] ?? '' }}</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					</div>
				</li>
			</ul>
		</div>
		<div class="write-wrap">
			<ul>
				<li>
					<div class="form-tit active">저자 정보</div>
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
								</colgroup>
								<thead>
									<tr>
										<th scope="col">번호</th>
										<th scope="col">First Name</th>
										<th scope="col">Last Name</th>
										<th scope="col">Presenter</th>
										<th scope="col">Affiliation</th>
									</tr>
								</thead>
								<tbody>
									@foreach($abstract->authors ?? [] as $row)
										<tr>
											<td>{{ $row['no'] ?? $loop->iteration }}</td>
											<td>{{ $row['first'] ?? '' }}</td>
											<td>{{ $row['last'] ?? '' }}</td>
											<td>{{ ($row['presenter'] ?? '') == 'Y' ? 'Y' : '' }}</td>
											<td class="text-left">
												@foreach($abstract->affiliations ?? [] as $aff)
													@if((string) ($aff['no'] ?? '') == (string) ($row['aff1'] ?? '') && ($row['aff1'] ?? '') != '')
														{{ $row['aff1'] }}. {{ $aff['affiliation'] ?? '' }}, {{ $aff['department'] ?? '' }}
													@endif
												@endforeach
												@foreach($abstract->affiliations ?? [] as $aff)
													@if((string) ($aff['no'] ?? '') == (string) ($row['aff2'] ?? '') && ($row['aff2'] ?? '') != '')
														<br>{{ $row['aff2'] }}. {{ $aff['affiliation'] ?? '' }}, {{ $aff['department'] ?? '' }}
													@endif
												@endforeach
											</td>
										</tr>
									@endforeach
								</tbody>
							</table>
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
					<div class="form-tit">초록제목</div>
					<div class="form-con">{{ $abstract->subject }}</div>
				</li>
				@foreach($config['content_section'] as $no => $label)
					<li>
						<div class="form-tit">{{ $label }}</div>
						<div class="form-con">{!! $abstract->{'content'.$no} !!}</div>
					</li>
				@endforeach
			</ul>
		</div>
		@if(empty($lookup))
			<div class="info-box type-abst-guide">
				<div class="text-skyblue">
					<img src="{{ asset('assets/event/image/sub/ic_abst_info.png') }}" alt=""> 하단의 [최종 등록] 버튼을 클릭 해 주셔야 초록 접수가 완료 됩니다.
				</div>
			</div>
		@endif
		<div class="btn-wrap text-center">
			@if(!empty($canEdit))
				<a href="{{ route('event.abstract.form', ['code' => $conference->code, 'edit' => empty($lookup) ? 'draft' : 'lookup']) }}" class="btn btn-type1 btn-line color-type3">수정 <span class="icon right">〉</span></a>
			@endif
			@if(empty($lookup))
				<button type="button" id="abs-finish" class="btn btn-type1 color-type3">최종 등록 <span class="icon right">〉</span></button>
			@endif
		</div>
	</div>
@endsection

@section('addScript')
	<script>
		const dataUrl = '{{ route('event.abstract.data', ['code' => $conference->code]) }}';
		$(document).on('click', '#abs-finish', function () {
			callAjax(dataUrl, { case: 'finish' });
		});
	</script>
@endsection
