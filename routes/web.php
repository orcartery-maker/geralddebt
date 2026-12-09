<?php

use App\Http\Controllers\DailyCollectionController;
use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoansController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DebtorController::class, 'index']);

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');
Route::get('/loans', [LoansController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoansController::class, 'show'])->name('loans.show');
Route::get('/daily-collection', [DailyCollectionController::class, 'index'])->name('daily-collection.index');