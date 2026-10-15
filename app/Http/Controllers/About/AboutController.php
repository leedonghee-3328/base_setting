<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function __construct()
    {
        view()->share([
            'main_menu' => 'M1',
        ]);
    }

    public function greeting()
    {
        view()->share(['sub_menu' => 'S1']);

        return view('about.greeting');
    }

    public function executive()
    {
        view()->share(['sub_menu' => 'S2', 'tab' => 'executive']);

        return view('about.executive');
    }

    public function council()
    {
        view()->share(['sub_menu' => 'S2', 'tab' => 'council']);

        return view('about.council');
    }

    public function committee()
    {
        view()->share(['sub_menu' => 'S2', 'tab' => 'committee']);

        return view('about.committee');
    }

    public function mission()
    {
        view()->share(['sub_menu' => 'S4']);

        return view('about.mission');
    }

    public function rule()
    {
        view()->share(['sub_menu' => 'S5']);

        return view('about.rule');
    }

    public function contact()
    {
        view()->share(['sub_menu' => 'S6']);

        return view('about.contact');
    }
}
