<?php

namespace App\Services\Admin\Poll;

use App\Exports\PollExcel;
use App\Models\Poll;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;

class PollServices extends AppServices
{
	// 설문 목록
	public function indexService(Request $request)
	{
		$query = Poll::orderByDesc('sid');

		if ($request->excel) {
			$rows = $query->get();

			return (new CommonServices())->excelDownload(new PollExcel([
				'collection' => $rows,
			]), 'Poll_' . date('Y-m-d'));
		}

		$liPage = $this->pageSize($request);
		$list = $query->paginate($liPage)->appends($request->query());

		return [
			'list' => setListSeq($list),
			'li_page' => $liPage,
		];
	}

	// 설문 상세
	public function viewService(Request $request)
	{
		$poll = Poll::find($request->sid);
		if (!$poll) {
			return notFoundRedirect();
		}

		return [
			'poll' => $poll,
		];
	}

	// 목록 개수
	private function pageSize(Request $request): int
	{
		$size = (int) $request->li_page;

		return in_array($size, getConfig('poll')['page_size'], true) ? $size : 20;
	}
}
