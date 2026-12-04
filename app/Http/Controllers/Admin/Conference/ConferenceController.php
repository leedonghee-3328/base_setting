<?php

namespace App\Http\Controllers\Admin\Conference;

use App\Http\Controllers\Controller;
use App\Services\Admin\Conference\ConferenceServices;
use Illuminate\Http\Request;

class ConferenceController extends Controller
{
    private $conferenceServices;

    public function __construct()
    {
        $this->conferenceServices = new ConferenceServices();

        view()->share([
            'conferenceConfig' => getConfig('conference'),
            'main_key' => 'M3',
            'sub_key' => 'S1',
        ]);
    }

    public function index(Request $request)
    {
        return view('admin.conference.index', $this->conferenceServices->indexService($request));
    }

    public function upsert(Request $request)
    {
        $data = $this->conferenceServices->upsertService($request);
        if (!is_array($data)) {
            return $data;
        }

        return view('admin.conference.popup.upsert', $data);
    }

    public function entry(Request $request)
    {
        $request->merge(['kind' => $request->route('kind')]);

        $data = $this->conferenceServices->entryService($request);
        if (!is_array($data)) {
            return $data;
        }

        $view = $request->kind == 'abs' ? 'admin.conference.entry.abs' : 'admin.conference.entry.reg';

        return view($view, $data);
    }

	public function abstract(Request $request)
	{
		$data = (new \App\Services\Conference\AbstractServices())->adminFormService($request);
		if (!is_array($data)) {
			return $data;
		}

		return view('admin.conference.abstract', $data);
	}

	public function registration(Request $request)
	{
		$data = $this->conferenceServices->registrationFormService($request);
		if (!is_array($data)) {
			return $data;
		}

		return view('admin.conference.popup.registration', $data);
	}

	public function receipt(Request $request)
	{
		$data = $this->conferenceServices->receiptService($request);
		if (!is_array($data)) {
			return $data;
		}

		return view('event.registration.receipt', $data);
	}

	public function remail(Request $request)
	{
		$data = $this->conferenceServices->remailService($request);
		if (!is_array($data)) {
			return $data;
		}

		return view('admin.conference.popup.remail', $data);
	}

	public function memo(Request $request)
    {
        $data = $this->conferenceServices->memoService($request);
        if (!is_array($data)) {
            return $data;
        }

        return view('admin.conference.popup.memo', $data);
    }

    public function data(Request $request)
    {
        return $this->conferenceServices->dataAction($request);
    }
}
