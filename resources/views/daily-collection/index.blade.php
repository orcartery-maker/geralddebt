<x-layouts.app title="Daily Collection">
    <div class="flex flex-col gap-5">
        <h1 class="text-3xl font-semibold">Daily Collection</h1>

        <form method="GET" action="{{ route('daily-collection.index') }}" class="flex items-center gap-3">
            <input type="date" name="date" value="{{ $date->toDateString() }}"
                class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-900">
            <button type="submit"
                class="rounded-md bg-teal-800 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                Go
            </button>
        </form>

        @error('date')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 dark:border-stone-800">
                    <tr>
                        <th class="px-3 py-3">&uarr; Time</th>
                        <th class="px-3 py-3">Loan ID</th>
                        <th class="px-3 py-3">Debtor</th>
                        <th class="px-3 py-3 text-right">Amount</th>
                        <th class="px-3 py-3">Payment Allocation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($payments as $payment)
                        @php
                            $loan = $payment->paidPaymentSchedules->first()?->paymentSchedule?->loan;
                        @endphp
                        <tr class="align-top">
                            <td class="px-3 py-3 whitespace-nowrap">
                                {{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('g:i:s A') }}
                            </td>
                            <td class="px-3 py-3">
                                @if ($loan)
                                    <a href="{{ route('loans.show', $loan) }}" class="font-semibold text-teal-700 hover:underline dark:text-teal-300">{{ $loan->id }}</a>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                @if ($loan?->debtor)
                                    {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                                @endif
                            </td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">₱{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-3 py-3">
                                @foreach ($payment->paidPaymentSchedules as $allocation)
                                    @php
                                        $schedule = $allocation->paymentSchedule;
                                    @endphp
                                    <div class="whitespace-nowrap">
                                        #{{ $schedule->id }}
                                        {{ \Illuminate\Support\Carbon::parse($schedule->date)->format('F j, Y') }}
                                        {{ number_format($schedule->payable, 2) }}
                                        balance {{ number_format($schedule->balance, 2) }}
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-10 text-center">No payments collected on this date.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($payments->isNotEmpty())
                    <tfoot class="border-t border-stone-200 font-semibold dark:border-stone-800">
                        <tr>
                            <td colspan="3" class="px-3 py-3 text-right">Total</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">₱{{ number_format($total, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</x-layouts.app>