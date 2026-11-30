<x-admin::layouts>
    <x-slot:title>
        POS Sale
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">POS — {{ $register->name }}</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.marketplace.operations.pos.held') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Held ({{ $held->count() }}) · Approvals ({{ $pendingApprovals->count() }})</a>
            <a href="{{ route('admin.marketplace.operations.pos.history') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Sales history</a>
            <a href="{{ route('admin.marketplace.operations.pos.registers') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Registers</a>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div>
            <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">Find a product</p>
                <form method="GET" action="{{ route('admin.marketplace.operations.pos.sale') }}" class="mt-3 flex gap-2">
                    <input type="text" name="q" value="{{ $query ?? '' }}" placeholder="Name or SKU" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Search</button>
                </form>

                @if (! empty($searchResults))
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($searchResults as $product)
                            <li class="flex items-center justify-between gap-2 border-b border-gray-100 pb-2 dark:border-gray-800">
                                <span>{{ $product['name'] }} <span class="text-gray-500">({{ $product['sku'] }})</span> — {{ $product['price_formatted'] }}</span>
                                <form method="POST" action="{{ route('admin.marketplace.operations.pos.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">Add</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">Customer</p>
                @if ($customerData)
                    <p class="mt-2 text-sm">{{ $customerData['first_name'] }} {{ $customerData['last_name'] }}@if ($customerData['customer_id']) (registered)@endif — {{ $customerData['phone'] }} — {{ $customerData['city'] }}</p>
                @else
                    <p class="mt-2 text-sm text-gray-600">Walk-in customer.</p>
                @endif
                <form method="POST" action="{{ route('admin.marketplace.operations.pos.customer') }}" class="mt-3 space-y-2">
                    @csrf
                    <input type="email" name="email" placeholder="Registered customer email (optional)" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex gap-2">
                        <input type="text" name="first_name" placeholder="First name" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                        <input type="text" name="last_name" placeholder="Last name" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="phone" placeholder="Phone" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                        <input type="text" name="city" placeholder="City" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <button type="submit" class="rounded-md bg-gray-700 px-3 py-1.5 text-xs font-semibold text-white">Set customer</button>
                </form>
            </div>
        </div>

        <div>
            <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">Cart</p>
                @if ($cart->items->isEmpty())
                    <p class="mt-3 text-sm text-gray-600">Cart is empty. Search and add products.</p>
                @else
                    <table class="mt-3 w-full text-left text-sm">
                        <thead class="text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2">Product</th>
                                <th class="py-2">Price</th>
                                <th class="py-2">Qty</th>
                                <th class="py-2">Total</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($cart->items as $item)
                                <tr>
                                    <td class="py-2">{{ $item->name }}</td>
                                    <td class="py-2">{{ core()->formatBasePrice($item->base_price) }}</td>
                                    <td class="py-2">
                                        <form method="POST" action="{{ route('admin.marketplace.operations.pos.update') }}" class="flex gap-1">
                                            @csrf
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <input type="number" min="0" name="quantity" value="{{ $item->quantity }}" class="w-16 rounded-md border border-gray-300 px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-800">
                                            <button type="submit" class="rounded-md bg-gray-600 px-2 py-1 text-xs font-semibold text-white">Set</button>
                                        </form>
                                    </td>
                                    <td class="py-2">{{ core()->formatBasePrice($item->base_total) }}</td>
                                    <td class="py-2">
                                        <form method="POST" action="{{ route('admin.marketplace.operations.pos.remove') }}">
                                            @csrf
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <button type="submit" class="rounded-md bg-red-600 px-2 py-1 text-xs font-semibold text-white">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <dl class="mt-4 space-y-1 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd>{{ core()->formatBasePrice($cart->sub_total) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Discount</dt><dd>{{ core()->formatBasePrice($discount) }}</dd></div>
                        <div class="flex justify-between font-semibold"><dt>Total</dt><dd>{{ core()->formatBasePrice(max(0, $cart->grand_total - $discount)) }}</dd></div>
                    </dl>

                    <form method="POST" action="{{ route('admin.marketplace.operations.pos.discount') }}" class="mt-3 flex gap-2">
                        @csrf
                        <input type="number" step="0.01" min="0" name="discount" value="{{ $discount }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                        <button type="submit" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">Apply discount</button>
                    </form>
                    <p class="mt-1 text-xs text-gray-500">Cashier limit without approval: {{ core()->formatBasePrice($maxDiscount) }}. Above that, the sale waits for admin approval.</p>

                    <form method="POST" action="{{ route('admin.marketplace.operations.pos.checkout') }}" class="mt-4 flex gap-2">
                        @csrf
                        <input type="number" step="0.01" min="0" name="paid" placeholder="Cash paid (MAD)" required class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                        <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white">Charge</button>
                    </form>

                    <form method="POST" action="{{ route('admin.marketplace.operations.pos.hold') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="rounded-md bg-yellow-500 px-3 py-1.5 text-xs font-semibold text-white">Hold cart</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-admin::layouts>
