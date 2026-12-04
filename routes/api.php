<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::fallback(function () {
    return response()->json(['message' => 'API endpoint not found. Please check your request.'], 404);
});

// Nicepay (app/Http/Middleware/VerifyCsrfToken.php CSRF 토큰 비활성화 해줘야함)
Route::controller(\App\Http\Controllers\Nicepay\NicepayController::class)->prefix('nicepay')->group(function () {
    Route::post('{pay_type}/result', 'result'); // 결제 검증
    Route::post('data/data', 'data');
});