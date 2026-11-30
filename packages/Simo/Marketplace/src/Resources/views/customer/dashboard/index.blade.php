<x-shop::layouts>
    <x-slot:title>
        My Marketplace
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">My Marketplace</h1>
        <p class="mt-1 text-sm text-zinc-500">Wishlist, followed shops, recently viewed, addresses, loyalty points and your reviews — in one place.</p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Loyalty points</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $loyaltyBalance }}</p>
                <a href="{{ route('shop.marketplace.customer.loyalty.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">View points &rarr;</a>
            </div>
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Wishlist items</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $wishlistItems->count() }}</p>
                <a href="{{ route('shop.customers.account.wishlist.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">View wishlist &rarr;</a>
            </div>
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Shops followed</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $follows->count() }}</p>
                <a href="{{ route('shop.marketplace.customer.follows.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">View following &rarr;</a>
            </div>
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Saved addresses</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $addresses->count() }}</p>
                <a href="{{ route('shop.customers.account.addresses.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">Manage addresses &rarr;</a>
            </div>
        </div>

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Last orders</h2>
        @if ($recentOrders->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No orders yet.</p>
        @else
            <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="px-4 py-3 font-medium">#{{ $order->increment_id }}</td>
                                <td class="px-4 py-3 text-zinc-600">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $order->status }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($order->grand_total) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('shop.customers.account.orders.view', $order->id) }}" class="font-medium text-blue-600 hover:underline">View</a>
                                    <span class="mx-1 text-zinc-300">|</span>
                                    <a href="{{ route('shop.customers.account.orders.reorder', $order->id) }}" class="font-medium text-blue-600 hover:underline">Reorder</a>
                                    @if (\Simo\Marketplace\Models\ReturnRequest::allowedType($order))
                                        <span class="mx-1 text-zinc-300">|</span>
                                        <a href="{{ route('shop.marketplace.customer.returns.create', $order->id) }}" class="font-medium text-blue-600 hover:underline">{{ \Simo\Marketplace\Models\ReturnRequest::allowedType($order) === 'cancel' ? 'Cancel' : 'Return' }}</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <a href="{{ route('shop.customers.account.orders.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">All orders &rarr;</a>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Top ordered products</h2>
        @if ($topOrdered->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">Products you order will show up here.</p>
        @else
            <div class="mt-3 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($topOrdered as $row)
                    @php $flat = $topProducts->get($row->product_id); @endphp
                    @if ($flat)
                        <a href="{{ route('shop.product_or_category.index', $flat->url_key) }}" class="group overflow-hidden rounded-lg border border-zinc-200 bg-white hover:shadow-md">
                            @if ($flat->base_image)
                                <img src="{{ Storage::url($flat->base_image) }}" alt="{{ $flat->name }}" loading="lazy" class="h-40 w-full object-cover">
                            @endif
                            <div class="p-3">
                                <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $flat->name }}</p>
                                <p class="mt-1 text-sm font-bold">{{ core()->formatPrice($flat->special_price ?: $flat->price) }}</p>
                                <p class="mt-1 text-xs text-zinc-500">Ordered {{ (int) $row->total_qty }} time(s)</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Cancel / return requests</h2>
        @if ($returnRequests->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No requests yet. You can ask to cancel an unshipped order or return a delivered one from the order page.</p>
        @else
            <div class="mt-3 space-y-3">
                @foreach ($returnRequests as $request)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4 text-sm">
                        <p class="font-semibold text-zinc-800">{{ $request->type === 'cancel' ? 'Cancellation' : 'Return' }} — Order #{{ $request->order?->increment_id ?? $request->order_id }}</p>
                        <p class="mt-1 text-zinc-700">{{ $request->reason }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $request->created_at->format('d M Y H:i') }} · {{ ucfirst($request->status) }}{{ $request->admin_note ? ' — '.$request->admin_note : '' }}</p>
                    </div>
                @endforeach
            </div>
        @endif
        <a href="{{ route('shop.marketplace.customer.returns.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">All requests &rarr;</a>

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Wishlist</h2>
        @if ($wishlistItems->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">Your wishlist is empty. Tap the heart on any product to save it for later.</p>
        @else
            <div class="mt-3 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($wishlistItems as $item)
                    @php $flat = $wishlistProducts->get($item->product_id); @endphp
                    @if ($flat)
                        <a href="{{ route('shop.product_or_category.index', $flat->url_key) }}" class="group overflow-hidden rounded-lg border border-zinc-200 bg-white hover:shadow-md">
                            @if ($flat->base_image)
                                <img src="{{ Storage::url($flat->base_image) }}" alt="{{ $flat->name }}" loading="lazy" class="h-40 w-full object-cover">
                            @endif
                            <div class="p-3">
                                <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $flat->name }}</p>
                                <p class="mt-1 text-sm font-bold">{{ core()->formatPrice($flat->special_price ?: $flat->price) }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
            <a href="{{ route('shop.customers.account.wishlist.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">Open wishlist to move items to cart &rarr;</a>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Shops you follow</h2>
        @if ($follows->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">You are not following any shop yet. Visit a shop page and tap “Follow this shop”.</p>
        @else
            <div class="mt-3 grid gap-3 md:grid-cols-2">
                @foreach ($follows as $follow)
                    <a href="{{ route('shop.marketplace.seller.shop', $follow->seller->slug) }}" class="rounded-lg border border-zinc-200 bg-white p-4 hover:shadow-md">
                        <p class="text-sm font-semibold text-zinc-800">{{ $follow->seller->shop_name }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $follow->seller->description ? mb_substr($follow->seller->description, 0, 100) : '' }}</p>
                    </a>
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Recently viewed</h2>
        @if ($recentlyViewed->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">Products you view will show up here.</p>
        @else
            <div class="mt-3 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($recentlyViewed as $viewed)
                    @php $flat = $recentProducts->get($viewed->product_id); @endphp
                    @if ($flat)
                        <a href="{{ route('shop.product_or_category.index', $flat->url_key) }}" class="group overflow-hidden rounded-lg border border-zinc-200 bg-white hover:shadow-md">
                            @if ($flat->base_image)
                                <img src="{{ Storage::url($flat->base_image) }}" alt="{{ $flat->name }}" loading="lazy" class="h-40 w-full object-cover">
                            @endif
                            <div class="p-3">
                                <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $flat->name }}</p>
                                <p class="mt-1 text-sm font-bold">{{ core()->formatPrice($flat->special_price ?: $flat->price) }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Review your purchases</h2>
        @if ($reviewable->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No purchases waiting for a review.</p>
        @else
            <div class="mt-3 space-y-4">
                @foreach ($reviewable as $row)
                    <form method="POST" action="{{ route('shop.marketplace.customer.reviews.store') }}" class="rounded-lg border border-zinc-200 bg-white p-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $row->product_id }}">
                        <p class="text-sm font-semibold text-zinc-800">{{ $row->name }}</p>
                        <div class="mt-2 grid gap-3 md:grid-cols-3">
                            <div>
                                <label class="block text-xs font-medium text-zinc-600">Rating (1–5) *</label>
                                <select name="rating" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                                    <option value="5">5 — Excellent</option>
                                    <option value="4">4 — Good</option>
                                    <option value="3">3 — OK</option>
                                    <option value="2">2 — Poor</option>
                                    <option value="1">1 — Bad</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-zinc-600">Title</label>
                                <input type="text" name="title" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="block text-xs font-medium text-zinc-600">Your review *</label>
                            <textarea name="comment" rows="2" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"></textarea>
                        </div>
                        <button type="submit" class="mt-3 rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Publish review</button>
                    </form>
                @endforeach
            </div>
        @endif

        @if ($myReviews->isNotEmpty())
            <h2 class="mt-10 text-lg font-semibold text-zinc-800">Your reviews</h2>
            <div class="mt-3 space-y-3">
                @foreach ($myReviews as $review)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4">
                        <p class="text-sm"><span class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</span> <span class="font-semibold">{{ $review->product->name ?? '' }}</span></p>
                        <p class="mt-1 text-sm text-zinc-700">{{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $review->created_at->format('Y-m-d') }} · {{ $review->status }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">Saved addresses</h2>
        @if ($addresses->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No saved addresses yet.</p>
        @else
            <div class="mt-3 grid gap-3 md:grid-cols-2">
                @foreach ($addresses as $address)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4 text-sm text-zinc-700">
                        <p class="font-semibold">{{ $address->first_name }} {{ $address->last_name }}</p>
                        <p>{{ $address->address1 }}, {{ $address->city }} {{ $address->postcode }}</p>
                        <p class="text-xs text-zinc-500">{{ $address->phone }}</p>
                    </div>
                @endforeach
            </div>
        @endif
        <a href="{{ route('shop.customers.account.addresses.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">Manage addresses &rarr;</a>
    </div>
</x-shop::layouts>
