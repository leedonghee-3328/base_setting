@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="selc-bar-box">
				<div class="tit">다른 질환정보 살펴보기</div>
				<select class="form-item js-organ-select">
					@foreach($menu['sub']['M4']['S1']['child'] as $key => $child)
						<option value="{{ route('disease.show', ['code' => $key]) }}" {{ $code == $key ? 'selected' : '' }}>{{ $child['name'] }}</option>
					@endforeach
				</select>
			</div>

			@include('organ.disease.content.' . strtolower($code))
		</div>
	</article>
@endsection

@section('addScript')
	<script>
		$(document).on('change', '.js-organ-select', function () {
			if ($(this).val()) {
				location.href = $(this).val();
			}
		});
	</script>
@endsection
