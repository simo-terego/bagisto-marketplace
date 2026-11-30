<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Support\Operations\CodPipeline;
use Webkul\Sales\Models\Order;

class CodCaseListener
{
    /**
     * Open a CRM case for every new cash-on-delivery order.
     */
    public function handle($order): void
    {
        if (! $order instanceof Order) {
            return;
        }

        if (($order->payment?->method ?? null) !== 'cashondelivery') {
            return;
        }

        if ($order->status !== Order::STATUS_PENDING) {
            return;
        }

        CodPipeline::createCaseForOrder($order);
    }
}
