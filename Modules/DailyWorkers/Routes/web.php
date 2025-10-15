<?php

use Illuminate\Support\Facades\Route;
use Modules\DailyWorkers\Http\Controllers\DailyWorkersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('dailyworkers')->group(function() {
    Route::get('/', 'DailyWorkersController@index');
});

Route::middleware(['web','auth'])->prefix('admin/dailyWorkers')->group(function() {
    Route::get('/',[DailyWorkersController::class, 'dailyWorkersManagement'])->name('dailyWorkers.management');
    Route::get('/create',[DailyWorkersController::class, 'create'])->name('dailyWorkers.create');
    Route::get('/edit/{id}',[DailyWorkersController::class, 'edit'])->name('dailyWorkers.edit');
    Route::get('/view/{id}',[DailyWorkersController::class, 'show'])->name('dailyWorkers.show');
});
