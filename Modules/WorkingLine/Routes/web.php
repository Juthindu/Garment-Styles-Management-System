<?php

use Illuminate\Support\Facades\Route;
use Modules\WorkingLine\Http\Controllers\WorkingLineController;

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

Route::prefix('workingline')->group(function() {
    Route::get('/', 'WorkingLineController@index');
});

Route::middleware(['web','auth'])->prefix('admin/workingLine')->group(function() {
    Route::get('/',[WorkingLineController::class, 'workingLineManagement'])->name('workingLine.management');
    Route::get('/create',[WorkingLineController::class, 'create'])->name('workingLine.create');
    Route::get('/edit/{id}',[WorkingLineController::class, 'edit'])->name('workingLine.edit');
});
