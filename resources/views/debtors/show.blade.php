<x-layouts.app title="Debtor Details">
    <div class="flex flex-col gap-8">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">
                &larr; Back to debtors
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Debtor Details</h1>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">{{ $debtor->fname }} {{ $debtor->lname }}</h2>
            <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">ID</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Address</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Phone</dt>
                    <dd class="mt-1 font-medium">{{ $debtor->cell_no }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Credit limit</dt>
                    <dd class="mt-1 font-medium tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section class="flex flex-col gap-4">
            <div>
                <h2 class="text-2xl font-semibold">Loans</h2>
                <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                    {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Loans for {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                            <th scope="col" class="px-5 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($loans as $loan)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <td class="px-5 py-4 tabular-nums">{{ $loan->id }}</td>
                                <td class="px-5 py-4">{{ $loan->type }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('loans.show', $loan) }}"
                                        class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans to display.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $loans->links() }}
        </section>
    </div>
</x-layouts.app>
