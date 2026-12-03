<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <h1 class="text-3xl font-semibold">Loans</h1>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b border-stone-200 dark:border-stone-800">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Debtor Name</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Terms</th>
                        <th class="px-5 py-3 text-right">Principal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="px-5 py-4">
                                <a href="{{ route('loans.show', $loan) }}" class="font-semibold text-teal-700 hover:underline dark:text-teal-300">#{{ $loan->id }}</a>
                            </td>
                            <td class="px-5 py-4">{{ $loan->debtor?->lname }}, {{ $loan->debtor?->fname }}</td>
                            <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                            <td class="px-5 py-4">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right">₱{{ number_format($loan->principal, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>