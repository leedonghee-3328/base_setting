@extends('layouts.web-layout')

@section('addStyle')
	<link href="{{ asset('assets/css/board_notice.css') }}" rel="stylesheet">
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox search-hospital-conbox inner-layer">
			@include('organ.hospital-map')

			<div class="sch-wrap type-hospital">
				<form action="{{ route('hospital.index') }}" method="get">
					<fieldset>
						<legend class="hide">검색</legend>
						<div class="form-group">
							@if($region != '')
								<input type="hidden" name="region" value="{{ $region }}">
							@endif
							@if($district != '')
								<input type="hidden" name="district" value="{{ $district }}">
							@endif
							<input type="text" name="keyword" class="form-item sch-key" placeholder="병원명을 입력해주세요." value="{{ $keyword }}">
							<button type="submit" class="btn btn-sch">검색</button>
							<a href="{{ route('hospital.index') }}" class="btn btn-refresh"><i class="fa-solid fa-rotate-right"></i></a>
						</div>
					</fieldset>
				</form>
			</div>

			<div id="board" class="board-wrap board-notice-type1">
				@if(auth('web')->check())
					<div class="btn-wrap text-right">
						<a href="{{ route('hospital.write') }}" class="btn btn-board btn-write">등록</a>
					</div>
				@endif
				<div class="hospital-list-wrap mt-10">
					<ul class="search-result-list">
						@forelse($list as $row)
							<li>
								<div class="info-box">
									<ul>
										<li class="name">{{ $row->name }}</li>
										<li class="icon address">@if($row->zipcode != '')[{{ $row->zipcode }}] @endif{{ $row->address }}</li>
										<li class="icon tel">{{ $row->tel }}</li>
										@if($row->fax != '')
											<li class="icon fax">{{ $row->fax }}</li>
										@endif
									</ul>
								</div>
								@if(auth('web')->check() && isAdmin())
									<div class="btn-admin text-right">
										<a href="{{ route('hospital.write', ['sid' => $row->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
										<button type="button" class="btn btn-delete" data-sid="{{ $row->sid }}"><span class="hide">삭제</span></button>
									</div>
								@endif
							</li>
						@empty
							<li class="no-data">
								<img src="{{ asset('assets/image/board/notice/ic_nodata.png') }}" alt="">
								일치하는 검색 결과가 없습니다.
							</li>
						@endforelse
					</ul>
				</div>
				<div class="type2">
					{{ $list->links('pagination::custom') }}
				</div>
			</div>
		</div>
	</article>
@endsection

@section('addScript')
	<script>
		const hospitalIndex = '{{ route('hospital.index') }}';
		const hospitalRegion = '{{ $region }}';
		const hospitalDistrict = '{{ $district }}';

		const hospitalListUrl = (region, district) => {
			const params = new URLSearchParams();
			const keyword = $('.sch-key').val();

			if (region != '') {
				params.set('region', region);
			}
			if (district != '') {
				params.set('district', district);
			}
			if (!isEmpty(keyword)) {
				params.set('keyword', keyword);
			}

			const query = params.toString();

			return hospitalIndex + (query == '' ? '' : '?' + query);
		};

		const showHospitalMap = () => {
			if (hospitalRegion == '') {
				return;
			}

			$('.js-detail-map').hide();
			$('#detail-' + hospitalRegion).show();
			if (hospitalDistrict != '') {
				$('#detail-' + hospitalRegion).children('img').attr('src', '/assets/image/map/detail_' + hospitalDistrict + '.png');
			}
			setTimeout(function () {
				imgMap();
			}, 100);
		};

		$(function () {
			showHospitalMap();
		});

		$(document).on('mouseenter', '.js-map area', function () {
			const region = ($(this).attr('href') || '').replace('#', '');
			$('.js-map img').attr('src', '/assets/image/map/' + region + '.png').attr('alt', $(this).attr('title'));
		});

		$(document).on('click', '.js-map area', function (e) {
			e.preventDefault();
			const region = ($(this).attr('href') || '').replace('#', '');
			location.href = hospitalListUrl(region, '');
		});

		$(document).on('mouseenter', '.js-detail-map area', function () {
			const district = ($(this).attr('href') || '').replace('#', '');
			$(this).closest('.js-detail-map').children('img').attr('src', '/assets/image/map/detail_' + district + '.png').attr('alt', $(this).attr('title'));
		});

		$(document).on('click', '.js-detail-map area', function (e) {
			e.preventDefault();
			const district = ($(this).attr('href') || '').replace('#', '');
			const region = district.split('_')[0];
			location.href = hospitalListUrl(region, district);
		});

		$(document).on('click', '.btn-delete', function () {
			if (!confirm('삭제 하시겠습니까?')) {
				return false;
			}
			callAjax('{{ route('hospital.data') }}', {
				case: 'hospital-delete',
				sid: $(this).data('sid')
			});
		});
	</script>
@endsection
