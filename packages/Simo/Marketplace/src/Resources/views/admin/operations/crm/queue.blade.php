<x-admin::layouts>
    <x-slot:title>
        Call Queue
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">Call queue (oldest first)</p>
        <a href="{{ route('admin.marketplace.operations.crm.index') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Board</a>
    </div>

    @if ($cases->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">No cases waiting for a confirmation call.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">City</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Attempts</th>
                        <th class="px-4 py-3">Placed</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($cases as $case)
                        @php $address = $case->order?->shipping_address ?? $case->order?->billing_address; @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium">#{{ $case->order?->increment_id }}</td>
                            <td class="px-4 py-3">{{ $case->order?->customer_first_name }} {{ $case->order?->customer_last_name }}</td>
                            <td class="px-4 py-3">{{ $address?->phone ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $case->city ?? '—' }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($case->cod_amount) }}</td>
                            <td class="px-4 py-3">{{ $case->call_attempts }}</td>
                            <td class="px-4 py-3">{{ $case->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.marketplace.operations.crm.show', $case->id) }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">Open</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
