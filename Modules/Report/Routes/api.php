<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Report\Http\Controllers\ReportController;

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

Route::middleware('auth:api')->get('/report', function (Request $request) {
    return $request->user();
});

Route::middleware(['web','auth'])->prefix('admin/report')->group(function() {
    Route::post('/show',[ReportController::class, 'show'])->name('report.show');
    Route::get('/report/generate', [ReportController::class, 'export'])->name('report.generate');
});