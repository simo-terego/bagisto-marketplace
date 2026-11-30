<x-shop::layouts>
    <x-slot:title>
        Coupons
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-800">Coupons &amp; offers</h1>
                <p class="mt-1 text-sm text-zinc-500">Set a % off or a fixed-amount discount on your own products. With a code, buyers enter it at checkout; without a code it applies automatically. Switching a coupon off removes the discount immediately.</p>
            </div>

            <a href="{{ route('shop.marketplace.seller.coupons.create') }}" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">New coupon</a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Dashboard</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">My products</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">My orders</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Payouts</a>
            <a href="{{ route('shop.marketplace.seller.coupons.index') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">Coupons</a>
            <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Reviews</a>
            <a href="{{ route('shop.marketplace.seller.settings.edit') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Store settings</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Import products</a>
        </div>

        @if ($coupons->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">No coupons yet. Create one to offer a discount on your products.</p>
        @else
            <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">Coupon</th>
                            <th class="px-4 py-3">Code</th>
                            <th class="px-4 py-3">Discount</th>
                            <th class="px-4 py-3">Products</th>
                            <th class="px-4 py-3">Dates</th>
                            <th class="px-4 py-3">Used</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $coupon->name }}</td>
                                <td class="px-4 py-3">{{ $coupon->code ?? '— auto-applied' }}</td>
                                <td class="px-4 py-3">
                                    @if ($coupon->discount_type === 'percent')
                                        {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }}%
                                    @else
                                        {{ core()->formatBasePrice($coupon->discount_value) }} off
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $coupon->products->count() }}</td>
                                <td class="px-4 py-3 text-xs">
                                    {{ $coupon->starts_at?->format('Y-m-d') ?? '—' }} → {{ $coupon->ends_at?->format('Y-m-d') ?? '—' }}
                                </td>
                                <td class="px-4 py-3">{{ $coupon->cartRule->times_used ?? 0 }}</td>
                                <td class="px-4 py-3">
                                    @if ($coupon->isLive())
                                        <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Live</span>
                                    @elseif (! $coupon->is_active)
                                        <span class="rounded-full bg-zinc-100 px-2 py-1 text-xs font-medium text-zinc-600">Off</span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700">Scheduled / expired</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('shop.marketplace.seller.coupons.edit', $coupon->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('shop.marketplace.seller.coupons.toggle', $coupon->id) }}">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:underline">{{ $coupon->is_active ? 'Switch off' : 'Switch on' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('shop.marketplace.seller.coupons.destroy', $coupon->id) }}" onsubmit="return confirm('Delete this coupon?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
