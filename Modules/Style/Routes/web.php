<?php

use Illuminate\Support\Facades\Route;
use Modules\Style\Http\Controllers\StyleController;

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

Route::prefix('style')->group(function() {
    Route::get('/', 'StyleController@index');
});

Route::middleware(['web','auth'])->prefix('admin/style')->group(function() {
    Route::get('/',[StyleController::class, 'styleManagement'])->name('style.management');
    Route::get('/create',[StyleController::class, 'create'])->name('style.create');
    Route::get('/edit/{id}',[StyleController::class, 'edit'])->name('style.edit');
});
