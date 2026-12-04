<?php

/*
|--------------------------------------------------------------------------
| Common Routes
|--------------------------------------------------------------------------
*/
Route::controller(\App\Http\Controllers\Controller::class)->prefix('common')->group(function () {
    /*
     * File Download URL
     * type => only: 단일, zip: 일괄다운(zip)
     * tbl => 테이블
     * sid => sid 값 enCryptString(sid) 로 암호화해서 전송
     */
    
    Route::get('download/{type}/{case}/{key}', 'fileDownload')->where('type', 'only|zip')->name('download');
    Route::get('fileDownload/{type}/{tbl}/{sid}', 'fileDownload')->where('type', 'only|zip');
    Route::post('captcha-make', 'captchaMake')->name("captcha.make");
    Route::post('tinyUpload', 'tinyUpload')->name("tinyUpload");
    Route::post('plUpload', 'plUpload')->name("plUpload");
});

/*
|--------------------------------------------------------------------------
| Borad Routes
|--------------------------------------------------------------------------
*/
Route::controller(\App\Http\Controllers\Board\BoardController::class)->middleware('board.check')->prefix('board/{code}')->group(function () {
    Route::get('/', 'index')->name('board');
    Route::get('view/{sid}', 'view')->name('board.view');
    Route::get('upsert/{sid?}', 'upsert')->name('board.upsert');
    Route::post('data', 'data')->name('board.data');
});


/*
|--------------------------------------------------------------------------
| Fallback Routes
|--------------------------------------------------------------------------
*/
Route::fallback([\App\Http\Controllers\FallbackController::class, 'handle']);

/*
|--------------------------------------------------------------------------
| inicis
|--------------------------------------------------------------------------
*/
Route::controller(\App\Http\Controllers\InicisController::class)->prefix('inicis')->group(function() {
    Route::post('init', 'INISInit')->name('inicis.init');
    Route::post('result', 'INISResult')->name('inicis.result');
    Route::get('close', 'INISClose')->name('inicis.close');
});

Route::post('payment/init', [\App\Http\Controllers\PaymentController::class, 'init'])->name('payment.init');

Route::match(['get', 'post'], 'kcp/result', [\App\Http\Controllers\Kcp\KcpController::class, 'result'])->name('kcp.result');

Route::controller(\App\Http\Controllers\Toss\TossController::class)->prefix('toss')->group(function () {
    Route::get('success', 'success')->name('toss.success');
    Route::get('fail', 'fail')->name('toss.fail');
});

Route::post('nicepay/result', [\App\Http\Controllers\Nicepay\NicepayController::class, 'result'])->name('nicepay.result');