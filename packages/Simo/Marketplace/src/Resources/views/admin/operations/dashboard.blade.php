<x-admin::layouts>
    <x-slot:title>
        Operations Dashboard
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">Operations</p>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">New cases today</p>
            <p class="mt-1 text-2xl font-bold">{{ $todayNew }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">Orders today</p>
            <p class="mt-1 text-2xl font-bold">{{ $todayCount }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">Delivered today</p>
            <p class="mt-1 text-2xl font-bold">{{ $todayDelivered }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">Total COD amount</p>
            <p class="mt-1 text-2xl font-bold">{{ core()->formatBasePrice($totalCod) }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="font-semibold">COD cases by stage</p>
            <ul class="mt-3 space-y-1 text-sm">
                @foreach (['new' => 'New', 'calling' => 'Calling', 'confirmed' => 'Confirmed', 'ready_to_ship' => 'Ready to ship', 'dispatched' => 'Dispatched', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'returned' => 'Returned', 'cancelled' => 'Cancelled'] as $stage => $label)
                    <li class="flex justify-between">
                        <span>{{ $label }}</span>
                        <span class="font-semibold">{{ $byStage[$stage] ?? 0 }}</span>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('admin.marketplace.operations.crm.queue') }}" class="mt-4 inline-block rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">Open call queue</a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="font-semibold">Cash in hand per driver</p>
            @if (empty($cashInHand))
                <p class="mt-3 text-sm text-gray-600">No drivers yet.</p>
            @else
                <ul class="mt-3 space-y-1 text-sm">
                    @foreach ($cashInHand as $row)
                        <li class="flex justify-between">
                            <span>{{ $row['driver']->name }}</span>
                            <span class="font-semibold">{{ core()->formatBasePrice($row['amount']) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
            <a href="{{ route('admin.marketplace.operations.settlement.index') }}" class="mt-4 inline-block rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">Cash settlement</a>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <p class="font-semibold">POS registers</p>
        @if ($registers->isEmpty())
            <p class="mt-3 text-sm text-gray-600">No registers yet.</p>
        @else
            <ul class="mt-3 space-y-1 text-sm">
                @foreach ($registers as $register)
                    <li class="flex justify-between">
                        <span>{{ $register->name }} ({{ $register->status }})</span>
                        <span>{{ $register->opened_at?->format('Y-m-d H:i') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
        <a href="{{ route('admin.marketplace.operations.pos.registers') }}" class="mt-4 inline-block rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">POS registers</a>
        @if ($pendingHandovers->isNotEmpty())
            <p class="mt-4 text-sm font-semibold text-yellow-700">{{ $pendingHandovers->count() }} handover request(s) waiting for a decision.</p>
        @endif
    </div>
</x-admin::layouts>
