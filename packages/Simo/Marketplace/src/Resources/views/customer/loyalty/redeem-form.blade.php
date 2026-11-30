@if (auth('customer')->check())
    <div class="mt-4 rounded-md border border-zinc-200 bg-white p-4">
        <p class="text-base font-medium">Loyalty points</p>

        <p class="mt-1 text-sm text-zinc-500">
            You have <span class="font-semibold text-zinc-800">{{ $balance }} points</span>
            ({{ $redeemPoints }} points = {{ core()->formatBasePrice($redeemValue) }} discount).
        </p>

        @if (session('success'))
            <p class="mt-2 text-sm text-green-700">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="mt-2 text-sm text-red-700">{{ session('error') }}</p>
        @endif

        @if ($pendingPoints > 0)
            <p class="mt-2 text-sm text-green-700">
                {{ $pendingPoints }} points applied ({{ core()->formatBasePrice($pendingDiscount) }} discount).
            </p>

            <form method="POST" action="{{ route('shop.marketplace.customer.loyalty.remove') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Remove points discount</button>
            </form>
        @elseif ($balance > 0)
            <form method="POST" action="{{ route('shop.marketplace.customer.loyalty.apply') }}" class="mt-3 flex items-end gap-2">
                @csrf

                <div class="flex-1">
                    <label class="mb-1 block text-xs font-medium text-zinc-600">Points to redeem (max {{ $balance }})</label>
                    <input type="number" min="1" max="{{ $balance }}" name="points" value="{{ $balance }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>

                <button type="submit" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Apply points</button>
            </form>
        @else
            <p class="mt-2 text-sm text-zinc-500">Earn points when your orders are delivered: 1 point per {{ $earnMadPerPoint }} MAD spent.</p>
        @endif

        <p class="mt-2 text-xs text-zinc-400">
            <a href="{{ route('shop.marketplace.customer.loyalty.index') }}" class="text-blue-600 hover:underline">View my points balance and history</a>
        </p>
    </div>
@endif
