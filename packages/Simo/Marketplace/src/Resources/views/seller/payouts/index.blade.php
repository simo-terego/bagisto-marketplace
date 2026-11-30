<x-shop::layouts>
    <x-slot:title>
        Payouts
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">Payouts</h1>
        <p class="mt-1 text-sm text-zinc-500">Request a payout of your available balance. The administrator approves it and marks it paid.</p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Dashboard</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">My products</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">My orders</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">Payouts</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Import products</a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Available balance</p>
                <p class="mt-1 text-2xl font-bold text-green-700">{{ core()->formatBasePrice($balance['available']) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Total sales</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($balance['sales']) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Commission</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($balance['commission']) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Already paid out</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($balance['paid']) }}</p>
            </div>
        </div>

        <div class="mt-8 rounded-lg border border-zinc-200 bg-white p-5">
            <h2 class="text-lg font-semibold text-zinc-800">Request a payout</h2>

            @if ($balance['available'] <= 0)
                <p class="mt-2 text-sm text-zinc-600">No balance available yet. Once your products sell, the balance (sales minus commission) appears here.</p>
            @else
                <form method="POST" action="{{ route('shop.marketplace.seller.payouts.store') }}" class="mt-4 flex max-w-md items-end gap-3">
                    @csrf

                    <div class="flex-1">
                        <label class="mb-1 block text-sm font-medium text-zinc-700">Amount (MAD)</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $balance['available'] }}" name="amount" value="{{ old('amount', $balance['available']) }}" required
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <button type="submit" class="rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Request payout</button>
                </form>

                <p class="mt-2 text-xs text-zinc-500">Maximum: {{ core()->formatBasePrice($balance['available']) }}. Pending and approved requests already reduce the available balance.</p>
            @endif
        </div>

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">Payout history</h2>

        @if ($payouts->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No payout requests yet.</p>
        @else
            <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">Requested</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($payouts as $payout)
                            <tr>
                                <td class="px-4 py-3">{{ $payout->created_at->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-3 font-medium">{{ core()->formatBasePrice($payout->amount) }}</td>
                                <td class="px-4 py-3">
                                    @if ($payout->status === 'paid')
                                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">Paid</span>
                                    @elseif ($payout->status === 'approved')
                                        <span class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">Approved</span>
                                    @elseif ($payout->status === 'rejected')
                                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">Rejected</span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
