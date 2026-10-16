@php
	$popupStyle = '';
	if (empty($rolling)) {
		$popupStyle = 'width: '.(int) $popup->width.'px; max-width: '.(int) $popup->width.'px;';
		if ((int) $popup->position_y > 0 || (int) $popup->position_x > 0) {
			$popupStyle .= ' margin-top: '.(int) $popup->position_y.'px; margin-left: '.(int) $popup->position_x.'px;';
		}
	}
@endphp
<div class="popup-contents" @if(!empty($board->sid)) id="board-popup-{{ $board->sid }}" @endif @if($popupStyle != '') style="{{ $popupStyle }}" @endif>
	<div class="popup-tit-wrap">
		<img src="/assets/image/common/popup_logo.png" alt="{{ config('app.name') }}">
	</div>
	<div class="scroll-y" @if(empty($rolling)) style="max-height: {{ (int) $popup->height }}px;" @endif>
		<div class="popup-conbox">
			<div class="popup-contit-wrap">
				<h2 class="popup-contit">{{ $board->subject }}</h2>
			</div>
			<div class="popup-con">
				{!! $popup->popup_contents !!}
			</div>
			@if(($board->files_count ?? count($board->files ?? [])) > 0)
				<div class="popup-attach-con">
					@foreach($board->files as $file)
						@php
							$fileUrl = method_exists($file, 'downloadUrl') ? $file->downloadUrl() : 'javascript:void(0);';
						@endphp
						<a href="{{ $fileUrl }}" @if($fileUrl != 'javascript:void(0);') target="_blank" @endif>{{ $file->filename }} (다운로드 : {{ $file->download ?? 0 }}회)</a>
					@endforeach
				</div>
			@endif
			@if(($popup->popup_detail ?? 'N') == 'Y' || !empty($board->link_url))
				<div class="btn-wrap text-center">
					@if(($popup->popup_detail ?? 'N') == 'Y' && !empty($popup->popup_link))
						<a href="{{ $popup->popup_link }}" class="btn btn-pop-more" target="_blank">자세히보기</a>
					@endif
					@if(!empty($board->link_url))
						<a href="{{ $board->link_url }}" class="btn btn-pop-link" target="_blank">바로가기</a>
					@endif
				</div>
			@endif
		</div>
	</div>
	@if(!empty($rolling))
		<div class="popup-footer">
			<a href="javascript:void(0);" class="btn-pop-today-close">[오늘하루 그만보기]</a>
			<a href="javascript:void(0);" class="btn full-right">닫기</a>
		</div>
	@else
		<div class="popup-footer text-right">
			<a href="javascript:void(0);" class="btn-pop-today-close">[오늘하루 그만보기]</a>
		</div>
	@endif
	<button type="button" class="btn btn-pop-close js-pop-close" aria-label="팝업 닫기"></button>
</div>
