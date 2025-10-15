<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\DailyWorkers\Http\Controllers\DailyWorkersController;
use Modules\Line\Http\Controllers\LineController;
use Modules\Style\Http\Controllers\StyleController;
use Modules\WorkingLine\Http\Controllers\WorkingLineController;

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

Route::middleware('auth:api')->get('/workingline', function (Request $request) {
    return $request->user();
});

Route::post('/workingLine', [WorkingLineController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/workingLine')->group(function() {
    Route::get('/fetch/{id}',[StyleController::class, 'fetchStyle'])->name('fetch.style');
    Route::get('/workers/{line_id}/{date}',[DailyWorkersController::class, 'workerCount'])->name('fetch.workerCount');
    Route::post('/store',[WorkingLineController::class, 'store'])->name('workingLine.store');
    Route::post('/update',[WorkingLineController::class, 'update'])->name('workingLine.update');
    Route::post('/delete',[WorkingLineController::class, 'destroy'])->name('workingLine.delete');
    Route::get('/all',[WorkingLineController::class, 'allLine'])->name('workingLine.all');

});