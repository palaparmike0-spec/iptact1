<x-layouts.app title="Loan Details">
    <div class="flex flex-col gap-8">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">
                &larr; Back to loans
            </a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">Loan Details</h2>
            <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Debtor</dt>
                    <dd class="mt-1 font-medium">
                        <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-teal-800 hover:underline dark:text-teal-300">
                            {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Type</dt>
                    <dd class="mt-1 font-medium">{{ $loan->type }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Terms</dt>
                    <dd class="mt-1 font-medium">{{ $loan->terms }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Principal</dt>
                    <dd class="mt-1 font-medium tabular-nums">₱{{ number_format($loan->principal, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section class="flex flex-col gap-4">
            <div>
                <h2 class="text-2xl font-semibold">Recorded Payments</h2>
                <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                    {{ number_format($payments->total()) }} {{ Str::plural('payment', $payments->total()) }}
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Payments recorded for loan {{ $loan->id }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-5 py-3 font-semibold">OR No</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payee</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <td class="px-5 py-4">{{ $payment->paid_at->format('M j, Y') }}</td>
                                <td class="px-5 py-4">{{ $payment->receipt_no }}</td>
                                <td class="px-5 py-4">{{ $payment->payor }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->loan_payment_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $payments->links() }}
        </section>
    </div>
</x-layouts.app>
