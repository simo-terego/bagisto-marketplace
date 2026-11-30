@php
    $timeline = \Simo\Marketplace\Support\OrderTimeline::forOrder($order);
    $allowedRequestType = \Simo\Marketplace\Models\ReturnRequest::allowedType($order);
    $pendingRequest = $allowedRequestType
        ? \Simo\Marketplace\Models\ReturnRequest::pendingFor($order->id, $allowedRequestType)
        : null;
@endphp

<div class="mb-8 rounded-xl border border-zinc-200 bg-white p-5 max-md:p-4">
    <h3 class="text-lg font-medium">Order tracking</h3>

    @if ($pendingRequest)
        <p class="mt-3 rounded-md bg-amber-50 px-4 py-3 text-sm font-medium text-yellow-700">Your {{ $pendingRequest->type === 'cancel' ? 'cancellation' : 'return' }} request is pending review.</p>
    @elseif ($allowedRequestType)
        <a href="{{ route('shop.marketplace.customer.returns.create', $order->id) }}" class="mt-3 inline-block rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">{{ $allowedRequestType === 'cancel' ? 'Request cancellation' : 'Request a return' }}</a>
    @endif

    @if ($timeline['terminal'] === 'cancelled')
        <p class="mt-3 rounded-md bg-red-50 px-4 py-3 text-sm font-medium text-red-700">This order was cancelled.</p>
    @elseif ($timeline['terminal'] === 'delivered')
        <p class="mt-3 rounded-md bg-emerald-50 px-4 py-3 text-sm font-medium text-green-700">Delivered — thank you for shopping with us.</p>
    @endif

    <div class="mt-5 flex items-start">
        @foreach ($timeline['steps'] as $index => $step)
            @php
                $done = $timeline['current'] >= $index;
                $isCurrent = $timeline['current'] === $index && $timeline['terminal'] !== 'delivered';
            @endphp

            <div class="flex flex-1 flex-col items-center text-center">
                <div class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-semibold {{ $done ? 'bg-blue-500 text-white' : 'bg-zinc-200 text-zinc-500' }}">
                    @if ($done)
                        ✓
                    @else
                        {{ $index + 1 }}
                    @endif
                </div>

                <p class="mt-2 text-xs font-medium {{ $done ? 'text-zinc-800' : 'text-zinc-400' }}">{{ $step }}</p>

                @if ($index === 0)
                    <p class="text-[11px] text-zinc-400">{{ $timeline['placedAt']->format('d M Y') }}</p>
                @elseif ($isCurrent)
                    <p class="text-[11px] font-medium text-blue-600">Current step</p>
                @endif
            </div>

            @if ($index < count($timeline['steps']) - 1)
                <div class="mt-4 h-0.5 flex-1 {{ $timeline['current'] > $index ? 'bg-blue-500' : 'bg-zinc-200' }}"></div>
            @endif
        @endforeach
    </div>

    @if ($timeline['shipment'])
        <div class="mt-5 rounded-md bg-zinc-50 px-4 py-3 text-sm">
            <p class="font-medium text-zinc-800">Shipment</p>
            <p class="mt-1 text-zinc-600">
                Courier: {{ $timeline['shipment']->carrier_title ?? $timeline['shipment']->carrier_code ?? '—' }}
                @if ($timeline['shipment']->track_number)
                    · Tracking number: <span class="font-medium text-zinc-800">{{ $timeline['shipment']->track_number }}</span>
                @endif
            </p>
            <p class="text-xs text-zinc-400">Shipped on {{ $timeline['shipment']->created_at->format('d M Y H:i') }}</p>
        </div>
    @endif

    @if ($timeline['refund'])
        <div class="mt-3 rounded-md bg-amber-50 px-4 py-3 text-sm">
            <p class="font-medium text-amber-800">Returned / refunded</p>
            <p class="mt-1 text-amber-700">Refund of {{ core()->formatBasePrice($timeline['refund']->grand_total) }} issued on {{ $timeline['refund']->created_at->format('d M Y') }}.</p>
        </div>
    @endif
</div>
