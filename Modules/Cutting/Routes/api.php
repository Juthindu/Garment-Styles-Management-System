<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Cutting\Http\Controllers\CuttingLayeringController;
use Modules\Cutting\Http\Controllers\CuttingNumberingController;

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

Route::middleware('auth:api')->get('/cutting', function (Request $request) {
    return $request->user();
});

Route::post('/cuttingNumbering', [CuttingNumberingController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/cuttingNumbering')->group(function() {
    Route::post('/store',[CuttingNumberingController::class, 'store'])->name('cutting.numbering.store');
    Route::post('/update',[CuttingNumberingController::class, 'update'])->name('cutting.numbering.update');
    Route::post('/delete',[CuttingNumberingController::class, 'destroy'])->name('cutting.numbering.delete');
});

Route::post('/cuttingLayering', [CuttingLayeringController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/cuttingLayering')->group(function() {
    Route::post('/store',[CuttingLayeringController::class, 'store'])->name('cutting.layering.store');
    Route::post('/update',[CuttingLayeringController::class, 'update'])->name('cutting.layering.update');
    Route::post('/delete',[CuttingLayeringController::class, 'destroy'])->name('cutting.layering.delete');
});