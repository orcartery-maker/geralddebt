<x-layouts.app title="Loan #{{ $loan->id }}">
    <div class="flex flex-col gap-5">
        <a href="{{ route('loans.index') }}" class="text-sm font-semibold hover:underline">&larr; Back to loans</a>

        <h1 class="text-3xl font-semibold">Loan #{{ $loan->id }}</h1>

        <dl class="grid gap-4 rounded-xl border border-stone-200 bg-white p-5 text-sm sm:grid-cols-2 dark:border-stone-800 dark:bg-stone-900">
            <div>
                <dt class="font-semibold">Debtor</dt>
                <dd>
                    @if ($loan->debtor)
                        <a href="{{ route('debtors.show', $loan->debtor) }}" class="hover:underline">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</a>
                    @endif
                </dd>
            </div>

            @foreach ([
                'Type' => ucfirst($loan->type),
                'Terms' => $loan->terms,
                'Principal' => '₱'.number_format($loan->principal, 2),
                'Interest Rate' => $loan->interest_rate.'%',
                'Balance' => '₱'.number_format($loan->balance, 2),
                'Start Date' => \Illuminate\Support\Carbon::parse($loan->start_date)->format('M d, Y'),
                'End Date' => \Illuminate\Support\Carbon::parse($loan->end_date)->format('M d, Y'),
                'Release Date' => \Illuminate\Support\Carbon::parse($loan->release_date)->format('M d, Y'),
                'Status' => ucfirst($loan->status),
                'Remarks' => $loan->remarks ?? 'None',
            ] as $label => $value)
                <div>
                    <dt class="font-semibold">{{ $label }}</dt>
                    <dd>{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <h2 class="text-xl font-semibold">Payments</h2>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b border-stone-200 dark:border-stone-800">
                    <tr>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">OR No</th>
                        <th class="px-5 py-3">Payee</th>
                        <th class="px-5 py-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="px-5 py-4">{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('M d, Y') }}</td>
                            <td class="px-5 py-4">{{ $payment->receipt_no }}</td>
                            <td class="px-5 py-4">{{ $payment->payor }}</td>
                            <td class="px-5 py-4 text-right">₱{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center">No payments recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>