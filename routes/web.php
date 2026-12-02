<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoansController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DebtorController::class, 'index']);

Route::get('/welcome', function () {
    return view('welcome');
});

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);
Route::resource('loans', LoansController::class)->only(['index', 'show']);