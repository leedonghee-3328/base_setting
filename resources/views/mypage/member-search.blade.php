@extends('layouts.web-layout')

@section('addStyle')
	<style>
		@media screen and (min-width: 769px) {
			.sch-mem-wrap .bbs-no { width: 8%; }
			.sch-mem-wrap .bbs-name { width: 14%; }
			.sch-mem-wrap .bbs-company { width: 28%; word-break: keep-all; }
			.sch-mem-wrap .bbs-phone { width: 18%; }
			.sch-mem-wrap .bbs-email { width: 32%; word-break: break-all; }
		}
	</style>
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="sch-mem-wrap">
				<div class="sch-wrap">
					<form id="member-search" action="{{ route('mypage.memberSearch') }}" method="get">
						<fieldset>
							<legend class="hide">검색</legend>
							<div class="form-group">
								<select name="field" class="form-item sch-cate">
									<option value="name" {{ $field == 'name' ? 'selected' : '' }}>성명</option>
									<option value="company" {{ $field == 'company' ? 'selected' : '' }}>근무처</option>
									<option value="email" {{ $field == 'email' ? 'selected' : '' }}>이메일</option>
								</select>
								<input type="text" name="keyword" class="form-item sch-key" placeholder="검색어를 입력하세요." value="{{ $keyword }}">
								<button type="submit" class="btn btn-sch">검색</button>
							</div>
						</fieldset>
					</form>
					@if(!$searched)
						<div class="sch-info">
							<p class="fw-500">
								원하시는 검색조건을 선택 및 검색어 입력 후 <span class="fw-600 text-skyblue">'검색'</span> 버튼을 클릭해 주세요.<br>
								대한청각학회 홈페이지 가입회원에 한해서만 검색이 됩니다.
							</p>
						</div>
					@endif
				</div>

				@if($searched)
					<div id="board">
						<ul class="board-list">
							@if($list->total() > 0)
								<li class="list-head">
									<div class="bbs-no n-bar">No</div>
									<div class="bbs-name n-bar">성명</div>
									<div class="bbs-company">근무처</div>
									<div class="bbs-phone">연락처</div>
									<div class="bbs-email">이메일</div>
								</li>
								@foreach($list as $row)
									<li>
										<div class="bbs-no n-bar">{{ $row->seq }}</div>
										<div class="bbs-name n-bar">{{ $row->name_kr }}</div>
										<div class="bbs-company">{{ $row->company_name != '' ? $row->company_name : $row->company_address }}</div>
										<div class="bbs-phone">
											@if($row->phone != '')
												<p>{{ $row->phone }}</p>
											@endif
										</div>
										<div class="bbs-email">
											@if($row->email != '')
												<a href="mailto:{{ $row->email }}">{{ $row->email }}</a>
											@endif
										</div>
									</li>
								@endforeach
							@else
								<li class="no-data text-center">
									<img src="{{ asset('assets/image/sub/img_mem_nodata.png') }}" alt="">
									일치하는 회원이 없습니다. <br>
									성명 또는 이메일을 다시 입력해주세요.
								</li>
							@endif
						</ul>

						@if($list->total() > 0)
							<div class="type2">
								{{ $list->links('pagination::custom') }}
							</div>
						@endif
					</div>
				@endif
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script>
		$('#member-search').on('submit', function () {
			if ($.trim($(this).find('[name="keyword"]').val()).length < 1) {
				alert('검색어는 최소 1글자 이상 입력해주세요.');
				return false;
			}
		});
	</script>
@endsection
