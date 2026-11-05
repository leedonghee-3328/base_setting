<?php

namespace App\Services\Board;

use App\Models\Board;
use App\Models\BoardFile;
use App\Models\BoardCounter;
use App\Services\AppServices;
use Illuminate\Http\Request;

/**
 * Class BoardServices
 * @package App\Services
 */
class BoardServices extends AppServices
{
	// 공지 목록
	private function getNoticeList($code)
	{
		$noticeQuery = Board::where([
			'code' => $code,
			'notice' => 'Y'
		])
			->withCount('files')
			->orderByDesc('sid');

		if (!isAdmin()) {
			$noticeQuery->where('hide', 'N');
		}

		return $noticeQuery->limit('10');
	}

	// 게시판 코드 조건
	private function applyBoardCode($query, string $code, array $boardConfig)
	{
		$gubunItem = $boardConfig['gubun']['item'] ?? [];
		$shared = !empty($boardConfig['use']['gubun']) && array_key_exists($code, $gubunItem);

		if (!$shared) {
			return $query->where('code', $code);
		}

		return $query->where(function ($inner) use ($code) {
			$inner->where('code', $code)
				->orWhere('gubun', 'like', '%|'.$code.'|%');
		});
	}

	// 목록 표시값
	private function attachBoardView($list, string $code, array $boardConfig)
	{
		$this->data['showCategory'] = !empty($boardConfig['use']['category']);

		$fill = function ($row) use ($code, $boardConfig) {
			$this->fillBoardRow($row, $code, $boardConfig);

			return $row;
		};

		$list->getCollection()->transform($fill);
		if (!empty($this->data['notice_list'])) {
			$this->data['notice_list']->transform($fill);
		}
	}

	// 게시글 표시값
	private function fillBoardRow($row, string $code, array $boardConfig)
	{
		$fallback = $code == 'album' ? 'assets/image/board/gallery/no_image.png' : 'assets/image/board/brochure/no_image.png';
		$row->yearText = !empty($row->event_sDate) ? $row->event_sDate->format('Y') : '';
		$row->listYear = $row->yearText != '' ? $row->yearText : (!empty($row->created_at) ? $row->created_at->format('Y') : '');
		$row->thumbUrl = asset(empty($row->thumbnail_realfile) ? $fallback : $row->thumbnail_realfile);
		$row->openUrl = !empty($row->link_url) ? $row->link_url : 'javascript:;';
		if ($code == 'webzine' && !empty($row->link_url)) {
			$row->openUrl = route('board.link', ['code' => $code, 'sid' => $row->sid]);
		}
		$row->homeUrl = !empty($row->link_url) ? $row->link_url : route('board.view', ['code' => $code, 'sid' => $row->sid]);
		$this->fillEventDate($row);
	}

	// 행사 일정 표시
	private function fillEventDate($row)
	{
		$start = $row->event_sDate;
		$end = ($row->date_type == 'L' && !empty($row->event_eDate)) ? $row->event_eDate : null;
		$row->eventMonth = !empty($start) ? $start->format('n').'월' : '';
		$row->eventDate = '';
		$row->listPeriod = '';
		$row->gcalUrl = '';
		if (empty($start)) {
			return;
		}

		$row->eventDate = $this->eventRangeText($row, $start, $end);
		$row->listPeriod = $this->eventListPeriod($row, $start, $end);
		$row->gcalUrl = $this->googleCalendarUrl($row, $start, $end);
	}

	// 시간 표기
	private function eventTimeParen($row, string $column)
	{
		$time = $this->eventTimeText($row, $column);
		if ($time == '') {
			return '';
		}

		return ' ('.$time.')';
	}

	// 목록용 일정
	private function eventListPeriod($row, $start, $end)
	{
		$text = $start->format('Y-m-d');
		if (empty($end)) {
			return $text;
		}
		$text .= ' ~ ';
		if ($start->format('Ym') == $end->format('Ym')) {
			$text .= $end->format('d');
		} elseif ($start->format('Y') == $end->format('Y')) {
			$text .= $end->format('m-d');
		} else {
			$text .= $end->format('Y-m-d');
		}

		return $text;
	}

	// 상세용 일정
	private function eventRangeText($row, $start, $end)
	{
		$startText = $start->format('j').'일('.getYoil($start->format('Y-m-d')).')';
		if (empty($end)) {
			return $startText;
		}

		$endDay = $end->format('j').'일('.getYoil($end->format('Y-m-d')).')';
		if ($start->format('Ym') == $end->format('Ym')) {
			return $startText.' - '.$endDay;
		}

		return $startText.' – '.$end->format('n').'월 '.$endDay;
	}

	// 시간 포함 여부
	private function eventHasTime($row, string $column)
	{
		return (bool) preg_match('/\d{2}:\d{2}/', (string) $row->getRawOriginal($column));
	}

	// 구글 캘린더 링크
	private function googleCalendarUrl($row, $start, $end)
	{
		$finish = !empty($end) ? $end->copy() : $start->copy();
		$timed = $this->eventHasTime($row, 'event_sDate') || (!empty($end) && $this->eventHasTime($row, 'event_eDate'));
		if ($timed) {
			$dates = $start->format('Ymd\THis').'/'.$finish->format('Ymd\THis');
		} else {
			$dates = $start->format('Ymd').'/'.$finish->copy()->addDay()->format('Ymd');
		}

		$details = trim(html_entity_decode(strip_tags((string) $row->contents)));
		if (mb_strlen($details) > 800) {
			$details = mb_substr($details, 0, 800);
		}

		return 'https://calendar.google.com/calendar/render?action=TEMPLATE&text='
			.rawurlencode($row->subject)
			.'&dates='.$dates
			.'&location='.rawurlencode($row->place ?? '')
			.'&details='.rawurlencode($details);
	}

	// 갤러리 이미지
	private function galleryImages($board)
	{
		$images = [];
		if (!empty($board->thumbnail_realfile)) {
			$src = asset($board->thumbnail_realfile);
			$images[] = ['src' => $src, 'down' => $src];
		}
		foreach ($board->files as $file) {
			$images[] = ['src' => asset($file->realfile), 'down' => $file->downloadUrl()];
		}
		if (empty($images)) {
			$images[] = ['src' => asset('assets/image/board/gallery/no_image.png'), 'down' => ''];
		}

		return $images;
	}

	// 웹진 년도는 별도 컬럼 없이 boards.event_sDate에 YYYY-01-01로 저장한다.
	private function webzineYear($board)
	{
		if (!empty($board->event_sDate)) {
			return $board->event_sDate->format('Y');
		}

		return date('Y');
	}

	// 웹진 년도 목록
	private function webzineYears($board)
	{
		$max = (int) date('Y');
		$min = 2019;
		$selected = (int) $this->webzineYear($board);
		if ($selected > $max) {
			$max = $selected;
		}
		if ($selected > 0 && $selected < $min) {
			$min = $selected;
		}

		$years = [];
		for ($year = $max; $year >= $min; $year--) {
			$years[] = $year;
		}

		return $years;
	}

	// 웹진 썸네일 확인
	private function checkWebzineThumbnail(Request $request)
	{
		if ($request->code != 'webzine' || empty($request->file('thumbnail'))) {
			return null;
		}

		$ext = strtolower($request->file('thumbnail')->getClientOriginalExtension());
		if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
			return $this->buildAlert('이미지 파일만 업로드 가능합니다.');
		}

		return null;
	}

	// 선택된 구분
	private function selectedGubun($board)
	{
		if (!empty($board->sid)) {
			return array_values(array_filter(explode('|', (string) ($board->gubun ?? ''))));
		}

		$code = (string) request()->code;
		$items = getConfig('board')[$code]['gubun']['item'] ?? [];
		if (array_key_exists($code, $items)) {
			return [$code];
		}

		return [];
	}

	// 상세 일정 문구
	private function eventViewDateText($board)
	{
		if (empty($board->event_sDate)) {
			return '';
		}

		$start = $board->event_sDate;
		$text = $start->format('Y.m.d');
		if ($board->date_type != 'L' || empty($board->event_eDate)) {
			return $text;
		}

		$end = $board->event_eDate;
		$text .= ' ~ ';
		if ($start->format('Y') != $end->format('Y')) {
			$text .= $end->format('Y.m.d');
		} elseif ($start->format('m') != $end->format('m')) {
			$text .= $end->format('m.d');
		} else {
			$text .= $end->format('d');
		}

		return $text;
	}

	// 일정 날짜
	private function eventDateText($board, string $column)
	{
		if (empty($board->{$column})) {
			return '';
		}

		return $board->{$column}->format('Y-m-d');
	}

	// 일정 시간
	private function eventTimeText($board, string $column)
	{
		if (empty($board) || !$this->eventHasTime($board, $column)) {
			return '';
		}

		return $board->{$column}->format('H:i');
	}

	// 일정 기간 조건
	private function applyEventRange($query, $year, $month)
	{
		$monthNum = (int) $month;
		$rangeStart = \Carbon\Carbon::create((int) $year, $monthNum > 0 ? $monthNum : 1, 1)->startOfDay();
		$rangeEnd = \Carbon\Carbon::create((int) $year, $monthNum > 0 ? $monthNum : 12, 1)->endOfMonth();
		$from = $rangeStart->toDateString();
		$to = $rangeEnd->toDateTimeString();

		$query->where(function ($inner) use ($from, $to) {
			$inner->whereBetween('event_sDate', [$from, $to])
				->orWhere(function ($long) use ($from, $to) {
					$long->where('date_type', 'L')
						->where('event_sDate', '<=', $to)
						->where('event_eDate', '>=', $from);
				});
		});
	}

	// 저장 후 이동 주소
	private function afterSaveUrl($board)
	{
		$code = request()->code;
		$boardConfig = getConfig('board')[$code] ?? [];
		$skin = $boardConfig['skin'] ?? '';
		if ($skin == 'event' || $skin == 'conference' || $skin == 'gallery') {
			return route('board.view', ['code' => $code, 'sid' => $board->sid]);
		}

		$params = ['code' => $code];
		if (!empty($boardConfig['use']['category']) && !empty(request()->category)) {
			$params['category'] = request()->category;
		}
		$page = $this->listPageFor($board, $boardConfig);
		if ($page > 1) {
			$params['page'] = $page;
		}

		return route('board', $params);
	}

	// 저장된 글이 들어가는 목록 페이지
	private function listPageFor($board, array $boardConfig)
	{
		$perPage = (int) ($boardConfig['paginate'] ?? 10);
		if ($perPage < 1) {
			$perPage = 10;
		}
		if (!empty($boardConfig['use']['notice']) && ($board->notice ?? '') == 'Y') {
			return 1;
		}

		$query = $this->applyBoardCode(Board::query(), $board->code, $boardConfig);
		if (!isAdmin()) {
			$query->where('hide', 'N');
		}
		if (!empty($boardConfig['use']['notice'])) {
			$query->where(function ($inner) {
				$inner->where('notice', '!=', 'Y')->orWhereNull('notice');
			});
		}
		if (!empty($boardConfig['use']['category']) && !empty(request()->category)) {
			$query->where('category', request()->category);
		}

		if ($board->code == 'webzine') {
			$ahead = (clone $query)->where(function ($inner) use ($board) {
				$inner->where('event_sDate', '>', $board->event_sDate)
					->orWhere(function ($same) use ($board) {
						$same->where('event_sDate', $board->event_sDate)
							->where('sid', '>', $board->sid);
					});
			})->count();
		} elseif (!empty($boardConfig['use']['date'])) {
			$ahead = (clone $query)->where('event_sDate', '>', $board->event_sDate)->count();
		} else {
			$ahead = (clone $query)->where('sid', '>', $board->sid)->count();
		}

		return (int) floor($ahead / $perPage) + 1;
	}

	// 게시글 목록
	public function listService(Request $request)
	{
		$code = $request->code;
		$category = $request->category;
		$search = $request->search;
		$keyword = $request->keyword;
		$boardConfig = getConfig("board")[$code];

		if (($boardConfig['skin'] ?? '') == 'event') {
			return $this->eventSchedule($request);
		}

		$categories = $boardConfig['category']['item'] ?? [];
		if (($boardConfig['skin'] ?? '') == 'accordion' && !isset($categories[$category])) {
			$category = (string) array_key_first($categories);
			$request->merge(['category' => $category]);
			$request->query->set('category', $category);
		}
		if (empty($boardConfig['use']['category'])) {
			$category = null;
		}

		$posts = Board::withCount('files');
		if (($boardConfig['skin'] ?? '') == 'accordion') {
			$posts->with('files');
		}

		$query = $this->applyBoardCode($posts, $code, $boardConfig);

		if ($code == 'webzine') {
			// event_sDate는 웹진 년도(YYYY-01-01). 최신 년도가 먼저 온다.
			$query->orderByDesc('event_sDate')->orderByDesc('sid');
		} elseif (!empty($boardConfig['use']['date'] ?? null)) {
			$query->orderByDesc('event_sDate');
		} else {
			$query->orderByDesc('sid');
		}

		if (!empty($category)) {
			$query->where('category', $category);
		}
		if (!isAdmin()) {
			$query->where('hide', 'N');
		}

		if (!empty($search) && !empty($keyword)) {
			switch ($search) {
				case 'subject/contents':
					$query->where(function ($q) use ($keyword) {
						$q->where('subject', 'like', "%{$keyword}%")
							->orWhere('contents', 'like', "%{$keyword}%");
					});
					break;

				default:
					$query->where($search, 'like', "%{$keyword}%");
					break;
			}
		}

		// 게시판 공지 사항 사용시 공지사항 리스트 추가 & 공지사항 제외하고 리스트 뽑기
		if ($boardConfig['use']['notice']) {
			$noticeQuery = $this->getNoticeList($code);

			if (!empty($category)) {
				$noticeQuery->where('category', $category);
			}

			$this->data['notice_list'] = $noticeQuery->get();
			$query->whereNotIn('sid', $this->data['notice_list']->pluck('sid'));
		}

		$list = $query->paginate($boardConfig['paginate'])->withQueryString();
		$this->data['list'] = setListSeq($list);
		$this->attachBoardView($this->data['list'], $code, $boardConfig);

		return $this->data;
	}

	// 행사 일정
	public function eventSchedule(Request $request)
	{
		$code = $request->code;
		$year = $request->year ?? now()->format('Y');
		$month = $request->month ?? '';
		$gubun = $request->gubun ?? '';
		$category = $request->category;
//        $minYear = now()->subYear(2)->format('Y');
//        $maxYear = now()->addYear(2)->format('Y');
		$minYear = ($year - 2);
		$maxYear = ($year + 2);

		$boardConfig = getConfig("board")[$code];

		$query = $this->applyBoardCode(Board::withCount('files'), $code, $boardConfig)->orderBy('event_sDate');

		if (!isAdmin()) {
			$query->where('hide', 'N');
		}

		$this->applyEventRange($query, $year, $month);

		if (!empty($gubun)) {
			$query->where('gubun', $gubun);
		}
		if (!empty($boardConfig['use']['category']) && !empty($category)) {
			$query->where('category', $category);
		}

		$list = $query->paginate($boardConfig['paginate'])->withQueryString();
		$this->data['list'] = setListSeq($list);
		$this->attachBoardView($this->data['list'], $code, $boardConfig);

		$this->data['year'] = $year;
		$this->data['month'] = $month;
		$this->data['gubun'] = $gubun;
		$this->data['minYear'] = $minYear;
		$this->data['maxYear'] = $maxYear;

		return $this->data;
	}

	// 게시글 등록·수정 화면
	public function upsertService(Request $request)
	{
		$sid = $request->sid ?? null;
		$board = empty($sid) ? null : Board::withCount('files')->findOrFail($sid);
		$this->data['board'] = $board;
		$this->data['popup'] = $board->popups ?? null;
		$this->data['webzineYear'] = $this->webzineYear($board);
		$this->data['webzineYears'] = $this->webzineYears($board);
		$this->data['selectedGubun'] = $this->selectedGubun($board);
		$this->data['eventStart'] = $this->eventDateText($board, 'event_sDate');
		$this->data['eventEnd'] = $this->eventDateText($board, 'event_eDate');
		$this->data['eventStartTime'] = $this->eventTimeText($board, 'event_sDate');
		$this->data['eventEndTime'] = $this->eventTimeText($board, 'event_eDate');

		return $this->data;
	}

	// 외부 링크 이동
	public function linkService(Request $request)
	{
		$board = Board::where('code', $request->code)->find($request->sid);
		if ($request->code != 'webzine' || empty($board) || empty($board->link_url) || !preg_match('#^https?://#i', $board->link_url)) {
			return redirect()->route('board', ['code' => $request->code]);
		}
		if (!isAdmin() && $board->hide == 'Y') {
			return redirect()->route('board', ['code' => $request->code]);
		}

		$this->data['board'] = $board;
		$this->refCounter($request);

		return redirect()->away($board->link_url);
	}

	// 게시글 상세
	public function viewService(Request $request)
	{
		$board = Board::with('files')->withCount('files')->findOrFail($request->sid);
		$boardConfig = getConfig('board')[$request->code];
		$board->eventViewDate = $this->eventViewDateText($board);
		$this->data['board'] = $board;
		$this->data['images'] = $this->galleryImages($board);
		$this->refCounter($request);

		$nav = $this->applyBoardCode(Board::query(), $request->code, $boardConfig);
		if (!isAdmin()) {
			$nav->where('hide', 'N');
		}
		$this->data['prev'] = (clone $nav)->where('sid', '<', $board->sid)->orderByDesc('sid')->first();
		$this->data['next'] = (clone $nav)->where('sid', '>', $board->sid)->orderBy('sid')->first();

		return $this->data;
	}

	public function dataAction(Request $request)
	{
		switch ($request->case) {
			case 'board-create':
				return $this->boardCreate($request);

			case 'board-update':
				return $this->boardUpdate($request);

			case 'board-delete':
				return $this->boardDelete($request);

			case 'db-change':
				return $this->dbChange($request);

			case 'popup-preview':
				return $this->popupPreview($request);

			default:
				return notFoundRedirect();
		}
	}

	// 목록 주소
	private function listUrl()
	{
		$code = request()->code;
		$boardConfig = getConfig('board')[$code] ?? [];
		$params = ['code' => $code];
		if (!empty($boardConfig['use']['category']) && !empty(request()->category)) {
			$params['category'] = request()->category;
		}

		return route('board', $params);
	}

	// 게시글 등록
	private function boardCreate(Request $request)
	{
		if (!isAdmin()) {
			return denyRedirect();
		}

		$thumbnail = $this->checkWebzineThumbnail($request);
		if ($thumbnail) {
			return $thumbnail;
		}

		$this->transaction();

		try {
			$board = new Board();
			$board->setByData($request);
			$board->save();

			$this->dbCommit("게시글 등록");

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '게시글이 등록 되었습니다.',
				'location' => $this->ajaxActionLocation('replace', $this->afterSaveUrl($board)),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 게시글 수정
	private function boardUpdate(Request $request)
	{
		if (!isAdmin()) {
			return denyRedirect();
		}

		$thumbnail = $this->checkWebzineThumbnail($request);
		if ($thumbnail) {
			return $thumbnail;
		}

		$this->transaction();
		try {
			$board = Board::findOrFail($request->sid);
			$board->setByData($request);
			$board->update();

			$this->dbCommit('게시글 수정');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '게시글이 수정 되었습니다.',
				'location' => $this->ajaxActionLocation('replace', $this->afterSaveUrl($board)),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 게시글 삭제
	private function boardDelete(Request $request)
	{
		if (!isAdmin()) {
			return denyRedirect();
		}

		$this->transaction();

		try {
			$board = Board::findOrFail($request->sid);
			$board->delete();

			$this->dbCommit('게시글 삭제');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '게시글이 삭제 되었습니다.',
				'location' => $this->ajaxActionLocation('replace', $this->listUrl()),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 게시글 항목 변경
	private function dbChange(Request $request)
	{
		if (!isAdmin()) {
			return denyRedirect();
		}

		$this->transaction();

		try {
			$board = Board::findOrFail($request->sid);
			$board->{$request->column} = $request->value;
			$board->update();

			$this->dbCommit('게시글 부분 수정');

			return $this->returnJsonData('alert', [
				'case' => true,
				'msg' => '수정 되었습니다.',
				'location' => $this->ajaxActionLocation('reload'),
			]);
		} catch (\Exception $e) {
			return $this->dbRollback($e);
		}
	}

	// 팝업 미리보기
	private function popupPreview(Request $request)
	{
		$popupSkin = $request->popup_skin;
		if ($popupSkin == 'none' || $popupSkin == 'N') {
			return $this->buildAlert('팝업 템플릿이 없습니다.');
		}

		$files = [];

		if ($request->sid != 0) {
			foreach (BoardFile::where('bsid', $request->sid)->whereNotIn('sid', $request->plupload_file_del ?? [])->get() as $row) {
				$files[] = (object)['filename' => $row->filename, 'download' => $row->download];
			}
		}

		foreach ($request->plupload ?? [] as $key => $val) {
			$files[] = (object)['filename' => $val, 'download' => 0];
		}

		$this->data['board'] = (object)$request->all();
		$this->data['board']->files = $files;
		$this->data['board']->files_count = count($files);

		$this->data['popup'] = (object)[
			'width' => $request->width ?? 500,
			'height' => $request->height ?? 400,
			'position_x' => $request->position_x ?? 0,
			'position_y' => $request->position_y ?? 0,
			'popup_detail' => $request->popup_detail ?? '',
			'popup_link' => $request->popup_link ?? '',
			'popup_skin' => $popupSkin,
			'popup_contents' => ($request->popup_select == '1') ? $request->contents : $request->popup_contents,
		];

		$this->data['preview'] = true;
		$this->data['rolling'] = false;

		return $this->returnJsonData('append', [
			$this->ajaxActionHtml('body', view('common.board.popup.preview', $this->data)->render()),
		]);
	}

	// 조회수 증가
	private function refCounter(Request $request)
	{
		// ip 기준으로 조회수 하루에 한번씩
		$check = BoardCounter::whereRaw("DATE_FORMAT(created_at, '%Y%m%d') = ?", [now()->format('Ymd')])
			->where([
				'bsid' => $request->sid,
				'ip' => $request->ip()
			])->exists();


		if (!$check) {
			$boardCounter = new BoardCounter();
			$boardCounter->setByData($request);
			$boardCounter->save();

			$this->data['board']->increment('ref');
		}
	}
}
