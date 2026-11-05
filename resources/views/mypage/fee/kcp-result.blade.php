@extends('layouts.popup-layout')

@section('contents')
@endsection

@section('addScript')
	<script>
		alert(@json($message ?? '결제 처리에 실패했습니다.'));
		if (window.parent && window.parent !== window) {
			window.parent.location.reload();
		} else if (window.opener) {
			window.opener.location.reload();
			window.close();
		} else {
			location.href = @json(route('mypage.fee'));
		}
	</script>
@endsection
