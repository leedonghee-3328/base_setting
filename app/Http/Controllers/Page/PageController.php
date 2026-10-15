<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function ready(string $main, string $sub)
    {
        $menu = getConfig('menu-web');

        if (empty($menu['sub'][$main][$sub])) {
            return notFoundRedirect();
        }

        view()->share([
            'main_menu' => $main,
            'sub_menu' => $sub,
        ]);

        return view('page.ready');
    }
}
