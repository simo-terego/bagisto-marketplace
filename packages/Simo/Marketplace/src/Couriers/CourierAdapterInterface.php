<?php

namespace Simo\Marketplace\Couriers;

use Simo\Marketplace\Models\Courier;
use Webkul\Sales\Models\Order;

interface CourierAdapterInterface
{
    /**
     * Courier code (sendit, ozone, cathedis, speedaf, amana, demo).
     */
    public function getCode(): string;

    /**
     * Dispatch an order to the courier.
     *
     * Returns at least: tracking_number (?string), status (string),
     * courier (string). Manual adapters return tracking_number null and
     * status "manual" with human instructions.
     */
    public function dispatch(Order $order, Courier $courier): array;
}
