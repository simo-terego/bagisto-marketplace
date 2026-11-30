<?php

namespace Simo\Marketplace\Couriers;

use Simo\Marketplace\Models\Courier;
use Webkul\Sales\Models\Order;

class DemoCourierAdapter implements CourierAdapterInterface
{
    public function getCode(): string
    {
        return 'demo';
    }

    public function dispatch(Order $order, Courier $courier): array
    {
        return [
            'tracking_number' => 'DEMO-'.$order->increment_id,
            'status' => 'dispatched',
            'courier' => 'demo',
        ];
    }
}
