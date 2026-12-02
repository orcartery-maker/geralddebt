<x-layouts.app title="Loan #{{ $loan->id }}">
    <div class="flex flex-col gap-5">
        <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-200">&larr; Back to loans</a>

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
            @if ($loan->debtor)
                <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                    {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}
                </p>
            @endif
        </div>

        <dl class="divide-y divide-stone-200 rounded-xl border border-stone-200 bg-white dark:divide-stone-800 dark:border-stone-800 dark:bg-stone-900">
            @foreach ($loan->getAttributes() as $key => $value)
                <div class="flex justify-between gap-4 px-5 py-3 text-sm">
                    <dt class="font-semibold text-stone-700 dark:text-stone-300">{{ Str::headline($key) }}</dt>
                    <dd class="text-right">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</x-layouts.app>