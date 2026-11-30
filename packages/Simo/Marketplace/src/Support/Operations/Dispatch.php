<?php

namespace Simo\Marketplace\Support\Operations;

use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Carriers\MarketplaceZone;
use Simo\Marketplace\Couriers\CourierAdapterFactory;
use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Models\Shipment;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Repositories\ShipmentRepository;

class Dispatch
{
    /**
     * Assign a ready-to-ship case to a courier or an in-house driver.
     *
     * Creates the shipment (tracking number from the courier adapter
     * when one answers, a manual number otherwise) and moves the case
     * to dispatched in one step.
     */
    public static function dispatchCase(CodCase $case, ?Courier $courier, ?Courier $driver, ?int $agentId = null): Shipment
    {
        $case = app(CodCaseRepository::class)->find($case->id);

        if ($case->status !== CodCase::STAGE_READY_TO_SHIP) {
            throw new \InvalidArgumentException('Only a ready-to-ship case can be dispatched.');
        }

        if (! $courier && ! $driver) {
            throw new \InvalidArgumentException('Choose a courier or a driver.');
        }

        if ($courier && $driver) {
            throw new \InvalidArgumentException('Choose either a courier or a driver, not both.');
        }

        $order = $case->order;
        $zone = Zones::zoneForCity($case->city);
        $note = null;

        if ($driver) {
            $trackingNumber = 'DRV-'.$order->increment_id;
            $deliveryFee = $driver->rateForZone($zone) ?? 0;
        } else {
            $deliveryFee = app(MarketplaceZone::class)->rateForCity($case->city);

            try {
                $result = CourierAdapterFactory::make($courier->code)->dispatch($order, $courier);

                $trackingNumber = $result['tracking_number'] ?? null;
                $note = $result['instructions'] ?? null;
            } catch (\Throwable $e) {
                Log::warning('Marketplace: courier dispatch fell back to manual tracking.', [
                    'courier' => $courier->code,
                    'increment_id' => $order->increment_id,
                    'error' => $e->getMessage(),
                ]);

                $trackingNumber = null;
                $note = 'Courier adapter failed ('.$e->getMessage().'). Enter the tracking number manually.';
            }

            if (! $trackingNumber) {
                $trackingNumber = 'MP-'.$order->increment_id;
            }
        }

        $shipment = app(ShipmentRepository::class)->create([
            'order_id' => $order->id,
            'courier_id' => $courier?->id,
            'driver_id' => $driver?->id,
            'tracking_number' => $trackingNumber,
            'status' => Shipment::STATUS_DISPATCHED,
            'cod_amount' => (float) $case->cod_amount,
            'delivery_fee' => $deliveryFee,
            'dispatched_at' => now(),
        ]);

        app(CodCaseRepository::class)->update([
            'courier_id' => $courier?->id,
            'tracking_number' => $trackingNumber,
        ], $case->id);

        CodPipeline::transition(
            app(CodCaseRepository::class)->find($case->id),
            CodCase::STAGE_DISPATCHED,
            $agentId,
            $note ?? 'Dispatched to '.($driver ? 'driver '.$driver->name : 'courier '.$courier->name).'.'
        );

        return app(ShipmentRepository::class)->find($shipment->id);
    }

    /**
     * Advance a shipment to its next stage.
     */
    public static function advanceShipment(Shipment $shipment, string $toStage, ?int $agentId = null, array $options = []): Shipment
    {
        $shipment = app(ShipmentRepository::class)->find($shipment->id);

        $case = app(CodCaseRepository::class)->findOneWhere(['order_id' => $shipment->order_id]);

        if (! $case) {
            throw new \InvalidArgumentException('No CRM case for this shipment.');
        }

        CodPipeline::transition($case, $toStage, $agentId, $options['note'] ?? null, $options);

        return app(ShipmentRepository::class)->find($shipment->id);
    }

    /**
     * Set the tracking number of a shipment (manual entry).
     */
    public static function setTracking(Shipment $shipment, string $trackingNumber): Shipment
    {
        $shipment = app(ShipmentRepository::class)->find($shipment->id);

        app(ShipmentRepository::class)->update([
            'tracking_number' => $trackingNumber,
        ], $shipment->id);

        $case = app(CodCaseRepository::class)->findOneWhere(['order_id' => $shipment->order_id]);

        if ($case) {
            app(CodCaseRepository::class)->update([
                'tracking_number' => $trackingNumber,
            ], $case->id);
        }

        return app(ShipmentRepository::class)->find($shipment->id);
    }
}
