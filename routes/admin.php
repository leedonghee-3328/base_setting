<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// main
Route::controller(\App\Http\Controllers\Admin\Main\MainController::class)->group(function () {
    Route::get('/', 'main')->name('main');
    Route::post('data', 'data')->name('main.data');
});

// M1 member
Route::controller(\App\Http\Controllers\Admin\Member\MemberController::class)->prefix('member')->group(function () {
    Route::get('/{case?}', 'index')->where('case', implode('|', array_diff(array_keys(config('site.user.list_case')), ['all'])))->name('member');
    Route::get('upsert/{sid}', 'upsert')->name('member.upsert');
    Route::get('popup/search', 'popupSearch')->name('member.popup.search');
    Route::get('popup/status/{sid}', 'popupStatus')->name('member.popup.status');
    
    Route::get('excel', 'excel')->name('member.excel');
    Route::post('data', 'data')->name('member.data');
});

//M2 회비
Route::controller(\App\Http\Controllers\Admin\Fee\FeeController::class)->prefix('fee')->group(function () {
    Route::get('/{case?}', 'index')->where('case', 'full|unpaid')->name('fee');
    Route::get('popup/all-list/{user_sid}', 'allList')->name('fee.popup.all-list');
    Route::get('upsert/{sid?}', 'upsert')->name('fee.upsert');
    Route::get('receipt/{sid?}', 'receipt')->name('fee.receipt');
    Route::get('remail/{sid?}', 'remail')->name('fee.remail');
    Route::get('excel/{case?}', 'excel')->where('case', 'full|unpaid')->name('fee.excel');
    Route::post('data', 'data')->name('fee.data');
});

// 설문조사
Route::controller(\App\Http\Controllers\Admin\Poll\PollController::class)->prefix('poll')->group(function () {
    Route::get('excel', 'excel')->name('poll.excel');
    Route::get('view/{sid}', 'view')->name('poll.view');
    Route::get('/', 'index')->name('poll');
});

// 학술대회
Route::controller(\App\Http\Controllers\Admin\Conference\ConferenceController::class)->prefix('conference')->group(function () {
    Route::get('upsert/{sid?}', 'upsert')->name('conference.upsert');
    Route::get('entry/{sid}/memo/{entry}', 'memo')->name('conference.memo');
    Route::get('entry/{sid}/{kind}', 'entry')->where('kind', 'reg|abs')->name('conference.entry');
    Route::post('data', 'data')->name('conference.data');
    Route::get('/', 'index')->name('conference');
});

// 임원관리
Route::controller(\App\Http\Controllers\Admin\Officer\OfficerController::class)->prefix('officer')->group(function () {
    Route::get('upsert/{case}/{sid?}', 'upsert')->where('case', 'executive|committee')->name('officer.upsert');
    Route::get('member/{sid}/excel', 'memberExcel')->name('officer.member.excel');
    Route::get('member/{sid}/create', 'memberCreate')->name('officer.member.create');
    Route::get('member/{sid}/edit/{member}', 'memberEdit')->name('officer.member.edit');
    Route::get('member/{sid}', 'member')->name('officer.member');
    Route::get('position/{sid}/excel', 'positionExcel')->name('officer.position.excel');
    Route::get('position/{sid}', 'position')->name('officer.position');
    Route::post('data', 'data')->name('officer.data');
    Route::get('/{case?}', 'index')->where('case', 'executive|committee')->name('officer');
});

// 메일
Route::prefix('mail')->group(function () {
    Route::controller(\App\Http\Controllers\Admin\Mail\MailController::class)->group(function () {
        Route::get('/', 'index')->name("mail");
        Route::get('detail/{sid}', 'detail')->name("mail.detail");
        Route::get('upsert/{sid?}', 'upsert')->name("mail.upsert");
        Route::get('preview/{sid}', 'preview')->name("mail.preview");
        Route::post('data', 'data')->name('mail.data');
    });

    Route::controller(\App\Http\Controllers\Admin\Mail\MailAddressController::class)->prefix('address')->group(function () {
        Route::get('/', 'index')->name("mail.address");
        Route::get('upsert/{sid?}', 'upsert')->name("mail.address.upsert");

        Route::prefix('detail')->group(function () {
            Route::get('{ma_sid}', 'detail')->name("mail.address.detail");
            Route::get('{ma_sid}/upsert-{type}/{sid?}', 'detailUpsert')->name("mail.address.detail.upsert");
        });

        Route::post('data', 'data')->name('mail.address.data');
        Route::post('fail-excel', 'failExcel')->name('mail.address.fail-excel');
    });
});

// 접속통계
Route::controller(\App\Http\Controllers\Admin\Stat\StatController::class)->prefix('stat')->group(function () {
    Route::get('/', 'index')->name("stat");
    Route::get('referer', 'referer')->name("stat.referer");
    Route::get('data', 'data')->name("stat.data");
});

// auth
Route::controller(\App\Http\Controllers\Admin\Auth\LoginController::class)->prefix('auth')->group(function () {
    Route::post('logout', 'logout')->name('logout');
});

require __DIR__ . '/common.php';
