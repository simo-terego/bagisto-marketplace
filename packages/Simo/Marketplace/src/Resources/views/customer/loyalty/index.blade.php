<x-shop::layouts.account>
    <x-slot:title>
        Loyalty Points
    </x-slot>

    <div class="max-md:hidden">
        <x-shop::layouts.account.navigation />
    </div>

    <div class="mx-4 flex-auto max-md:mx-6 max-sm:mx-4">
        <div class="mb-8 flex items-center max-sm:mb-5">
            <a class="grid md:hidden" href="{{ route('shop.customers.account.index') }}">
                <span class="icon-arrow-left rtl:icon-arrow-right text-2xl"></span>
            </a>

            <h2 class="text-2xl font-medium ltr:ml-2.5 rtl:mr-2.5 max-sm:text-base md:ltr:ml-0 md:rtl:mr-0">
                Loyalty Points
            </h2>
        </div>

        @if (! $enabled)
            <p class="rounded-md bg-zinc-100 px-4 py-3 text-sm text-zinc-600">Loyalty points are currently disabled by the store.</p>
        @endif

        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <p class="text-sm text-zinc-500">Your balance</p>
            <p class="mt-1 text-3xl font-bold text-zinc-800">{{ $balance }} <span class="text-lg font-medium text-zinc-500">points</span></p>
            <p class="mt-2 text-sm text-zinc-500">
                Earn 1 point per {{ $earnMadPerPoint }} MAD spent on delivered orders.
                {{ $redeemPoints }} points = {{ core()->formatBasePrice($redeemValue) }} discount at checkout.
            </p>
            <p class="mt-1 text-sm text-zinc-500">Points are credited when an order is delivered. If a delivered order is returned, its points are removed.</p>
        </div>

        <h3 class="mt-8 text-lg font-medium">History</h3>

        @if ($entries->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">No points activity yet. Place an order and earn points when it is delivered.</p>
        @else
            <div class="mt-3 overflow-x-auto rounded-xl border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">What happened</th>
                            <th class="px-4 py-3">Points</th>
                            <th class="px-4 py-3">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($entries as $entry)
                            <tr>
                                <td class="px-4 py-3 text-zinc-600">{{ $entry->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    @if ($entry->type === 'earned')
                                        <span class="font-medium text-green-700">Earned</span>
                                    @elseif ($entry->type === 'redeemed')
                                        <span class="font-medium text-blue-700">Redeemed at checkout</span>
                                    @else
                                        <span class="font-medium text-red-700">Removed (return/cancel)</span>
                                    @endif
                                    <span class="block text-xs text-zinc-500">{{ $entry->note }}</span>
                                </td>
                                <td class="px-4 py-3 font-semibold {{ $entry->points >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $entry->points >= 0 ? '+' : '' }}{{ $entry->points }}
                                </td>
                                <td class="px-4 py-3 text-zinc-600">{{ $entry->balance }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts.account>
