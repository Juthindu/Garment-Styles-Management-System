<?php

use Illuminate\Support\Facades\Route;
use Modules\Employee\Http\Controllers\EmployeeController;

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

Route::prefix('employee')->group(function() {
    Route::get('/', 'EmployeeController@index');
});

Route::middleware(['web','auth'])->prefix('admin/employee')->group(function() {
    Route::get('/',[EmployeeController::class, 'employeeManagement'])->name('employee.management');
    Route::get('/new',[EmployeeController::class, 'newEmployeeManagement'])->name('newEmployee.management');
    Route::get('/create',[EmployeeController::class, 'create'])->name('employee.create');
    Route::get('/edit/{id}',[EmployeeController::class, 'edit'])->name('employee.edit');
});
