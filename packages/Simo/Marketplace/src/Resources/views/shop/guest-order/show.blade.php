<x-shop::layouts>
    <x-slot:title>
        Track Your Order
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">Track your order</h1>
        <p class="mt-1 text-sm text-zinc-500">No account needed — enter your order number and the email used at checkout.</p>

        <form method="POST" action="{{ route('shop.marketplace.guest_order.lookup') }}" class="mt-6 space-y-4 rounded-lg border border-zinc-200 bg-white p-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-zinc-700">Order number *</label>
                <input type="text" name="increment_id" value="{{ old('increment_id') }}" required placeholder="e.g. 000000001" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-700">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Track order</button>
        </form>

        @if ($errors->any())
            <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (! empty($error))
            <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $error }}</div>
        @endif

        @if ($order)
            <div class="mt-6 rounded-lg border border-zinc-200 bg-white p-6">
                <p class="text-sm text-zinc-500">Order #{{ $order->increment_id }} · placed {{ $order->created_at->format('Y-m-d H:i') }}</p>
                <p class="mt-2 text-lg font-semibold text-zinc-800">Status: <span class="capitalize">{{ str_replace('_', ' ', $order->status) }}</span></p>
                <p class="mt-1 text-sm text-zinc-600">Total: {{ core()->formatPrice($order->grand_total) }} · {{ $order->payment_method ?? '' }}</p>

                <h2 class="mt-6 text-sm font-semibold text-zinc-800">Items</h2>
                <ul class="mt-2 divide-y divide-zinc-100 text-sm">
                    @foreach ($order->items as $item)
                        <li class="py-2 flex justify-between gap-4">
                            <span>{{ $item->name }} × {{ $item->qty_ordered }}</span>
                            <span class="font-medium">{{ core()->formatPrice($item->base_total) }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($order->shipping_address)
                    <h2 class="mt-6 text-sm font-semibold text-zinc-800">Deliver to</h2>
                    <p class="mt-1 text-sm text-zinc-600">{{ $order->shipping_address->first_name }} {{ $order->shipping_address->last_name }}, {{ $order->shipping_address->address1 }}, {{ $order->shipping_address->city }}</p>
                @endif
            </div>
        @endif
    </div>
</x-shop::layouts>
