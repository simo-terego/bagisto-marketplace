<x-admin::layouts>
    <x-slot:title>
        Customers
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">Customers</p>
        <a href="{{ route('admin.marketplace.operations.crm.index') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Back to board</a>
    </div>

    @if (empty($rows))
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">No customers yet.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Orders</th>
                        <th class="px-4 py-3">Total spent</th>
                        <th class="px-4 py-3">Last order</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $row['customer']->first_name }} {{ $row['customer']->last_name }}</td>
                            <td class="px-4 py-3">{{ $row['customer']->email }}</td>
                            <td class="px-4 py-3">{{ $row['customer']->phone ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $row['orders_count'] }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($row['total_spent']) }}</td>
                            <td class="px-4 py-3">{{ $row['last_order_at']?->format('Y-m-d H:i') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
