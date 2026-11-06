<?php

namespace App\Services\Board;

use App\Models\Board;
use App\Models\Heart;
use App\Services\AppServices;
use Illuminate\Http\Request;

class BoardServices extends AppServices
{
	private $code;

	private $boardConfig;

	public function __construct()
	{
		$this->code = request()->code;
		$this->boardConfig = Board::getBoardConfig($this->code);
	}

	public function defaultQuery($withCount = false)
	{
		return Board::default($this->code, $withCount);
	}

	public function writingPermission(?Board $board = null)
	{
		$board ??= new Board();

		return $board->permissionCheck($this->code, Board::PERMISSION_WRITE);
	}

	private function listUrl()
	{
		$param = ['code' => $this->code];

		if (!empty(request()->category)) {
			$param['category'] = request()->category;
		}

		return route('board', $param);
	}

	private function boardKey(Request $request)
	{
		return $request->key ?? $request->sid;
	}

	public function listService(Request $request)
	{
		$search = $request->search;
		$keyword = $request->keyword;
		$query = $this->defaultQuery(true);

		if ($this->code == 'photo') {
			$query->orderByDesc('event_sDate');
		} elseif ($this->code == 'event-schedule') {
			$query->orderBy('event_sDate');
		} else {
			$query->orderByDesc(Board::SITE_PK);
		}

		if ($this->code == 'event-schedule') {
			$year = $request->year ?? now()->format('Y');
			$query->whereYear('event_sDate', $year);

			if (!empty($request->month)) {
				$query->whereMonth('event_sDate', $request->month);
			}

			if (!empty($request->gubun)) {
				$query->where('gubun', $request->gubun);
			}

			$this->data['year'] = $year;
		}

		$notice = collect();

		if (!empty($this->boardConfig['use']['notice'])) {
			$noticeQuery = Board::notices(true)->limit($this->boardConfig['notice_paginate'] ?? 10);

			if ($request->category) {
				$noticeQuery->where('category', $request->category);
			}

			if ($request->bookmark) {
				$userSid = thisPK();
				$noticeQuery->whereHas('hearts', function ($q) use ($userSid) {
					$q->where('user_sid', $userSid);
				});
			}

			$notice = $noticeQuery->get();

			if ($notice->isNotEmpty()) {
				$query->whereKeyNot($notice->modelKeys());
			}
		}

		if ($request->category) {
			$query->where('category', $request->category);
		}

		if ($search && $keyword && array_key_exists($search, $this->boardConfig['search'] ?? [])) {
			if ($search == 'subject/content' || $search == 'subject/contents') {
				$query->where(function ($q) use ($keyword) {
					$q->where('subject', 'like', "%{$keyword}%")
						->orWhere('content', 'like', "%{$keyword}%");
				});
			} else {
				$column = $search == 'name' ? 'writer' : $search;
				$query->where($column, 'like', "%{$keyword}%");
			}
		}

		if ($request->bookmark) {
			$userSid = thisPK();
			$query->whereHas('hearts', function ($q) use ($userSid) {
				$q->where('user_sid', $userSid);
			});
		}

		$list = $query->paginate($this->boardConfig['paginate'] ?? 10)->appends($request->query());

		$this->data['list'] = setListSeq($list);
		$this->data['notice'] = $notice;
		$this->data['notice_list'] = $notice;
		$this->data['writingPermission'] = $this->writingPermission();

		return $this->data;
	}

	public function upsertService(Request $request)
	{
		$key = $this->boardKey($request);
		$board = empty($key) ? null : $this->defaultQuery(true)->findOrFail($key);

		$this->data['board'] = $board;
		$this->data['popup'] = $board?->popup?->additionalData();
		$this->data['boardClass'] = Board::class;

		return $this->data;
	}

	public function viewService(Request $request)
	{
		$board = $this->defaultQuery(true)->findOrFail($this->boardKey($request));

		$this->data['board'] = $board;
		$this->data['prevBoard'] = $this->defaultQuery()->prevOf($board)->first();
		$this->data['nextBoard'] = $this->defaultQuery()->nextOf($board)->first();
		$this->data['writingPermission'] = $this->writingPermission($board);
		$this->hitIncrement($request, $board);

		return $this->data;
	}

	public function dataAction(Request $request)
	{
		return match ($request->case) {
			'popup-preview' => $this->popupPreview($request),
			'board-create' => $this->boardCreate($request),
			'board-update' => $this->boardUpdate($request),
			'board-delete' => $this->boardDelete($request),
			'db-change' => $this->dbChange($request),
			'change-heart' => $this->changeHeart($request),
			default => notFoundRedirect(),
		};
	}

	private function popupPreview(Request $request)
	{
		$previewFile = [];
		$key = $this->boardKey($request);
		$plupload = $request->input('plupload', []);
		$pluploadDel = $request->input('plupload_del', $request->input('plupload_file_del', []));

		if ($key != 0) {
			$originBoard = $this->defaultQuery()->findOrFail($key);
			$files = $originBoard->files()->whereKeyNot($pluploadDel)->get();

			foreach ($files as $file) {
				$previewFile[] = (object) ['filename' => $file->filename, 'download' => $file->download];
			}
		}

		foreach ($plupload as $val) {
			$previewFile[] = (object) ['filename' => $val, 'download' => 0];
		}

		$popupSkin = $request->popup_skin ?: 'A';
		$popupContent = ($request->popup_select == '1') ? $request->input('content', $request->contents) : $request->input('popup_content', $request->popup_contents);

		$this->data['board'] = (object) $request->all();
		$this->data['board']->files = $previewFile;
		$this->data['board']->files_count = count($previewFile);
		$this->data['popup'] = (object) [
			'width' => $request->width ?? ($this->boardConfig['popup_width'] ?? 600),
			'height' => $request->height ?? ($this->boardConfig['popup_height'] ?? 700),
			'position_x' => $request->input('position_x', 0),
			'position_y' => $request->input('position_y', 0),
			'popup_content' => $popupContent,
			'popup_contents' => $popupContent,
			'popup_detail' => $request->input('popup_detail', ''),
			'popup_link' => $request->input('popup_link', ''),
			'popup_skin' => $popupSkin,
		];
		$this->data['preview'] = true;

		$viewPage = 'common.board.popup.template' . $popupSkin;

		if (!view()->exists($viewPage)) {
			return notFoundRedirect();
		}

		return $this->returnJsonData('append', [
			$this->ajaxActionHtml('body', view($viewPage, $this->data)->render()),
		]);
	}

	private function boardCreate(Request $request)
	{
		if (!$this->writingPermission()) {
			return denyRedirect();
		}

		return $this->runTransaction('게시글 등록', function () use ($request) {
			$board = new Board();
			$board->setByData($request);
			$board->save();

			return $this->buildAlertReplace('게시글이 등록 되었습니다.', $this->listUrl());
		});
	}

	private function boardUpdate(Request $request)
	{
		$board = $this->defaultQuery()->findOrFail($this->boardKey($request));

		if (!$this->writingPermission($board)) {
			return denyRedirect();
		}

		return $this->runTransaction('게시글 수정', function () use ($request, $board) {
			$board->setByData($request);
			$board->save();

			return $this->buildAlertReplace('게시글이 수정 되었습니다.', $this->listUrl());
		});
	}

	private function boardDelete(Request $request)
	{
		if (!isAdmin()) {
			return denyRedirect();
		}

		return $this->runTransaction('게시글 삭제', function () use ($request) {
			$board = $this->defaultQuery()->findOrFail($this->boardKey($request));
			$board->delete();

			$location = ($request->page == 'view')
				? $this->ajaxActionLocation('replace', $this->listUrl())
				: $this->ajaxActionLocation('reload');

			return $this->buildAlert('게시글이 삭제 되었습니다.', ['location' => $location]);
		});
	}

	private function dbChange(Request $request)
	{
		if (!isAdmin()) {
			return denyRedirect();
		}

		$columns = ['use_hide', 'use_main', 'use_popup', 'use_notice', 'use_secret'];

		if (!in_array($request->column, $columns)) {
			return $this->buildAlert('수정할 수 없는 항목입니다.');
		}

		return $this->runTransaction('게시글 부분 수정', function () use ($request) {
			$board = $this->defaultQuery()->findOrFail($this->boardKey($request));
			$board->{$request->column} = $request->value;
			$board->saveQuietly();

			return $this->buildAlertReload('수정 되었습니다.');
		});
	}

	private function changeHeart(Request $request)
	{
		if (empty($this->boardConfig['use']['heart'])) {
			return denyRedirect();
		}

		if (!thisAuth()->check()) {
			return $this->buildAlert(errorMsg('auth'));
		}

		return $this->runTransaction('책갈피 신청', function () use ($request) {
			$heart = Heart::where(['user_sid' => thisPK(), 'bsid' => $this->boardKey($request)])->first();

			if ($heart) {
				$heart->delete();
				$message = '책갈피 설정이 해제되었습니다.';
			} else {
				$heart = new Heart();
				$request->merge(['user_sid' => thisPK(), 'bsid' => $this->boardKey($request)]);
				$heart->setByData($request);
				$heart->save();
				$message = '책갈피 설정되었습니다.';
			}

			return $this->buildAlertReload($message);
		});
	}

	private function hitIncrement(Request $request, Board $board)
	{
		$exists = $board->logs()
			->where('ip', $request->ip())
			->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()])
			->exists();

		if ($exists) {
			return;
		}

		$hitLog = $board->logs()->make();
		$hitLog->setByData([]);
		$hitLog->save();
		$board->increment('hit');
	}
}
