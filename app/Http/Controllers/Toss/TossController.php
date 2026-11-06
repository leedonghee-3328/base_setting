<?php

namespace App\Http\Controllers\Toss;

use App\Http\Controllers\Controller;
use App\Services\Toss\TossServices;
use Illuminate\Http\Request;

class TossController extends Controller
{
	private $tossServices;

	public function __construct()
	{
		$this->tossServices = new TossServices();
	}

	public function success(Request $request)
	{
		return view('common.pg.done', $this->tossServices->success($request));
	}

	public function fail(Request $request)
	{
		return view('toss.fail', [
			'message' => $request->message ?: '결제가 취소되었습니다.',
		]);
	}
}
