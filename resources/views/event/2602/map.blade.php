@extends('event.layout')

@section('contents')
	<div class="map-conbox">
		<div class="map-wrap">
			<img src="{{ asset('assets/event/image/sub/img_map.png') }}" alt="">
		</div>
		<div class="bg-box type-inqury type-map">
			<strong class="tit">
				<img src="{{ asset('assets/event/image/sub/ic_map_info.png') }}" alt=""> {{ $conference->place ?? '행사장' }}
			</strong>
			<ul>
				<li>{{ config('site.app.info.address') }}</li>
			</ul>
		</div>
	</div>
@endsection