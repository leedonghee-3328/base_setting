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
            'main_key' => 'M8',
            'userConfig' => getConfig('user'),
        ]);
    }

    public function intro(Request $request)
    {
        if (thisPK()) {
            view()->share([
                'sub_key' => 'S9',
            ]);
            return view('mypage.intro');
        }

        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('auth.intro');
    }

    public function privacy(Request $request)
    {
        view()->share([
            'sub_key' => 'S4',
        ]);
        return view('auth.privacy');
    }

    public function join(Request $request)
    {
        if (thisPK()) {
            view()->share([
                'sub_key' => 'S9',
            ]);
            return view('mypage.intro');
        }

        if ($request->step == '2' && session('join_agree') != 'Y') {
            return redirect()->route('join', ['step' => '1']);
        }

        $payload = $this->authServices->signupAction($request);
        if ($request->step == '3' && empty($payload['user'])) {
            return redirect()->route('join', ['step' => '1']);
        }

        view()->share([
            'sub_key' => 'S3',
        ]);
        return view('auth.join.form', array_merge($payload, [
            'step' => $request->step,
        ]));
    }

    public function findId(Request $request)
    {
        if (thisPK()) {
            view()->share([
                'sub_key' => 'S9',
            ]);
            return view('mypage.intro');
        }
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('auth.forget-id');
    }

    public function findPw(Request $request)
    {
        if (thisPK()) {
            view()->share([
                'sub_key' => 'S9',
            ]);
            return view('mypage.intro');
        }
        view()->share([
            'sub_key' => 'S2',
        ]);
        return view('auth.forget-pw');
    }

    public function data(Request $request)
    {
        return $this->authServices->dataAction($request);
    }
}
