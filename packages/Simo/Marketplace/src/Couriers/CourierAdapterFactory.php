<?php

namespace Simo\Marketplace\Couriers;

class CourierAdapterFactory
{
    /**
     * HTTP couriers whose credentials come from the courier record.
     */
    protected static array $httpCouriers = ['sendit', 'ozone', 'cathedis', 'speedaf'];

    /**
     * Resolve a courier adapter by code.
     */
    public static function make(string $code): CourierAdapterInterface
    {
        return match ($code) {
            'amana' => new ManualCourierAdapter,
            'demo' => new DemoCourierAdapter,
            default => in_array($code, self::$httpCouriers, true)
                ? new HttpCourierAdapter($code)
                : throw new \InvalidArgumentException('Unknown courier: '.$code),
        };
    }

    /**
     * Codes of the couriers this package knows about.
     */
    public static function codes(): array
    {
        return [...self::$httpCouriers, 'amana', 'demo'];
    }
}
