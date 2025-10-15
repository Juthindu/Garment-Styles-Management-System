<?php

use Illuminate\Support\Facades\Route;
use Modules\Packing\Http\Controllers\PackingController;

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

Route::prefix('packing')->group(function() {
    Route::get('/', 'PackingController@index');
});

Route::middleware(['web','auth'])->prefix('admin/packing')->group(function() {
    Route::get('/',[PackingController::class, 'packingManagement'])->name('packing.management');
    Route::get('/create',[PackingController::class, 'create'])->name('packing.create');
    Route::get('/edit/{id}',[PackingController::class, 'edit'])->name('packing.edit');
    Route::get('/view/{id}',[PackingController::class, 'show'])->name('packing.show');
    

});
