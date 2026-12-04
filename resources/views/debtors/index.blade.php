<x-layouts.app title="Debtors">

    <div class="flex flex-col gap-5">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Debtors
            </h1>

            <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">
                {{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead class="border-b border-stone-200 bg-teal-800 text-white dark:border-stone-800">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Name</th>
                        <th class="px-5 py-3 font-semibold">Location</th>
                        <th class="px-5 py-3 font-semibold">Occupation</th>
                        <th class="px-5 py-3 text-right font-semibold">Credit Limit</th>
                        <th class="px-5 py-3 text-right font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                    @forelse ($debtors as $debtor)

                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">

                            <td class="px-5 py-4 font-semibold">
                                {{ $debtor->lname }}, {{ $debtor->fname }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $debtor->town }}, {{ $debtor->province }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $debtor->occupation }}
                            </td>

                            <td class="px-5 py-4 text-right">
                                ₱{{ number_format($debtor->credit_limit, 2) }}
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('debtors.show', $debtor) }}"
                                    class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200">
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-stone-500">
                                No debtors to display.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $debtors->links() }}

    </div>

</x-layouts.app>
