<?php

namespace App\Services;

use App\Models\Consignment;
use App\Models\Pincode;
use App\Models\PincodeServiceability;

class TrackingService
{
    public function findByAwbOrLr(string $number): ?Consignment
    {
        $number = strtoupper(trim($number));

        return Consignment::query()
            ->with(['events.hub', 'currentHub'])
            ->where('awb_number', $number)
            ->orWhere('lr_number', $number)
            ->first();
    }

    /**
     * @return array{
     *     serviceable: bool,
     *     origin: ?array,
     *     destination: ?array,
     *     tat_days: ?int,
     *     service_type: string,
     *     message: string
     * }
     */
    public function checkServiceability(string $origin, string $destination, string $serviceType = 'surface'): array
    {
        $originPin = Pincode::query()->where('pincode', $origin)->first();
        $destPin = Pincode::query()->where('pincode', $destination)->first();

        if (! $originPin || ! $destPin) {
            return [
                'serviceable' => false,
                'origin' => $originPin ? $this->pinPayload($originPin) : null,
                'destination' => $destPin ? $this->pinPayload($destPin) : null,
                'tat_days' => null,
                'service_type' => $serviceType,
                'message' => 'One or both pincodes were not found in our network database.',
            ];
        }

        if (! $originPin->is_serviceable || ! $destPin->is_serviceable) {
            return [
                'serviceable' => false,
                'origin' => $this->pinPayload($originPin),
                'destination' => $this->pinPayload($destPin),
                'tat_days' => null,
                'service_type' => $serviceType,
                'message' => 'Service is currently unavailable for the selected lane.',
            ];
        }

        $lane = PincodeServiceability::query()
            ->where('origin_pincode', $origin)
            ->where('destination_pincode', $destination)
            ->where('service_type', $serviceType)
            ->where('is_active', true)
            ->first();

        $tat = $lane?->tat_days ?? $this->estimateTat($originPin, $destPin, $serviceType);

        return [
            'serviceable' => true,
            'origin' => $this->pinPayload($originPin),
            'destination' => $this->pinPayload($destPin),
            'tat_days' => $tat,
            'service_type' => $serviceType,
            'base_rate_per_kg' => $lane?->base_rate_per_kg,
            'message' => sprintf(
                'Service available. Estimated TAT: %d business day%s via %s.',
                $tat,
                $tat === 1 ? '' : 's',
                ucfirst($serviceType)
            ),
        ];
    }

    private function pinPayload(Pincode $pin): array
    {
        return [
            'pincode' => $pin->pincode,
            'city' => $pin->city,
            'state' => $pin->state,
            'is_serviceable' => $pin->is_serviceable,
        ];
    }

    private function estimateTat(Pincode $origin, Pincode $destination, string $serviceType): int
    {
        $sameState = $origin->state === $destination->state;
        $base = $sameState ? 2 : 4;

        return match ($serviceType) {
            'express' => max(1, $base - 1),
            'air' => max(1, $base - 2),
            default => $base,
        };
    }
}
