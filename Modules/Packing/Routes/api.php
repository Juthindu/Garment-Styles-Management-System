<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Packing\Http\Controllers\PackingController;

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

Route::middleware('auth:api')->get('/packing', function (Request $request) {
    return $request->user();
});

Route::post('/packing', [PackingController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/packing')->group(function() {
    Route::post('/store',[PackingController::class, 'store'])->name('packing.store');
    Route::post('/update',[PackingController::class, 'update'])->name('packing.update');
    Route::post('/delete',[PackingController::class, 'destroy'])->name('packing.delete');
    
});