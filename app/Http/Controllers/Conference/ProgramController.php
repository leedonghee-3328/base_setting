<?php

namespace App\Http\Controllers\Conference;

use App\Http\Controllers\Controller;
use App\Services\Conference\ProgramServices;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
	public function intro(Request $request)
	{
		return $this->page($request, 'introService', 'event.intro');
	}

	public function index(Request $request)
	{
		return $this->page($request, 'indexService', 'event.program.index');
	}

	public function greeting(Request $request)
	{
		return $this->page($request, 'greetingService', 'event.greeting');
	}

	public function map(Request $request)
	{
		return $this->page($request, 'mapService', 'event.map');
	}

	private function page(Request $request, string $method, string $view)
	{
		$data = (new ProgramServices())->{$method}($request);
		if (!is_array($data)) {
			return $data;
		}

		return view($view, $data);
	}
}
