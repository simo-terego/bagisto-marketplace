<x-admin::layouts>
    <x-slot:title>
        Seller Coupons
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">Seller coupons</p>
    </div>

    <p class="mt-1 text-sm text-gray-500">Every coupon a seller created, with the discount, the products it covers and how often it was used. Sellers manage their own coupons; this page is read-only.</p>

    @if ($coupons->isEmpty())
        <p class="mt-6 text-sm text-gray-600">No seller coupons yet.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
            <table class="w-full bg-white text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Coupon</th>
                        <th class="px-4 py-3">Seller</th>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Discount</th>
                        <th class="px-4 py-3">Products</th>
                        <th class="px-4 py-3">Dates</th>
                        <th class="px-4 py-3">Used</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $coupon->name }}</td>
                            <td class="px-4 py-3">{{ $coupon->seller->shop_name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $coupon->code ?? '— auto' }}</td>
                            <td class="px-4 py-3">
                                @if ($coupon->discount_type === 'percent')
                                    {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }}%
                                @else
                                    {{ core()->formatBasePrice($coupon->discount_value) }} off
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $coupon->products->pluck('sku')->join(', ') }}</td>
                            <td class="px-4 py-3 text-xs">
                                {{ $coupon->starts_at?->format('Y-m-d') ?? '—' }} → {{ $coupon->ends_at?->format('Y-m-d') ?? '—' }}
                            </td>
                            <td class="px-4 py-3">{{ $coupon->cartRule->times_used ?? 0 }}</td>
                            <td class="px-4 py-3">
                                @if ($coupon->isLive())
                                    <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Live</span>
                                @elseif (! $coupon->is_active)
                                    <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">Off</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700">Scheduled / expired</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $coupons->links() }}
        </div>
    @endif
</x-admin::layouts>
