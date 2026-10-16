@php
	$pageSizes = $pageSizes ?? [20, 30, 50, 100];
@endphp
<select id="li_page" class="form-item">
	@foreach($pageSizes as $size)
		<option value="{{ $size }}" {{ $li_page == $size ? 'selected' : '' }}>{{ $size }}</option>
	@endforeach
</select>
개씩 보기
