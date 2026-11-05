<?php

namespace App\Http\Controllers\Organ;

use App\Http\Controllers\Controller;

class SymptomController extends Controller
{
    public function __construct()
    {
        view()->share([
            'main_menu' => 'M4',
            'sub_menu' => 'S2',
        ]);
    }

    public function index()
    {
        return view('organ.symptom.index');
    }

    public function show(string $code)
    {
        $children = config('site.menu-web.sub.M4.S2.child');
        $view = 'organ.symptom.content.' . strtolower($code);

        if (!isset($children[$code]) || !view()->exists($view)) {
            return notFoundRedirect();
        }

        return view('organ.symptom.show', ['code' => $code]);
    }
}
