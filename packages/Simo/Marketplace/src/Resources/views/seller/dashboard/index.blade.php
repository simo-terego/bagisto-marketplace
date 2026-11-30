<x-shop::layouts>
    <x-slot:title>
        Seller Dashboard
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-800">{{ $seller->shop_name }}</h1>
                <p class="mt-1 text-sm text-zinc-500">
                    Commission rate: {{ $commissionRate }}% · Shop page:
                    <a href="{{ route('shop.marketplace.seller.shop', $seller->slug) }}" class="text-blue-600 hover:underline">/seller/{{ $seller->slug }}</a>
                </p>
            </div>

            <form method="POST" action="{{ route('shop.marketplace.seller.logout') }}">
                @csrf
                <button type="submit" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                    Log out
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">Dashboard</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">My products</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">My orders</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Payouts</a>
            <a href="{{ route('shop.marketplace.seller.coupons.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Coupons</a>
            <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Reviews</a>
            <a href="{{ route('shop.marketplace.seller.settings.edit') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Store settings</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">Import products</a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Products</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $productsCount }}</p>
                <p class="mt-1 text-xs text-zinc-500">{{ $approvedCount }} approved · {{ $pendingCount }} pending</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Orders</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $ordersCount }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Total sales (your items)</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($totalSales) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Commission earned</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($totalCommission) }}</p>
                <p class="mt-1 text-xs text-zinc-500">at {{ $commissionRate }}% of your items</p>
            </div>
        </div>

        <div class="mt-4 rounded-lg border border-green-200 bg-emerald-50 p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-green-700">Available balance for payout</p>
                    <p class="mt-1 text-2xl font-bold text-green-800">{{ core()->formatBasePrice($balance['available']) }}</p>
                    <p class="mt-1 text-xs text-green-700">Sales {{ core()->formatBasePrice($balance['sales']) }} − commission {{ core()->formatBasePrice($balance['commission']) }} − payouts {{ core()->formatBasePrice($balance['reserved']) }}</p>
                </div>

                <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Request payout</a>
            </div>
        </div>

        @if ($approvalRequired)
            <p class="mt-4 text-xs text-zinc-500">New products need administrator approval before they appear on the storefront.</p>
        @endif

        @if ($checklist['pending_products'] || $checklist['low_stock'] || $checklist['unanswered_reviews'])
            <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-5">
                <h2 class="text-sm font-semibold text-amber-800">Action required</h2>
                <ul class="mt-2 list-disc pl-5 text-sm text-amber-700">
                    @if ($checklist['pending_products'])
                        <li>{{ $checklist['pending_products'] }} product(s) waiting for admin approval — <a href="{{ route('shop.marketplace.seller.products.index') }}" class="underline">view products</a></li>
                    @endif
                    @if ($checklist['low_stock'])
                        <li>{{ $checklist['low_stock'] }} product(s) low on stock (5 or fewer left)</li>
                    @endif
                    @if ($checklist['unanswered_reviews'])
                        <li>{{ $checklist['unanswered_reviews'] }} review(s) without a reply — <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="underline">reply now</a></li>
                    @endif
                </ul>
            </div>
        @endif

        <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold text-zinc-800">Sales — last {{ $period }} days ({{ core()->formatBasePrice($revenuePeriod) }})</h2>

            <div class="flex gap-1 text-sm">
                @foreach ([7, 30, 90] as $days)
                    <a href="{{ route('shop.marketplace.seller.dashboard', ['period' => $days]) }}" class="rounded-md px-3 py-1.5 font-medium {{ $period === $days ? 'bg-blue-500 text-white' : 'border border-zinc-300 text-zinc-700 hover:bg-zinc-50' }}">{{ $days }}d</a>
                @endforeach
            </div>
        </div>

        <div class="mt-3 rounded-lg border border-zinc-200 bg-white p-5">
            <div class="flex h-32 items-end gap-1">
                @foreach ($revenueByDay as $day)
                    <div class="flex-1 rounded-t bg-blue-500" style="height: {{ max(2, round($day['revenue'] / $maxDayRevenue * 100)) }}%" title="{{ $day['day'] }}: {{ core()->formatBasePrice($day['revenue']) }} ({{ $day['orders'] }} orders)"></div>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-zinc-500">Daily revenue (after discounts), oldest to newest. Hover a bar for the exact amount. The period buttons switch the chart, the orders table and the product table below.</p>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div>
                <h2 class="text-lg font-semibold text-zinc-800">Orders by status — last {{ $period }} days</h2>
                @if (empty($ordersByStatus))
                    <p class="mt-2 text-sm text-zinc-600">No orders yet.</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">Status</th><th class="px-4 py-3">Orders</th><th class="px-4 py-3">Revenue</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($ordersByStatus as $row)
                                    <tr>
                                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $row['status']) }}</td>
                                        <td class="px-4 py-3">{{ $row['orders'] }}</td>
                                        <td class="px-4 py-3">{{ core()->formatBasePrice($row['revenue']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <h2 class="mt-8 text-lg font-semibold text-zinc-800">Product performance — last {{ $period }} days</h2>
                @if (empty($productPerformance))
                    <p class="mt-2 text-sm text-zinc-600">No products yet.</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">Product</th><th class="px-4 py-3">Views</th><th class="px-4 py-3">Sold</th><th class="px-4 py-3">Revenue</th><th class="px-4 py-3">Views → sale</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($productPerformance as $row)
                                    <tr>
                                        <td class="px-4 py-3">{{ $row['name'] }}</td>
                                        <td class="px-4 py-3">{{ $row['views'] }}</td>
                                        <td class="px-4 py-3">{{ $row['qty'] }}</td>
                                        <td class="px-4 py-3">{{ core()->formatBasePrice($row['revenue']) }}</td>
                                        <td class="px-4 py-3">{{ $row['conversion'] !== null ? $row['conversion'].'%' : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-2 text-xs text-zinc-500">Views are browser page views counted since 29 Nov 2026 (one per page load, repeat views included — not unique visitors). Revenue is after discounts.</p>
                @endif
            </div>

            <div>
                <h2 class="text-lg font-semibold text-zinc-800">Low-stock alerts</h2>
                @if (empty($lowStock))
                    <p class="mt-2 text-sm text-zinc-600">All products have more than 5 units in stock.</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">Product</th><th class="px-4 py-3">Left</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($lowStock as $row)
                                    <tr>
                                        <td class="px-4 py-3">{{ $row['name'] }}</td>
                                        <td class="px-4 py-3 font-semibold {{ $row['qty'] <= 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $row['qty'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <h2 class="mt-8 text-lg font-semibold text-zinc-800">Payout history</h2>
                @if ($payoutHistory->isEmpty())
                    <p class="mt-2 text-sm text-zinc-600">No payout requests yet.</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3">Status</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($payoutHistory as $payout)
                                    <tr>
                                        <td class="px-4 py-3">{{ $payout->created_at->format('Y-m-d') }}</td>
                                        <td class="px-4 py-3">{{ core()->formatBasePrice($payout->amount) }}</td>
                                        <td class="px-4 py-3 capitalize">{{ $payout->status }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">Recent reviews on your products</h2>
        @if ($recentReviews->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No reviews yet.</p>
        @else
            <div class="mt-3 space-y-3">
                @foreach ($recentReviews as $review)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4">
                        <p class="text-sm"><span class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</span> <span class="font-semibold">{{ $review->product->name ?? '' }}</span></p>
                        <p class="mt-1 text-sm text-zinc-700">{{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $review->customer->first_name ?? $review->name }} · {{ $review->created_at->format('Y-m-d') }}</p>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">View all reviews &amp; reply →</a>
        @endif

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">Recent order items</h2>

        @if ($recentItems->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No orders yet.</p>
        @else
            <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Commission</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($recentItems as $item)
                            <tr>
                                <td class="px-4 py-3">#{{ $item->order->increment_id ?? $item->order_id }}</td>
                                <td class="px-4 py-3">{{ $item->name }}</td>
                                <td class="px-4 py-3">{{ $item->qty_ordered }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($item->base_total) }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($item->commission_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
