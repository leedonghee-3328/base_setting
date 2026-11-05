<?php

namespace App\Http\Controllers\Search;

use App\Http\Controllers\Controller;
use App\Services\Search\SearchServices;
use Illuminate\Http\Request;

class SearchController extends Controller
{
	public function index(Request $request)
	{
		return view('search.index', array_merge(
			(new SearchServices())->indexService($request),
			[
				'main_menu' => '',
				'sub_menu' => '',
				'pageMain' => '통합검색',
				'pageSub' => '검색결과',
			]
		));
	}
}
