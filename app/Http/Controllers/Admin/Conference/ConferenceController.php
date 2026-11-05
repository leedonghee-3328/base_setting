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
        $data = $this->conferenceServices->entryService($request);
        if (!is_array($data)) {
            return $data;
        }

        return view('admin.conference.entry', $data);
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
