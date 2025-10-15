<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Style\Http\Controllers\StyleController;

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

Route::middleware('auth:api')->get('/style', function (Request $request) {
    return $request->user();
});

Route::post('/style', [StyleController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/style')->group(function() {   
    Route::post('/store',[StyleController::class, 'store'])->name('style.store');
    Route::post('/update',[StyleController::class, 'update'])->name('style.update');
    Route::post('/delete',[StyleController::class, 'destroy'])->name('style.delete');
    Route::get('/all',[StyleController::class, 'getAllData'])->name('style.all');
    Route::post('/search',[StyleController::class, 'search'])->name('style.progress');
});