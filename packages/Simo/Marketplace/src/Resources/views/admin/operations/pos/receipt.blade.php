<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt — Sale #{{ $sale->id }}</title>
    <style>
        @media print { .no-print { display: none; } }
        body { font-family: monospace, monospace; color: #111; }
        .receipt { max-width: 320px; margin: 24px auto; padding: 12px; border: 1px solid #999; }
        .center { text-align: center; }
        .row { display: flex; justify-content: space-between; margin: 4px 0; }
        hr { border: none; border-top: 1px dashed #999; }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <p class="center"><strong>MARKETPLACE</strong><br>POS Receipt</p>
        <hr>
        <div class="row"><span>Sale</span><span>#{{ $sale->id }}</span></div>
        <div class="row"><span>Order</span><span>#{{ $order?->increment_id }}</span></div>
        <div class="row"><span>Register</span><span>{{ $register?->name }}</span></div>
        <div class="row"><span>Date</span><span>{{ $sale->created_at->format('Y-m-d H:i') }}</span></div>
        <hr>
        @foreach ($order?->items ?? [] as $item)
            <div class="row"><span>{{ $item->name }} × {{ $item->qty_ordered }}</span><span>{{ core()->formatBasePrice($item->base_total) }}</span></div>
        @endforeach
        <hr>
        <div class="row"><span>Discount</span><span>{{ core()->formatBasePrice($sale->discount_amount) }}</span></div>
        <div class="row"><strong>Total</strong><strong>{{ core()->formatBasePrice($sale->total) }}</strong></div>
        <div class="row"><span>Paid (cash)</span><span>{{ core()->formatBasePrice($sale->paid) }}</span></div>
        <div class="row"><span>Change</span><span>{{ core()->formatBasePrice($sale->change) }}</span></div>
        <hr>
        <p class="center">Thank you!</p>
    </div>
    <p class="no-print center"><button onclick="window.print()">Print</button></p>
</body>
</html>
