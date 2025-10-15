<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Line\Http\Controllers\LineController;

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

Route::middleware('auth:api')->get('/line', function (Request $request) {
    return $request->user();
});

Route::post('/line', [LineController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/line')->group(function() {
    Route::post('/store',[LineController::class, 'store'])->name('line.store');
    Route::post('/update',[LineController::class, 'update'])->name('line.update');
    Route::post('/delete',[LineController::class, 'destroy'])->name('line.delete');
    Route::get('/all',[LineController::class, 'allLine'])->name('line.all');
});