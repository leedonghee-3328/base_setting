<?php

namespace App\Http\Controllers\Kcp;

use App\Http\Controllers\Controller;
use App\Services\Kcp\KcpServices;
use Illuminate\Http\Request;

class KcpController extends Controller
{
	private $kcpServices;

	public function __construct()
	{
		$this->kcpServices = new KcpServices();
	}

	public function result(Request $request)
	{
		$result = $this->kcpServices->approve($request);

		return view('common.pg.done', $result);
	}
}
