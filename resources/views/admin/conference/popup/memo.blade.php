@extends('admin.layouts.popup-layout')

@section('contents')
	<div class="sub-tit-wrap">
		<h3 class="sub-tit">MEMO</h3>
	</div>

	<textarea id="entry-memo" class="form-item" style="width: 100%; height: 220px;">{{ $entry->memo }}</textarea>

	<div class="btn-wrap text-center" style="margin-top: 20px;">
		<button type="button" class="btn btn-type1 color-type1" id="memo-save">저장</button>
		<a href="javascript:window.close();" class="btn btn-type1 color-type3">닫기</a>
	</div>
@endsection

@section('addScript')
	<script>
		$('#memo-save').on('click', function () {
			callAjax('{{ route('conference.data') }}', {
				case: 'entry-memo',
				sid: '{{ $conference->sid }}',
				entry: '{{ $entry->sid }}',
				kind: '{{ $kind ?? 'reg' }}',
				memo: $('#entry-memo').val()
			});
		});
	</script>
@endsection
