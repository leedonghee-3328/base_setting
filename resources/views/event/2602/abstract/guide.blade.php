@extends('event.layout')

@section('contents')
	@include('event.partial.tab')
	@include('event.partial.deadline')
	<div class="btn-wrap text-center">
		<a href="{{ route('event.abstract.form', ['code' => $conference->code]) }}" id="abs-go" class="btn btn-type1 color-type3">초록접수 바로가기 <span class="icon right">〉</span></a>
	</div>
	<div class="sub-tit-wrap">
		<h4 class="sub-tit">초록 작성 요령</h4>
	</div>
	<ul class="list-type list-type-dot pl-10">
		<li>초포스터 전시만 진행할 예정으로, 포스터만 접수 가능합니다. </li>
		<li>초록 및 색인 단어는 한글 작성을 원칙으로 하나, 영문 접수도 가능합니다.</li>
		<li>본문은 목적, 방법, 결과, 결론으로 작성해주세요. </li>
		<li>특수문자의 경우 에디터 내에서 선택 후 입력해주셔도 되고, 작성한 파일 그대로 복사하셔도 되지만 오류가 발생 할 수 있는 점 참고해주세요. <br>
			오류 발행 시 에디터 내에서 선택해주세요.
		</li>
		<li>입력 도중에 “미리보기”로 내용을 볼 수 있으며, 등록 완료 후 입력된 E-mail 주소로 접수번호 및 비밀번호가 발송됩니다.</li>
		<li class="text-red">접수번호 및 비밀번호는 초록조회 및 수정 시 필요합니다.</li>
	</ul>
@endsection

@section('addScript')
	<script>
		const absPhase = '{{ $phase }}';
		const absStaff = {{ !empty($staff) ? 'true' : 'false' }};
		$(document).on('click', '#abs-go', function (e) {
			if (!absStaff && absPhase != 'open' && absPhase != 'grace') {
				e.preventDefault();
				alert('초록 접수 기간이 아닙니다.');
			}
		});
	</script>
@endsection
