<?php

namespace App\Services\Search;

use App\Models\Board;
use App\Services\AppServices;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SearchServices extends AppServices
{
	// 통합검색
	public function indexService(Request $request)
	{
		$keyword = mb_substr(trim((string) $request->keyword), 0, 50);
		$codes = $keyword == '' ? [] : $this->searchableCodes();

		$this->data['keyword'] = $keyword;
		$this->data['list'] = $this->searchList($request, $keyword, $codes);

		return $this->data;
	}

	// 게시글 검색
	private function searchList(Request $request, string $keyword, array $codes)
	{
		if ($keyword == '' || empty($codes)) {
			return $this->emptyList($request);
		}

		$like = '%'.addcslashes($keyword, '%_\\').'%';
		$list = Board::whereIn('code', $codes)
			->where(function ($query) use ($like) {
				$query->where('subject', 'like', $like)
					->orWhere('contents', 'like', $like);
			})
			->when(!isAdmin(), function ($query) {
				$query->where('hide', 'N');
			})
			->orderByDesc('sid')
			->paginate(10)
			->withQueryString();

		$list->getCollection()->transform(function ($row) use ($keyword) {
			return $this->fillRow($row, $keyword);
		});

		return $list;
	}

	// 빈 리스트 처리
	private function emptyList(Request $request)
	{
		return new LengthAwarePaginator([], 0, 10, 1, [
			'path' => $request->url(),
			'query' => $request->query(),
		]);
	}

	// 검색 가능한 게시판 코드 처리
	private function searchableCodes(): array
	{
		$codes = [];

		foreach (getConfig('board') as $code => $config) {
			if ($this->canSearchBoard($config)) {
				$codes[] = $code;
			}
		}

		return $codes;
	}

	// 검색 가능한 게시판 체크
	private function canSearchBoard(array $config): bool
	{
		// 위원회 공간
		if (($config['menu']['main'] ?? '') == 'M9') {
			return $this->committeeSpace();
		}

		// 로그인 체크
		if (!empty($config['use']['login']) && !thisAuth()->check()) {
			return false;
		}

		// 권한 체크
		$levels = $config['permission']['list'] ?? [];
		if (!empty($levels) && !isAdmin() && !in_array(thisLevel(), $levels)) {
			return false;
		}

		// 검색 가능
		return true;
	}

	// 위원회 공간 체크
	private function committeeSpace(): bool
	{
		return !empty(view()->shared('committeeSpace'));
	}

	// 검색 결과 처리
	private function fillRow($row, string $keyword)
	{
		// 게시판 설정 체크
		$config = getConfig('board')[$row->code] ?? [];
		// 메뉴 이름 체크
		$menu = $this->menuName($config);
		$row->depth1 = $menu['depth1']; // 메뉴 1단계 이름
		$row->depth2 = $menu['depth2']; // 메뉴 2단계 이름
		$row->subjectHtml = $this->highlight($row->subject, $keyword); // 하이라이트 처리
		$row->resultUrl = $this->resultUrl($row, $config); // 검색 결과 링크 처리

		return $row;
	}

	// 메뉴 이름 체크
	private function menuName(array $config): array
	{
		$menu = config('site.menu-web');
		$main = $config['menu']['main'] ?? '';
		$sub = $config['menu']['sub'] ?? '';

		return [
			'depth1' => $menu['main'][$main]['name'] ?? ($config['name'] ?? ''),
			'depth2' => $menu['sub'][$main][$sub]['name'] ?? '',
		];
	}

	// 검색 결과 링크 처리
	private function resultUrl($row, array $config): string
	{
		$code = $row->code;
		$skin = $config['skin'] ?? '';

		if ($skin == 'accordion') {
			return route('board', ['code' => $code, 'category' => $row->category ?: 1]);
		}

		if ($skin == 'webzine' && !empty($row->link_url)) {
			return route('board.link', ['code' => $code, 'sid' => $row->sid]);
		}

		if (view()->exists('board.'.$skin.'.view')) {
			return route('board.view', ['code' => $code, 'sid' => $row->sid]);
		}

		return route('board', ['code' => $code]);
	}

	// 하이라이트 처리
	private function highlight(?string $text, string $keyword): string
	{
		$safe = e((string) $text);
		if ($keyword == '') {
			return $safe;
		}

		$pattern = '/'.preg_quote(e($keyword), '/').'/iu';

		return preg_replace($pattern, '<span class="text-red">$0</span>', $safe);
	}
}
