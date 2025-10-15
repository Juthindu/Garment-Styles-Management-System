<?php

use Illuminate\Support\Facades\Route;
use Modules\Efficiency\Http\Controllers\EfficiencyController;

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

Route::prefix('efficiency')->group(function() {
    Route::get('/', 'EfficiencyController@index');
});

Route::middleware(['web','auth'])->prefix('admin/efficiency')->group(function() {
    Route::get('/',[EfficiencyController::class, 'efficiencyManagement'])->name('efficiency.management');
    Route::get('/create',[EfficiencyController::class, 'create'])->name('efficiency.create');
    Route::get('/edit/{id}',[EfficiencyController::class, 'edit'])->name('efficiency.edit');
});

