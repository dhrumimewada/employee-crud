<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [EmployeeController::class, 'index'])->name('dashboard');
Route::resource('employees', EmployeeController::class)->only(['store', 'update', 'destroy']);
