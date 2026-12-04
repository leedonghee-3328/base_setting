@extends('layouts.popup-layout')

@section('contents')
@endsection

@section('addScript')
	<script>
		alert(@json($message ?? '결제 처리에 실패했습니다.'));
		var nextUrl = @json($redirect ?? '/');
		var paid = {{ !empty($ok) ? 'true' : 'false' }};
		if (paid && window.parent && window.parent !== window) {
			window.parent.location.href = nextUrl;
		} else if (paid && window.opener) {
			window.opener.location.href = nextUrl;
			window.close();
		} else {
			location.href = nextUrl;
		}
	</script>
@endsection
