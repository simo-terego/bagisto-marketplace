<x-shop::layouts>
    <x-slot:title>
        {{ $type === 'cancel' ? 'Cancel order' : 'Return order' }} #{{ $order->increment_id }}
    </x-slot:title>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <a href="{{ route('shop.customers.account.orders.view', $order->id) }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Back to order #{{ $order->increment_id }}</a>

        <h1 class="mt-4 text-2xl font-bold text-zinc-800">{{ $type === 'cancel' ? 'Cancel this order' : 'Return this order' }}</h1>

        @if ($type === 'cancel')
            <p class="mt-1 text-sm text-zinc-500">The order has not shipped yet. Cancelling returns the items to stock and the store will confirm your request.</p>
        @else
            <p class="mt-1 text-sm text-zinc-500">This order was delivered. Tell us why you want to return it and the store will review your request.</p>
        @endif

        <div class="mt-6 rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-sm font-semibold text-zinc-800">Order #{{ $order->increment_id }} · {{ core()->formatBasePrice($order->grand_total) }}</p>
            <ul class="mt-2 space-y-1 text-sm text-zinc-600">
                @foreach ($order->items as $item)
                    <li>{{ $item->qty_ordered }} × {{ $item->name }}</li>
                @endforeach
            </ul>
        </div>

        <form method="POST" action="{{ route('shop.marketplace.customer.returns.store', $order->id) }}" class="mt-6 rounded-lg border border-zinc-200 bg-white p-4">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">

            <label class="block text-sm font-medium text-zinc-700">Reason *</label>
            <textarea name="reason" rows="4" required maxlength="1000" placeholder="{{ $type === 'cancel' ? 'e.g. I ordered by mistake, I no longer need it…' : 'e.g. The product arrived damaged, wrong item, not as described…' }}" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">{{ old('reason') }}</textarea>
            @error('reason')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror

            <button type="submit" class="mt-4 rounded-md bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Send {{ $type === 'cancel' ? 'cancellation' : 'return' }} request</button>
        </form>
    </div>
</x-shop::layouts>
