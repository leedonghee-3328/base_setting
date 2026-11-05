<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthServices;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private $authServices;

    public function __construct()
    {
        $this->authServices = (new AuthServices());

        view()->share([
            'main_menu' => 'M8',
            'userConfig' => getConfig('user'),
        ]);
    }

    public function intro()
    {
        if ($page = $this->joinGuestPage()) {
            return $page;
        }

        view()->share(['sub_menu' => 'S1']);

        return view('auth.join.intro', $this->authServices->introService());
    }

    public function agree()
    {
        if ($page = $this->joinGuestPage()) {
            return $page;
        }

        view()->share(['sub_menu' => 'S1']);

        return view('auth.join.agree');
    }

    public function form()
    {
        if ($page = $this->joinGuestPage()) {
            return $page;
        }

        view()->share(['sub_menu' => 'S1']);

        return view('auth.join.form', $this->authServices->formService());
    }

    public function complete()
    {
        if ($page = $this->joinGuestPage()) {
            return $page;
        }

        view()->share(['sub_menu' => 'S1']);

        return view('auth.join.complete', [
            'joinName' => session('join_name', '회원'),
        ]);
    }

    private function joinGuestPage()
    {
        if (thisPK()) {
            view()->share(['main_menu' => 'M7', 'sub_menu' => 'S7']);

            return view('mypage.intro');
        }

        return null;
    }
    
    public function findId(Request $request)
    {
        if ( thisPK() ) {
            view()->share([
                'main_menu' => 'M7',
                'sub_menu' => 'S7',
            ]);
            return view("mypage.intro");
        }
        view()->share([
            'sub_menu' => 'S4',
        ]);
        return view('auth.forget-id');
    }
    public function findPw (Request $request)
    {
        if ( thisPK() ) {
            view()->share([
                'main_menu' => 'M7',
                'sub_menu' => 'S7',
            ]);
            return view("mypage.intro");
        }
        view()->share([
            'sub_menu' => 'S4',
        ]);
        return view('auth.forget-pw');
    }

    public function privacy()
    {
        view()->share(['sub_menu' => 'S3']);

        return view('auth.privacy');
    }

    public function data(Request $request)
    {
        return $this->authServices->dataAction($request);
    }
}
