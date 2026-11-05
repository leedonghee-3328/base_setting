<?php

namespace App\Http\Controllers\Admin\Poll;

use App\Http\Controllers\Controller;
use App\Services\Admin\Poll\PollServices;
use Illuminate\Http\Request;

class PollController extends Controller
{
    private $pollServices;

    public function __construct()
    {
        $this->pollServices = new PollServices();

        view()->share([
            'pollConfig' => getConfig('poll'),
            'main_key' => 'M4',
            'sub_key' => 'S1',
        ]);
    }

    public function index(Request $request)
    {
        return view('admin.poll.index', $this->pollServices->indexService($request));
    }

    public function view(Request $request)
    {
        $data = $this->pollServices->viewService($request);
        if (!is_array($data)) {
            return $data;
        }

        return view('admin.poll.popup.view', $data);
    }

    public function excel(Request $request)
    {
        $request->merge(['excel' => true]);

        return $this->pollServices->indexService($request);
    }
}
