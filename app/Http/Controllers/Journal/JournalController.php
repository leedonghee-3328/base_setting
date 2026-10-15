<?php

namespace App\Http\Controllers\Journal;

use App\Http\Controllers\Controller;

class JournalController extends Controller
{
    public function __construct()
    {
        view()->share([
            'main_menu' => 'M3',
        ]);
    }

    public function committee()
    {
        view()->share(['sub_menu' => 'S1']);

        return view('journal.committee');
    }

    public function rule()
    {
        view()->share(['sub_menu' => 'S2']);

        return view('journal.rule');
    }
}
