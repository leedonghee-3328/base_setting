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

Route::get('/search', [\App\Http\Controllers\Search\SearchController::class, 'index'])->name('search');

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
	Route::get('/past', 'past')->name('about.past');
	Route::get('/history', 'history')->name('about.history');
	Route::get('/mission', 'mission')->name('about.mission');
	Route::get('/rule', 'rule')->name('about.rule');
	Route::get('/contact', 'contact')->name('about.contact');
	Route::get('/related', 'related')->name('about.related');
});

// 간행/학회지
Route::controller(\App\Http\Controllers\Journal\JournalController::class)->prefix('journal')->group(function () {
	Route::get('/committee', 'committee')->name('journal.committee');
	Route::get('/rule', 'rule')->name('journal.rule');
});

// 청각기관 질환별
Route::controller(\App\Http\Controllers\Organ\DiseaseController::class)->prefix('organ/disease')->group(function () {
	Route::get('/', 'index')->name('disease.index');
	Route::get('{code}', 'show')->where('code', 'C([1-9]|1[0-7])')->name('disease.show');
});

// 청각기관 증상별
Route::controller(\App\Http\Controllers\Organ\SymptomController::class)->prefix('organ/symptom')->group(function () {
	Route::get('/', 'index')->name('symptom.index');
	Route::get('{code}', 'show')->where('code', 'C[1-8]')->name('symptom.show');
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
		Route::get('/csrf', 'csrf')->name('fee.csrf');

		Route::post('Feedata', 'Feedata')->name('fee.data');
		Route::post('kcp-trade', 'kcpTrade')->name('fee.kcp.trade');
	});

});

Route::prefix('auth')->group(function () {
	Route::post('kcp-result', [\App\Http\Controllers\Mypage\FeeController::class, 'kcp'])
		->name('fee.kcp')
		->withoutMiddleware([\App\Http\Middleware\Site\XSSDefense::class]);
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
			Route::get('privacy', 'privacy')->name('privacy');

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
