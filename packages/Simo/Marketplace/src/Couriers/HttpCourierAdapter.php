<?php

namespace Simo\Marketplace\Couriers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\Courier;
use Webkul\Sales\Models\Order;

class HttpCourierAdapter implements CourierAdapterInterface
{
    /**
     * Create a config-driven HTTP courier adapter.
     *
     * No courier endpoint is invented here: the merchant fills the
     * courier's api_url and api_key in the courier record (stored
     * encrypted). The adapter POSTs a generic parcel JSON to that URL
     * with a Bearer token and reads tracking_number from the JSON
     * response (tracking_number / trackingNumber / data.tracking_number).
     * Any failure throws so the dispatcher can fall back to a manual
     * tracking number instead of losing the shipment.
     */
    public function __construct(protected string $code) {}

    public function getCode(): string
    {
        return $this->code;
    }

    public function dispatch(Order $order, Courier $courier): array
    {
        $credentials = $courier->api_credentials ?? [];

        $apiUrl = (string) ($credentials['api_url'] ?? '');
        $apiKey = (string) ($credentials['api_key'] ?? '');

        if ($apiUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Courier '.$this->code.' is not configured: set its API URL and API key on the courier record.');
        }

        $address = $order->shipping_address ?? $order->billing_address;

        $response = Http::withToken($apiKey)
            ->timeout(20)
            ->post($apiUrl, [
                'reference' => $order->increment_id,
                'amount' => (float) $order->grand_total,
                'currency' => 'MAD',
                'payment_mode' => 'COD',
                'customer' => [
                    'name' => trim(($order->customer_first_name ?? '').' '.($order->customer_last_name ?? '')),
                    'phone' => $address?->phone ?? '',
                    'city' => $address?->city,
                    'address' => $address?->address,
                ],
            ]);

        if (! $response->successful()) {
            Log::error('Marketplace: courier dispatch failed.', [
                'courier' => $this->code,
                'increment_id' => $order->increment_id,
                'status' => $response->status(),
            ]);

            throw new \RuntimeException('Courier '.$this->code.' responded with HTTP '.$response->status().'.');
        }

        return [
            'tracking_number' => $response->json('tracking_number')
                ?? $response->json('trackingNumber')
                ?? $response->json('data.tracking_number'),
            'status' => 'dispatched',
            'courier' => $this->code,
        ];
    }
}
