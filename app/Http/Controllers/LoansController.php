<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\PaidPaymentSchedule;
use App\Models\Payment;
use Illuminate\View\View;

class LoansController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with('debtor')->latest('id')->paginate(25);

        return view('loans.index', ['loans' => $loans]);
    }

    public function show(Loan $loan): View
    {
        $loan->load(['debtor', 'paymentSchedules']);

        // Loan -> payment schedules -> paid payment schedules -> payments.
        // whereIn lists each receipt once, even if it paid two schedules.
        $payments = Payment::query()
            ->whereIn('id', PaidPaymentSchedule::query()
                ->select('payment_id')
                ->whereIn('payment_schedule_id', $loan->paymentSchedules->pluck('id')))
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        return view('loans.show', ['loan' => $loan, 'payments' => $payments]);
    }
}