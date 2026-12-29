@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include('layouts.include.sub-tit-wrap')
			@include('layouts.not_page')
		</div>
	</article>
@endsection
