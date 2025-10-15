<?php

use Illuminate\Support\Facades\Route;
use Modules\Line\Http\Controllers\LineController;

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

Route::prefix('line')->group(function() {
    Route::get('/', 'LineController@index');
});

Route::middleware(['web','auth'])->prefix('admin/line')->group(function() {
    Route::get('/',[LineController::class, 'lineManagement'])->name('line.management');
    Route::get('/create',[LineController::class, 'create'])->name('line.create');
    Route::get('/edit/{id}',[LineController::class, 'edit'])->name('line.edit');
});
