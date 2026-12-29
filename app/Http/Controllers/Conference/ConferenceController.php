<?php

namespace App\Http\Controllers\Conference;

use App\Http\Controllers\Controller;
use App\Services\Conference\ConferenceServices;
use Illuminate\Http\Request;

class ConferenceController extends Controller
{
	private $conferenceServices;

	public function __construct()
	{
		$this->conferenceServices = (new ConferenceServices());

		view()->share([
			'main_key' => 'M2',
		]);
	}

	public function past(Request $request)
	{
		view()->share(['sub_key' => 'S2']);

		return view('conference.index', $this->conferenceServices->pastService($request));
	}

	public function current(Request $request)
	{
		view()->share(['sub_key' => 'S3']);

		return view('conference.index', $this->conferenceServices->currentService($request));
	}
}
