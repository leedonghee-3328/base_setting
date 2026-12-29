<?php

namespace App\Http\Controllers\Prepare;

use App\Http\Controllers\Controller;
use App\Services\Prepare\PrepareServices;
use Illuminate\Http\Request;

class PrepareController extends Controller
{
	private $prepareServices;

	public function __construct()
	{
		$this->prepareServices = (new PrepareServices());
	}

	public function index(Request $request)
	{
		view()->share($this->prepareServices->indexService($request));

		return view('prepare');
	}
}
