<?php

namespace App\Http\Controllers;

use App\Services\Payment\PaymentServices;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
	private $paymentServices;

	public function __construct()
	{
		$this->paymentServices = new PaymentServices();
	}

	public function init(Request $request)
	{
		return $this->paymentServices->initService($request);
	}
}
