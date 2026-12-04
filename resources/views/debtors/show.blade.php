<x-layouts.app title="View Debtor">

    <div class="flex flex-col gap-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-teal-600 dark:text-teal-400">
                    DEBTOR PROFILE
                </p>

                <h1 class="mt-1 text-3xl font-bold tracking-tight">
                    {{ $debtor->lname }}, {{ $debtor->fname }}
                </h1>

                <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">
                    Debtor ID: #{{ $debtor->id }}
                </p>
            </div>

            <a href="{{ route('debtors.index') }}"
                class="w-fit rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-100 dark:border-stone-700 dark:hover:bg-stone-800">
                Back to Debtors
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Personal Details
                </h2>

                <div class="space-y-4">

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">First Name</p>
                        <p class="mt-1 font-medium">{{ $debtor->fname }}</p>
                    </div>

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Last Name</p>
                        <p class="mt-1 font-medium">{{ $debtor->lname }}</p>
                    </div>

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Occupation</p>
                        <p class="mt-1 font-medium">{{ $debtor->occupation }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Email Address</p>
                        <p class="mt-1 font-medium">{{ $debtor->email }}</p>
                    </div>

                </div>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Contact and Address
                </h2>

                <div class="space-y-4">

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Cell Number</p>
                        <p class="mt-1 font-medium">{{ $debtor->cell_no }}</p>
                    </div>

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Barangay</p>
                        <p class="mt-1 font-medium">{{ $debtor->barangay }}</p>
                    </div>

                    <div class="border-b border-stone-100 pb-3 dark:border-stone-800">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Town</p>
                        <p class="mt-1 font-medium">{{ $debtor->town }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-stone-500 dark:text-stone-400">Province</p>
                        <p class="mt-1 font-medium">{{ $debtor->province }}</p>
                    </div>

                </div>
            </div>

        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">

            <h2 class="mb-5 text-lg font-semibold">
                Additional Information
            </h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Reference</p>
                    <p class="mt-1 font-medium">{{ $debtor->reference }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Reference Number</p>
                    <p class="mt-1 font-medium">{{ $debtor->reference_no }}</p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 dark:text-stone-400">Credit Limit</p>
                    <p class="mt-1 font-semibold text-teal-700 dark:text-teal-400">
                        ₱{{ number_format($debtor->credit_limit, 2) }}
                    </p>
                </div>

            </div>
        </div>

        <div>
            <div class="mb-4">
                <h2 class="text-xl font-semibold">Loan History</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                    Loans associated with this debtor.
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

                <table class="w-full whitespace-nowrap text-left text-sm">

                    <thead class="bg-stone-100 dark:bg-stone-800">
                        <tr>
                            <th class="px-5 py-3">Loan ID</th>
                            <th class="px-5 py-3">Type</th>
                            <th class="px-5 py-3">Term</th>
                            <th class="px-5 py-3">Principal</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                        @forelse ($debtor->loans as $loan)

                            <tr>
                                <td class="px-5 py-4">#{{ $loan->id }}</td>
                                <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4">
                                    ₱{{ number_format($loan->principal, 2) }}
                                </td>
                                <td class="px-5 py-4">{{ ucfirst($loan->status) }}</td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('loans.show', $loan->id) }}"
                                        class="font-semibold text-teal-700 hover:underline dark:text-teal-400">
                                        View Loan
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-stone-500">
                                    No loan records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>
        </div>

    </div>

</x-layouts.app>
