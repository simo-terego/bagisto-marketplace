<x-admin::layouts>
    <x-slot:title>
        Cash Settlement
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">Cash settlement</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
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

            <p class="mt-6 font-semibold">Request a handover</p>
            <form method="POST" action="{{ route('admin.marketplace.operations.settlement.request') }}" class="mt-3 space-y-3">
                @csrf
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-500">Driver</label>
                    <select name="driver_id" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                        @foreach ($cashInHand as $row)
                            <option value="{{ $row['driver']->id }}">{{ $row['driver']->name }} (holds {{ core()->formatBasePrice($row['amount']) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-500">Amount (MAD)</label>
                    <input type="number" step="0.01" min="0.01" name="amount" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-500">Note</label>
                    <input type="text" name="note" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">Request handover</button>
            </form>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="font-semibold">Pending handovers</p>
            @if ($pending->isEmpty())
                <p class="mt-3 text-sm text-gray-600">No pending handovers.</p>
            @else
                <ul class="mt-3 space-y-3 text-sm">
                    @foreach ($pending as $movement)
                        <li class="rounded-md border border-gray-200 p-3 dark:border-gray-700">
                            <p><strong>{{ $movement->driver?->name ?? '—' }}</strong> — {{ core()->formatBasePrice($movement->amount) }}</p>
                            @if ($movement->audit_note)
                                <p class="text-gray-600">{{ $movement->audit_note }}</p>
                            @endif
                            <p class="text-xs text-gray-500">{{ $movement->created_at->format('Y-m-d H:i') }}</p>
                            <div class="mt-2 flex gap-2">
                                <form method="POST" action="{{ route('admin.marketplace.operations.settlement.decide', $movement->id) }}">
                                    @csrf
                                    <input type="hidden" name="decision" value="accept">
                                    <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">Accept</button>
                                </form>
                                <form method="POST" action="{{ route('admin.marketplace.operations.settlement.decide', $movement->id) }}">
                                    @csrf
                                    <input type="hidden" name="decision" value="reject">
                                    <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">Reject</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <p class="font-semibold">Cash ledger</p>
        @if ($ledger->isEmpty())
            <p class="mt-3 text-sm text-gray-600">No cash movements yet.</p>
        @else
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Driver</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Note</th>
                            <th class="px-4 py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($ledger as $movement)
                            <tr>
                                <td class="px-4 py-3">{{ ucfirst(str_replace('_', ' ', $movement->type)) }}</td>
                                <td class="px-4 py-3">{{ $movement->driver?->name ?? '—' }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($movement->amount) }}</td>
                                <td class="px-4 py-3">{{ ucfirst($movement->status) }}</td>
                                <td class="px-4 py-3">{{ $movement->audit_note ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $movement->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin::layouts>
