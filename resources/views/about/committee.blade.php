@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include('about.tab')

			<div class="sub-tab-wrap">
				<ul class="sub-tab-menu type-committee js-tab-menu">
					<li class="on"><a href="javascript:;">기획위원회</a></li>
					<li><a href="javascript:;">보험위원회</a></li>
					<li><a href="javascript:;">학술위원회</a></li>
					<li><a href="javascript:;">의무위원회</a></li>
					<li><a href="javascript:;">간행위원회</a></li>
					<li><a href="javascript:;">교육위원회 1</a></li>
					<li><a href="javascript:;">교육위원회 2</a></li>
					<li><a href="javascript:;">국제위원회</a></li>
					<li><a href="javascript:;">수련위원회</a></li>
					<li><a href="javascript:;">연구위원회</a></li>
					<li><a href="javascript:;">정보위원회</a></li>
				</ul>
			</div>

			@include('about.committee-panel', ['title' => '기획위원회', 'open' => true, 'chair' => true])
			@include('about.committee-panel', ['title' => '보험위원회'])
			@include('about.committee-panel', ['title' => '학술위원회'])
			@include('about.committee-panel', ['title' => '의무위원회'])
			@include('about.committee-panel', ['title' => '간행위원회'])
			@include('about.committee-panel', ['title' => '교육위원회 1'])
			@include('about.committee-panel', ['title' => '교육위원회 2'])
			@include('about.committee-panel', ['title' => '국제위원회'])
			@include('about.committee-panel', ['title' => '수련위원회'])
			@include('about.committee-panel', ['title' => '연구위원회'])
			@include('about.committee-panel', ['title' => '정보위원회'])
		</div>
	</article>
@endsection
