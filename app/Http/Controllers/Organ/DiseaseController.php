<?php

namespace App\Http\Controllers\Organ;

use App\Http\Controllers\Controller;

class DiseaseController extends Controller
{
    public function __construct()
    {
        view()->share([
            'main_menu' => 'M4',
            'sub_menu' => 'S1',
        ]);
    }

    public function index()
    {
        return view('organ.disease.index');
    }

    public function show(string $code)
    {
        $children = config('site.menu-web.sub.M4.S1.child');
        $view = 'organ.disease.content.' . strtolower($code);

        if (!isset($children[$code]) || !view()->exists($view)) {
            return notFoundRedirect();
        }

        return view('organ.disease.show', ['code' => $code]);
    }
}
