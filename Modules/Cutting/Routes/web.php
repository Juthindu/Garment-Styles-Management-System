<?php

use Illuminate\Support\Facades\Route;
use Modules\Cutting\Http\Controllers\CuttingLayeringController;
use Modules\Cutting\Http\Controllers\CuttingNumberingController;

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

Route::prefix('cutting')->group(function() {
    Route::get('/', 'CuttingController@index');
});

Route::middleware(['web','auth'])->prefix('admin/cutting')->group(function() {
    Route::get('/',[CuttingNumberingController::class, 'cuttingNumberingManagement'])->name('cutting.numbering.management');
    Route::get('/create',[CuttingNumberingController::class, 'create'])->name('cutting.numbering.create');
    Route::get('/edit/{id}',[CuttingNumberingController::class, 'edit'])->name('cutting.numbering.edit');
});

Route::middleware(['web','auth'])->prefix('admin/cutting/layering')->group(function() {
    Route::get('/',[CuttingLayeringController::class, 'cuttingLayeringManagement'])->name('cutting.layering.management');
    Route::get('/create',[CuttingLayeringController::class, 'create'])->name('cutting.layering.create');
    Route::get('/edit/{id}',[CuttingLayeringController::class, 'edit'])->name('cutting.layering.edit');
});
