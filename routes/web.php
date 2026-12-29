<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// main
Route::controller(\App\Http\Controllers\Main\MainController::class)->group(function () {
    Route::get('/', 'main')->name('main');
    Route::post('data', 'data')->name('main.data');
});

// mypage
Route::prefix('auth')->middleware('auth.check')->group(function () {
    Route::controller(\App\Http\Controllers\Mypage\MypageController::class)->prefix('mypage')->group(function () {
        Route::get('/intro', 'intro')->name('mypage.intro');
        //개인정보 수정
        Route::get('/pwCheck', 'pwCheck')->name('mypage.pwCheck');
        Route::get('/modify', 'modify')->name('mypage.modify');
        //비밀번호 변경
        Route::get('/password', 'password')->name('mypage.password');
        Route::get('/repassword', 'repassword')->name('mypage.repassword');
        //학술대회 참석현황
        Route::get('/certi', 'certi')->name('mypage.certi');
        Route::get('/certiReceipt', 'certiReceipt')->name('mypage.certiReceipt');
        //책갈피
        Route::get('/bookmark', 'bookmark')->name('mypage.bookmark');
        //회원탈퇴
        Route::get('/withdraw', 'withdraw')->name('mypage.withdraw');

        Route::post('data', 'data')->name('mypage.data');
    });

    //Fee
    Route::controller(\App\Http\Controllers\Mypage\FeeController::class)->group(function () {
        Route::get('/fee', 'fee')->name('mypage.fee');
        Route::get('/upsert', 'upsert')->name('fee.upsert');
        Route::get('/receipt', 'receipt')->name('fee.receipt');

        Route::post('Feedata', 'Feedata')->name('fee.data');
    });

});

// auth
Route::prefix('auth')->group(function () {
    Route::controller(\App\Http\Controllers\Auth\AuthController::class)->group(function () {

//        Route::middleware('guest')->group(function () {
            Route::get('intro', 'intro')->name('join.intro');
            Route::get('privacy', 'privacy')->name('privacy');
            Route::get('join/{step}', 'join')->where('step', '1|2|3')->name('join');
            Route::get('findId', 'findId')->name('findId');
            Route::get('findPw', 'findPw')->name('findPw');

//        });

        Route::post('data', 'data')->name('auth.data');
    });

    Route::controller(\App\Http\Controllers\Auth\LoginController::class)->group(function () {
//        Route::middleware('guest')->group(function () {
            Route::match(['get', 'post'], 'login', 'login')->name('login');
//        });
        Route::post('logout', 'logout')->middleware('auth.check')->name('logout');
    });
});


Route::controller(\App\Http\Controllers\Conference\ConferenceController::class)->prefix('conference')->group(function () {
    Route::get('/past', 'past')->name('conference.past');
    Route::get('/current', 'current')->name('conference.current');
});

// 학술행사 (사용자 화면). 목록에서 행사 코드로 들어간다.
Route::prefix('event/{code}')->where(['code' => '[A-Za-z0-9_-]+'])->group(function () {
    Route::controller(\App\Http\Controllers\Conference\ProgramController::class)->group(function () {
        Route::get('/', 'intro')->name('event.intro');
        Route::get('greeting', 'greeting')->name('event.greeting');
        Route::get('program', 'index')->name('event.program');
        Route::get('map', 'map')->name('event.map');
    });

    Route::controller(\App\Http\Controllers\Conference\RegistrationController::class)->prefix('registration')->group(function () {
        Route::get('/', 'guide')->name('event.registration');
        Route::get('form', 'form')->name('event.registration.form');
        Route::get('preview', 'preview')->name('event.registration.preview');
        Route::get('search', 'search')->name('event.registration.search');
        Route::get('result', 'result')->name('event.registration.result');
        Route::get('complete', 'complete')->name('event.registration.complete');
        Route::get('receipt', 'receipt')->name('event.registration.receipt');
        Route::post('data', 'data')->name('event.registration.data');
    });

    Route::controller(\App\Http\Controllers\Conference\AbstractController::class)->prefix('abstract')->group(function () {
        Route::get('/', 'guide')->name('event.abstract');
        Route::get('form', 'form')->name('event.abstract.form');
        Route::get('preview', 'preview')->name('event.abstract.preview');
        Route::get('search', 'search')->name('event.abstract.search');
        Route::get('result', 'result')->name('event.abstract.result');
        Route::get('complete', 'complete')->name('event.abstract.complete');
        Route::post('data', 'data')->name('event.abstract.data');
    });
});

Route::controller(\App\Http\Controllers\Conference\RegistrationController::class)->prefix('event/kcp')->group(function () {
    Route::match(['get', 'post'], '/', 'kcp')->name('event.kcp');
    Route::post('trade', 'kcpTrade')->name('event.kcp.trade');
});

Route::controller(\App\Http\Controllers\About\AboutController::class)->prefix('about')->group(function () {
    Route::get('/greeting', 'greeting')->name('about.greeting');
});

Route::controller(\App\Http\Controllers\Prepare\PrepareController::class)->group(function () {
    Route::get('/prepare/{page?}', 'index')->name('prepare');
});

require __DIR__ . '/common.php';
