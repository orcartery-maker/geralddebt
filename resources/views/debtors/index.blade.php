<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <h1 class="text-3xl font-semibold">Debtors</h1>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 dark:border-stone-800">
                    <tr>
                        <th class="px-3 py-3">ID</th>
                        <th class="px-3 py-3">Name</th>
                        <th class="px-3 py-3">Address</th>
                        <th class="px-3 py-3">Phone</th>
                        <th class="px-3 py-3 text-right">Credit Limit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($debtors as $debtor)
                        <tr>
                            <td class="px-3 py-3">{{ $debtor->id }}</td>
                            <td class="px-3 py-3">
                                <a href="{{ route('debtors.show', $debtor) }}" class="font-semibold text-teal-700 hover:underline dark:text-teal-300">{{ $debtor->lname }}, {{ $debtor->fname }}</a>
                            </td>
                            <td class="px-3 py-3">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $debtor->cell_no }}</td>
                            <td class="px-3 py-3 whitespace-nowrap text-right">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-10 text-center">No debtors to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $debtors->links() }}
    </div>
</x-layouts.app>