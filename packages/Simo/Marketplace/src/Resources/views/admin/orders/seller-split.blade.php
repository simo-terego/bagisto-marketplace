@php
    $sellerItems = $order->items->whereNotNull('seller_id');

    $sellerGroups = $sellerItems->groupBy('seller_id');
@endphp

@if ($sellerGroups->isNotEmpty())
    <div class="mt-6 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
        <p class="text-sm font-semibold text-gray-800 dark:text-white">Marketplace seller split</p>

        <div class="mt-3 grid gap-2 text-sm">
            @foreach ($sellerGroups as $sellerId => $items)
                @php
                    $seller = \Simo\Marketplace\Models\Seller::find($sellerId);
                    $itemsTotal = $items->sum('base_total');
                    $commission = $items->sum('commission_amount');
                @endphp
                <div class="flex flex-wrap justify-between gap-x-5 gap-y-1 border-b border-gray-100 pb-2 last:border-0 last:pb-0 dark:border-gray-800">
                    <span class="text-gray-600 dark:text-gray-300">
                        {{ $seller?->shop_name ?? 'Seller #'.$sellerId }}
                        <span class="text-xs text-gray-400">({{ $items->count() }} item(s))</span>
                    </span>

                    <span class="text-gray-600 dark:text-gray-300">
                        Items {{ core()->formatBasePrice($itemsTotal) }}
                        · Commission {{ core()->formatBasePrice($commission) }}
                        · Payout <span class="font-semibold text-gray-800 dark:text-white">{{ core()->formatBasePrice($itemsTotal - $commission) }}</span>
                    </span>
                </div>
            @endforeach
        </div>
    </div>
@endif
