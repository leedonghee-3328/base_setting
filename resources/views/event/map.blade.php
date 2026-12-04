@extends('event.layout')

@section('contents')
	<div class="map-conbox">
		<div class="map-wrap">
			<img src="{{ asset('assets/event/image/sub/img_map.png') }}" alt="">
		</div>
		<div class="bg-box type-inqury type-map">
			<strong class="tit">
				<img src="{{ asset('assets/event/image/sub/ic_map_info.png') }}" alt=""> 코엑스 그랜드볼룸 103호
			</strong>
			<ul>
				<li>서울특별시 강남구 영동대로 513(삼성동, 코엑스)</li>
			</ul>
		</div>
	</div>
@endsection