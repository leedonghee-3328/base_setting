<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use App\Services\About\AboutServices;
use Illuminate\Http\Request;

class AboutController extends Controller
{
	private $aboutServices;

	public function __construct()
	{
		$this->aboutServices = (new AboutServices());

		view()->share([
			'main_key' => 'M1',
			'sub_key' => 'S1',
		]);
	}

	public function greeting(Request $request)
	{
		return view('about.greeting', $this->aboutServices->greetingService($request));
	}
}
