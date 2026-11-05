<?php

namespace App\Http\Controllers\About;

use App\Http\Controllers\Controller;
use App\Services\Admin\Officer\OfficerServices;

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

        return view('about.executive', (new OfficerServices())->publicGroups('E'));
    }

    public function council()
    {
        view()->share(['sub_menu' => 'S2', 'tab' => 'council']);

        return view('about.council');
    }

    public function committee()
    {
        view()->share(['sub_menu' => 'S2', 'tab' => 'committee']);

        return view('about.committee', (new OfficerServices())->publicGroups('C'));
    }

    public function past()
    {
        view()->share(['sub_menu' => 'S2', 'tab' => 'past']);

        return view('about.past');
    }

    public function history()
    {
        view()->share(['sub_menu' => 'S3']);

        return view('about.history');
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

    public function related()
    {
        view()->share(['sub_menu' => 'S8']);

        return view('about.related');
    }
}
