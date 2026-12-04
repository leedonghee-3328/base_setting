@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
	@include('layouts.include.sub-menu-wrap')

	<article class="sub-contents">
		<div class="sub-conbox inner-layer">
			<div class="bg-box text-center">
				<strong class="tit">{{ $user->name_kr ?? '' }}님</strong>
				<p>회원인증 후 결제 완료된 학술행사 등록 내역입니다.</p>
			</div>
			<ul class="box-list conf-list js-more-list">
				@forelse($list as $row)
					<li class="type2">
						<span class="conf-type">학술대회</span>
						<p class="tit">{{ $row->conference->name }}</p>
						<div class="conf-info">
							<p class="date">{{ optional($row->conference->event_start)->format('Y-m-d') }}</p>
							<div class="btn-wrap">
								<a href="{{ route('mypage.certiReceipt', ['sid' => $row->sid]) }}" class="btn btn-small color-type9 call-popup" data-popup_name="receipt-pop" data-width="600" data-height="700">영수증 출력 <span class="icon"><img src="/assets/image/sub/ic_print.png" alt=""></span></a>
							</div>
						</div>
					</li>
				@empty
					<li class="text-center">참석 내역이 없습니다.</li>
				@endforelse
			</ul>
			@if($list->isNotEmpty())
				<div class="btn-wrap">
					<button type="button" class="btn-more js-btn-more">
						더보기 <img src="/assets/image/sub/ic_btn_more.png" alt="">
					</button>
				</div>
			@endif
		</div>
	</article>
@endsection

@section('addScript')
@endsection
