<x-layouts.app title="View Loan">

    <div class="flex flex-col gap-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-teal-600 dark:text-teal-400">
                    LOAN RECORD
                </p>

                <h1 class="mt-1 text-3xl font-bold tracking-tight">
                    Loan #{{ $loan->id }}
                </h1>

                <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">
                    Complete information about this loan.
                </p>
            </div>

            <a href="{{ route('loans.index') }}"
                class="w-fit rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-100 dark:border-stone-700 dark:hover:bg-stone-800">
                Back to Loans
            </a>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">
                        Principal Amount
                    </p>

                    <h2 class="mt-2 text-3xl font-bold text-teal-700 dark:text-teal-400">
                        ₱{{ number_format($loan->principal, 2) }}
                    </h2>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">
                        Loan Status
                    </p>

                    <p class="mt-2 inline-block rounded-full bg-teal-50 px-4 py-2 text-sm font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                        {{ ucfirst($loan->status) }}
                    </p>
                </div>

            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Loan Details
                </h2>

                <div class="space-y-4">

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Loan ID</p>
                        <p class="mt-1 font-medium">#{{ $loan->id }}</p>
                    </div>

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Loan Type</p>
                        <p class="mt-1 font-medium">{{ ucfirst($loan->type) }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Loan Term</p>
                        <p class="mt-1 font-medium">{{ $loan->terms }}</p>
                    </div>

                </div>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Debtor Information
                </h2>

                <div class="space-y-4">

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Debtor Name</p>
                        <p class="mt-1 font-medium">
                            {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}
                        </p>
                    </div>

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Email Address</p>
                        <p class="mt-1 font-medium">{{ $loan->debtor->email }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Cell Number</p>
                        <p class="mt-1 font-medium">{{ $loan->debtor->cell_no }}</p>
                    </div>

                </div>
            </div>

        </div>

        <div>
            <div class="mb-4">
                <h2 class="text-xl font-semibold">Payment History</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                    Scheduled payment records for this loan.
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="bg-stone-100 dark:bg-stone-800">
                        <tr>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3">OR No</th>
                            <th class="px-5 py-3">Payee</th>
                            <th class="px-5 py-3">Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                        @forelse ($loan->paymentSchedules as $payment)

                            <tr>
                                <td class="px-5 py-4">{{ $payment->date }}</td>
                                <td class="px-5 py-4">-</td>
                                <td class="px-5 py-4">-</td>
                                <td class="px-5 py-4 font-medium">
                                    ₱{{ number_format($payment->payable, 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-stone-500">
                                    No payment records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>
        </div>

    </div>

</x-layouts.app>
