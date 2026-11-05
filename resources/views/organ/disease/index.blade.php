@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<ul class="organ-intro-list">
				@foreach($menu['sub']['M4']['S1']['child'] as $key => $child)
					<li>
						<a href="{{ route('disease.show', ['code' => $key]) }}">
							<span class="more"></span>{{ $child['name'] }}
						</a>
					</li>
				@endforeach
			</ul>
		</div>
	</article>
@endsection
