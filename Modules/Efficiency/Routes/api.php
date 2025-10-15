<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Efficiency\Http\Controllers\EfficiencyController;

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

Route::middleware('auth:api')->get('/efficiency', function (Request $request) {
    return $request->user();
});

Route::post('/efficiency', [EfficiencyController::class, 'fetchTableData']);
Route::middleware(['web','auth'])->prefix('admin/efficiency')->group(function() {
    Route::post('/store',[EfficiencyController::class, 'store'])->name('efficiency.store');
    Route::post('/update',[EfficiencyController::class, 'update'])->name('efficiency.update');
    Route::post('/delete',[EfficiencyController::class, 'destroy'])->name('efficiency.delete');
    Route::get('/export',[EfficiencyController::class, 'export'])->name('efficiency.export');
});