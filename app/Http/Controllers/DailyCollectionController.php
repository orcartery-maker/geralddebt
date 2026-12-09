<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyCollectionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = isset($validated['date'])
            ? CarbonImmutable::parse($validated['date'])
            : CarbonImmutable::today('Asia/Manila');

        $payments = Payment::query()
            ->whereDate('paid_at', $date->toDateString())
            ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        return view('daily-collection.index', [
            'date' => $date,
            'payments' => $payments,
            'total' => $payments->sum('amount'),
        ]);
    }
}