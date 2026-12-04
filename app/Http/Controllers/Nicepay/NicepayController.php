<?php

namespace App\Http\Controllers\Nicepay;

use App\Http\Controllers\Controller;
use App\Services\Nicepay\NicepayServices;
use Illuminate\Http\Request;

class NicepayController extends Controller
{
	private $nicepayServices;

	public function __construct()
	{
		$this->nicepayServices = new NicepayServices();
	}

	public function result(Request $request)
	{
		return view('nicepay.result', $this->nicepayServices->result($request));
	}
}
