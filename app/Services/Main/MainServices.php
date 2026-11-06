<?php

namespace App\Services\Main;

use App\Models\Board;
use App\Services\AppServices;
use Illuminate\Http\Request;

class MainServices extends AppServices
{
	public function indexService(Request $request)
	{
		$popupException = [];

		foreach ($request->cookies->all() as $key => $val) {
			if (strpos($key, 'board-popup-') !== false) {
				$popupException[] = (int) str_replace('board-popup-', '', $key);
			}
		}

		$this->data['notice'] = Board::where([
			'code' => 'notice',
			'use_hide' => Board::ENUM_N,
			'use_main' => Board::ENUM_Y,
		])->orderByDesc(Board::SITE_PK)->limit(5)->get();

		$this->data['popups'] = Board::popups($popupException)->orderByDesc(Board::SITE_PK)->get();

		return $this->data;
	}

	public function dataAction(Request $request)
	{
		return match ($request->case) {
			default => notFoundRedirect(),
		};
	}
}
