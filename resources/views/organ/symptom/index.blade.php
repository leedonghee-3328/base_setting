@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<ul class="organ-intro-list">
				@foreach($menu['sub']['M4']['S2']['child'] as $key => $child)
					@php
						$label = e($child['name']);
						$label = str_replace(
							['귀가 아프고 고름이 나와요', '귀에 벌레가 들어갔어요'],
							['귀가 아프고<br>고름이 나와요', '귀에 벌레가<br>들어갔어요'],
							$label
						);
					@endphp
					<li>
						<a href="{{ route('symptom.show', ['code' => $key]) }}">
							<span class="more"></span>{!! $label !!}
						</a>
					</li>
				@endforeach
			</ul>
		</div>
	</article>
@endsection
