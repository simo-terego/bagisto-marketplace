<?php

namespace Simo\Marketplace\Couriers;

use Simo\Marketplace\Models\Courier;
use Webkul\Sales\Models\Order;

class ManualCourierAdapter implements CourierAdapterInterface
{
    /**
     * Amana has no self-serve dispatch API wired here: parcels are handed
     * over manually at an Amana agency, so dispatch only records the
     * intent and tells the operator what to do.
     */
    public function getCode(): string
    {
        return 'amana';
    }

    public function dispatch(Order $order, Courier $courier): array
    {
        return [
            'tracking_number' => null,
            'status' => 'manual',
            'courier' => 'amana',
            'instructions' => 'Hand the parcel to an Amana agency with the order increment id '.$order->increment_id.' and enter the tracking number they issue.',
        ];
    }
}
