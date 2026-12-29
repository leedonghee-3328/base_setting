<?php

namespace App\Services\Prepare;

use App\Services\AppServices;
use Illuminate\Http\Request;

class PrepareServices extends AppServices
{
	public function indexService(Request $request)
	{
		$menu = config('site.menu.web') ?? [];
		$page = $request->route('page');
		$main_key = '';
		$sub_key = '';

		if (!empty($page)) {
			$parts = explode('-', $page, 2);
			$main_key = $parts[0] ?? '';
			$sub_key = $parts[1] ?? '';
		}

		if (empty($main_key) || empty($menu['main'][$main_key])) {
			$main_key = 'M1';
		}

		if (!empty($sub_key) && empty($menu['sub'][$main_key][$sub_key])) {
			$sub_key = '';
		}

		if (empty($sub_key) && !empty($menu['sub'][$main_key])) {
			foreach ($menu['sub'][$main_key] as $sKey => $sVal) {
				if (empty($sVal['continue'])) {
					$sub_key = $sKey;
					break;
				}
			}
		}

		return [
			'menu' => $menu,
			'main_key' => $main_key,
			'sub_key' => $sub_key,
		];
	}
}
