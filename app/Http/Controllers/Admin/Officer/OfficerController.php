<?php

namespace App\Http\Controllers\Admin\Officer;

use App\Http\Controllers\Controller;
use App\Services\Admin\Officer\OfficerServices;
use Illuminate\Http\Request;

class OfficerController extends Controller
{
    private $officerServices;

    public function __construct()
    {
        $this->officerServices = new OfficerServices();

        view()->share([
            'officerConfig' => getConfig('officer'),
            'main_key' => 'M5',
            'sub_key' => 'S1',
        ]);
    }

    public function index(Request $request)
    {
        $data = $this->officerServices->indexService($request);
        view()->share(['sub_key' => $data['case'] == 'committee' ? 'S2' : 'S1']);

        return view('admin.officer.index', $data);
    }

    public function upsert(Request $request)
    {
        $data = $this->officerServices->upsertService($request);
        if (!is_array($data)) {
            return $data;
        }

        return view('admin.officer.popup.upsert', $data);
    }

    public function member(Request $request)
    {
        return $this->page('admin.officer.member', $this->officerServices->memberService($request));
    }

    public function memberExcel(Request $request)
    {
        return $this->page('admin.officer.popup.excel', $this->officerServices->memberExcelService($request));
    }

    public function memberCreate(Request $request)
    {
        return $this->page('admin.officer.popup.member', $this->officerServices->memberCreateService($request));
    }

    public function memberEdit(Request $request)
    {
        return $this->page('admin.officer.popup.member', $this->officerServices->memberEditService($request));
    }

    public function position(Request $request)
    {
        return $this->page('admin.officer.position', $this->officerServices->positionService($request));
    }

    public function positionExcel(Request $request)
    {
        return $this->page('admin.officer.popup.position-excel', $this->officerServices->positionExcelService($request));
    }

    public function data(Request $request)
    {
        return $this->officerServices->dataAction($request);
    }

    private function page(string $view, $data)
    {
        if (!is_array($data)) {
            return $data;
        }

        if (!empty($data['group'])) {
            view()->share(['sub_key' => $data['group']->kind == 'C' ? 'S2' : 'S1']);
        }

        return view($view, $data);
    }
}
