<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\DailyWorkers\Http\Controllers\DailyWorkersController;
use Modules\DailyWorkers\Http\Controllers\DailyWorkLineController;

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

Route::middleware('auth:api')->get('/dailyworkers', function (Request $request) {
    return $request->user();
});

Route::post('/dailyWorkers', [DailyWorkersController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/dailyWorkers')->group(function() {
    Route::post('/store',[DailyWorkersController::class, 'store'])->name('dailyWorkers.store');
    Route::post('/update',[DailyWorkersController::class, 'update'])->name('dailyWorkers.update');
    Route::post('/delete',[DailyWorkersController::class, 'destroy'])->name('dailyWorkers.delete');
    Route::post('/all',[DailyWorkersController::class, 'all'])->name('dailyWorkers.all');
    Route::get('/search',[DailyWorkersController::class,'search'])->name('workers.search');
});

Route::post('/dailyWorksLine', [DailyWorkLineController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/dailyWorksLine')->group(function() {
    Route::post('/store',[DailyWorkLineController::class, 'store'])->name('dailyWorksLine.store');
    Route::post('/update',[DailyWorkLineController::class, 'update'])->name('dailyWorksLine.update');
    Route::post('/delete',[DailyWorkLineController::class, 'destroy'])->name('dailyWorksLine.delete');
    
});