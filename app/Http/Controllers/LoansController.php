<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class LoansController extends Controller
{
    public function index()
    {
        $loans = Loan::with('debtor')->latest('id')->paginate(25);

        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load('debtor');

        return view('loans.show', compact('loan'));
    }
}