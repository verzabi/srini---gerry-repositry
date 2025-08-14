<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
Route::get('/', function () {
    return redirect()->route('expenses.index');
});

Route::resource('expenses', ExpenseController::class);
 Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/filteratepicker', [ExpenseController::class, 'filterdatepicker'])->name('expenses.filter');



