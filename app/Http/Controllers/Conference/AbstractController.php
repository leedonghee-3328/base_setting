<?php

namespace App\Http\Controllers\Conference;

use App\Http\Controllers\Controller;
use App\Services\Conference\AbstractServices;
use Illuminate\Http\Request;

class AbstractController extends Controller
{
	private $services;

	public function __construct()
	{
		$this->services = new AbstractServices();
	}

	public function guide(Request $request)
	{
		return $this->page('guideService', 'event.abstract.guide', $request);
	}

	public function form(Request $request)
	{
		return $this->page('formService', 'event.abstract.form', $request);
	}

	public function preview(Request $request)
	{
		return $this->page('previewService', 'event.abstract.preview', $request);
	}

	public function search(Request $request)
	{
		return $this->page('searchService', 'event.abstract.search', $request);
	}

	public function result(Request $request)
	{
		return $this->page('resultService', 'event.abstract.preview', $request);
	}

	public function complete(Request $request)
	{
		return $this->page('completeService', 'event.abstract.complete', $request);
	}

	public function data(Request $request)
	{
		return $this->services->dataAction($request);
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
