<?php

namespace App\Http\Controllers\Conference;

use App\Http\Controllers\Controller;
use App\Services\Conference\RegistrationPayServices;
use App\Services\Conference\RegistrationServices;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
	private $services;

	public function __construct()
	{
		$this->services = new RegistrationServices();
	}

	public function guide(Request $request)
	{
		return $this->page('guideService', 'event.registration.guide', $request);
	}

	public function form(Request $request)
	{
		return $this->page('formService', 'event.registration.form', $request);
	}

	public function preview(Request $request)
	{
		return $this->page('previewService', 'event.registration.preview', $request);
	}

	public function search(Request $request)
	{
		return $this->page('searchService', 'event.registration.search', $request);
	}

	public function result(Request $request)
	{
		return $this->page('resultService', 'event.registration.result', $request);
	}

	public function complete(Request $request)
	{
		return $this->page('completeService', 'event.registration.complete', $request);
	}

	public function receipt(Request $request)
	{
		$data = $this->services->receiptService($request);
		if (!is_array($data)) {
			return $data;
		}

		return view('event.registration.receipt', $data);
	}

	public function data(Request $request)
	{
		return $this->services->dataAction($request);
	}

	public function kcp(Request $request)
	{
		return view('event.registration.kcp-result', (new RegistrationPayServices())->approveService($request));
	}

	public function kcpTrade(Request $request)
	{
		$data = (new RegistrationPayServices())->tradeService($request);
		if (empty($data['ok'])) {
			return view('event.registration.kcp-result', $data);
		}

		return view('event.registration.kcp-mobile', $data);
	}

	private function page(string $method, string $view, Request $request)
	{
		$data = $this->services->{$method}($request);
		if (!is_array($data)) {
			return $data;
		}

		return view($view, $data);
	}
}
