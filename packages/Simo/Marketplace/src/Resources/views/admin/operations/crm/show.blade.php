<x-admin::layouts>
    <x-slot:title>
        COD Case #{{ $order?->increment_id }}
    </x-slot>

    @php $address = $order?->shipping_address ?? $order?->billing_address; @endphp

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">Order #{{ $order?->increment_id }} — {{ $stages[$case->status] ?? $case->status }}</p>
        <a href="{{ route('admin.marketplace.operations.crm.index') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Back to board</a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="font-semibold">Customer</p>
            <dl class="mt-3 space-y-1 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Name</dt><dd>{{ $order?->customer_first_name }} {{ $order?->customer_last_name }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd>{{ $address?->phone ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd>{{ $order?->customer_email ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">City</dt><dd>{{ $case->city ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Address</dt><dd>{{ $address?->address ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">COD amount</dt><dd class="font-semibold">{{ core()->formatBasePrice($case->cod_amount) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Call attempts</dt><dd>{{ $case->call_attempts }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Courier</dt><dd>{{ $case->courier?->name ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Tracking</dt><dd>{{ $case->tracking_number ?? '—' }}</dd></div>
            </dl>

            <p class="mt-6 font-semibold">Items</p>
            <ul class="mt-2 space-y-1 text-sm">
                @foreach ($order?->items ?? [] as $item)
                    <li class="flex justify-between">
                        <span>{{ $item->name }} × {{ $item->qty_ordered }}</span>
                        <span>{{ core()->formatBasePrice($item->base_total) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">Record a call</p>
                <form method="POST" action="{{ route('admin.marketplace.operations.crm.call', $case->id) }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">Note</label>
                        <textarea name="note" rows="2" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800"></textarea>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">Call back at (reschedule)</label>
                        <input type="datetime-local" name="next_call_at" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="submit" name="outcome" value="confirmed" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">Confirmed</button>
                        <button type="submit" name="outcome" value="no_answer" class="rounded-md bg-yellow-500 px-3 py-1.5 text-xs font-semibold text-white">No answer</button>
                        <button type="submit" name="outcome" value="wrong_number" class="rounded-md bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white">Wrong number</button>
                        <button type="submit" name="outcome" value="refused" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">Refused</button>
                        <button type="submit" name="outcome" value="reschedule" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">Reschedule</button>
                    </div>
                </form>
            </div>

            <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">Move stage manually</p>
                <form method="POST" action="{{ route('admin.marketplace.operations.crm.move', $case->id) }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">Stage</label>
                        <select name="stage" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                            @foreach ($allowedTransitions as $stage)
                                <option value="{{ $stage }}">{{ $stages[$stage] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">COD cash collected (required to mark delivered)</label>
                        <input type="number" step="0.01" min="0" name="cash_collected" value="{{ $case->cod_amount }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">Note</label>
                        <input type="text" name="note" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <button type="submit" class="rounded-md bg-gray-700 px-3 py-1.5 text-xs font-semibold text-white">Move</button>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <p class="font-semibold">Call history</p>
        @if ($callLogs->isEmpty())
            <p class="mt-3 text-sm text-gray-600">No calls recorded yet.</p>
        @else
            <ul class="mt-3 space-y-2 text-sm">
                @foreach ($callLogs as $log)
                    <li class="flex justify-between gap-4 border-b border-gray-100 pb-2 dark:border-gray-800">
                        <span><strong>{{ ucfirst(str_replace('_', ' ', $log->outcome)) }}</strong>@if ($log->note) — {{ $log->note }}@endif</span>
                        <span class="text-gray-500">{{ $log->called_at?->format('Y-m-d H:i') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-admin::layouts>
