@extends('layouts.web-layout')

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			@include('about.tab')

			@php
				$visibleGroups = $groups->filter(function ($group) {
					return $group->members->isNotEmpty();
				});
			@endphp

			@if($visibleGroups->isEmpty())
				<p>등록된 임원진이 없습니다.</p>
			@endif

			@foreach($visibleGroups as $group)
				@php
					$topMembers = [];
					$restMembers = [];
					foreach ($group->members as $member) {
						$level = $group->levelOf($member->position);
						if ($level == 1 || $level == 2) {
							$topMembers[] = ['member' => $member, 'level' => $level];
						} else {
							$restMembers[] = $member;
						}
					}
				@endphp

				@if(count($topMembers))
					<ul class="executive-list col3">
						@foreach($topMembers as $item)
							<li class="{{ $item['level'] == 1 ? 'president' : '' }}">
								<div class="img-wrap">
									<img src="{{ !empty($item['member']->photo_path) ? $item['member']->photo_path : asset('assets/image/sub/img_no_member.png') }}" alt="">
								</div>
								<div class="text-wrap">
									<div class="position">
										<span>{{ $item['member']->position }}</span>
									</div>
									<div class="detail">
										<span class="name">{{ $item['member']->name_kr }}</span>
										<span>{{ $item['member']->company }}</span>
									</div>
								</div>
							</li>
						@endforeach
					</ul>
				@endif

				@if(count($restMembers))
					<ul class="executive-list">
						@foreach($restMembers as $member)
							<li>
								<div class="img-wrap">
									<img src="{{ !empty($member->photo_path) ? $member->photo_path : asset('assets/image/sub/img_no_member.png') }}" alt="">
								</div>
								<div class="text-wrap">
									<div class="position">
										<span>{{ $member->position }}</span>
									</div>
									<div class="detail">
										<span class="name">{{ $member->name_kr }}</span>
										<span>{{ $member->company }}</span>
									</div>
								</div>
							</li>
						@endforeach
					</ul>
				@endif
			@endforeach
		</div>
	</article>
@endsection
