<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/ready/{main}/{sub}', [\App\Http\Controllers\Page\PageController::class, 'ready'])
    ->where(['main' => 'M[0-9]+', 'sub' => 'S[0-9]+'])
    ->name('page.ready');

// main
Route::controller(\App\Http\Controllers\Main\MainController::class)->group(function () {
    Route::get('/', 'main')->name('main');
    Route::post('data', 'data')->name('main.data');
});

// 학회소개
Route::controller(\App\Http\Controllers\About\AboutController::class)->prefix('about')->group(function () {
    Route::get('/greeting', 'greeting')->name('about.greeting');
    Route::get('/executive', 'executive')->name('about.executive');
    Route::get('/council', 'council')->name('about.council');
    Route::get('/committee', 'committee')->name('about.committee');
    Route::get('/mission', 'mission')->name('about.mission');
    Route::get('/rule', 'rule')->name('about.rule');
    Route::get('/contact', 'contact')->name('about.contact');
});

// 간행/학회지
Route::controller(\App\Http\Controllers\Journal\JournalController::class)->prefix('journal')->group(function () {
    Route::get('/committee', 'committee')->name('journal.committee');
    Route::get('/rule', 'rule')->name('journal.rule');
});

// 수련병원찾기
Route::controller(\App\Http\Controllers\Organ\HospitalController::class)->prefix('organ/hospital')->group(function () {
    Route::get('/', 'index')->name('hospital.index');
    Route::get('/write', 'write')->name('hospital.write');
    Route::post('/data', 'data')->name('hospital.data');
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
        //회원탈퇴
        Route::get('/withdraw', 'withdraw')->name('mypage.withdraw');
        Route::get('/memberSearch', 'memberSearch')->name('mypage.memberSearch');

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
            Route::get('join', 'intro')->name('join');
            Route::get('join/agree', 'agree')->name('join.agree');
            Route::get('join/form', 'form')->name('join.form');
            Route::get('join/complete', 'complete')->name('join.complete');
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


require __DIR__ . '/common.php';
