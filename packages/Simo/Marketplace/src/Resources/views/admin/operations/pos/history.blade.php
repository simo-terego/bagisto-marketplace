<x-admin::layouts>
    <x-slot:title>
        POS Sales History
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">POS sales history</p>
        <a href="{{ route('admin.marketplace.operations.pos.sale') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Back to sale</a>
    </div>

    @if ($sales->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">No POS sales yet.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Sale</th>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Register</th>
                        <th class="px-4 py-3">Cashier</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Paid</th>
                        <th class="px-4 py-3">Change</th>
                        <th class="px-4 py-3">Discount</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($sales as $sale)
                        <tr>
                            <td class="px-4 py-3 font-medium">#{{ $sale->id }}</td>
                            <td class="px-4 py-3">#{{ $sale->order?->increment_id ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $sale->register?->name ?? '—' }}</td>
                            <td class="px-4 py-3">Admin #{{ $sale->cashier_id }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($sale->total) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($sale->paid) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($sale->change) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($sale->discount_amount) }}</td>
                            <td class="px-4 py-3">{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.marketplace.operations.pos.receipt', $sale->id) }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">Receipt</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
