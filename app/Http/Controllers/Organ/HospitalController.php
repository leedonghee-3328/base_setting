<?php

namespace App\Http\Controllers\Organ;

use App\Http\Controllers\Controller;
use App\Services\Organ\HospitalServices;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    private $hospitalServices;

    public function __construct()
    {
        $this->hospitalServices = new HospitalServices();

        view()->share([
            'main_menu' => 'M4',
            'sub_menu' => 'S4',
        ]);
    }

    public function index(Request $request)
    {
        return view('organ.hospital-search', $this->hospitalServices->indexService($request));
    }

    public function write(Request $request)
    {
        return view('organ.hospital-write', $this->hospitalServices->formService($request));
    }

    public function data(Request $request)
    {
        return $this->hospitalServices->dataAction($request);
    }
}
