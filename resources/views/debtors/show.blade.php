<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-5">
        <a href="{{ route('debtors.index') }}" class="text-sm font-semibold hover:underline">&larr; Back to debtors</a>

        <h1 class="text-3xl font-semibold">{{ $debtor->lname }}, {{ $debtor->fname }}</h1>

        <dl class="grid gap-4 rounded-xl border border-stone-200 bg-white p-5 text-sm sm:grid-cols-2 dark:border-stone-800 dark:bg-stone-900">
            @foreach ([
                'ID' => $debtor->id,
                'Address' => "{$debtor->barangay}, {$debtor->town}, {$debtor->province}",
                'Phone' => $debtor->cell_no,
                'Email' => $debtor->email,
                'Occupation' => $debtor->occupation,
                'Reference' => $debtor->reference,
                'Reference No' => $debtor->reference_no,
                'Credit Limit' => '₱'.number_format($debtor->credit_limit, 2),
            ] as $label => $value)
                <div>
                    <dt class="font-semibold">{{ $label }}</dt>
                    <dd>{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <h2 class="text-xl font-semibold">Loans</h2>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b border-stone-200 dark:border-stone-800">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Terms</th>
                        <th class="px-5 py-3 text-right">Principal</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($debtor->loans as $loan)
                        <tr>
                            <td class="px-5 py-4">
                                <a href="{{ route('loans.show', $loan) }}" class="font-semibold text-teal-700 hover:underline dark:text-teal-300">#{{ $loan->id }}</a>
                            </td>
                            <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                            <td class="px-5 py-4">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right">₱{{ number_format($loan->principal, 2) }}</td>
                            <td class="px-5 py-4">{{ ucfirst($loan->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>