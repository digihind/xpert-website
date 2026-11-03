<?php

namespace App\Services;

class VolumetricCalculator
{
    public const DIVISOR_AIR = 5000;
    public const DIVISOR_SURFACE = 4000;

    /**
     * Calculate volumetric weight in kg from L×W×H in cm.
     */
    public function volumetricWeight(float $lengthCm, float $widthCm, float $heightCm, int $divisor): float
    {
        if ($divisor <= 0) {
            throw new \InvalidArgumentException('Divisor must be greater than zero.');
        }

        $volume = $lengthCm * $widthCm * $heightCm;

        return round($volume / $divisor, 3);
    }

    /**
     * Chargeable weight is the greater of actual vs volumetric.
     *
     * @return array{
     *     volumetric_weight_kg: float,
     *     actual_weight_kg: float,
     *     chargeable_weight_kg: float,
     *     divisor: int,
     *     mode: string,
     *     formula: string
     * }
     */
    public function calculate(
        float $lengthCm,
        float $widthCm,
        float $heightCm,
        float $actualWeightKg,
        string $mode = 'surface'
    ): array {
        $divisor = $mode === 'air' ? self::DIVISOR_AIR : self::DIVISOR_SURFACE;
        $volumetric = $this->volumetricWeight($lengthCm, $widthCm, $heightCm, $divisor);
        $chargeable = max($actualWeightKg, $volumetric);

        return [
            'volumetric_weight_kg' => $volumetric,
            'actual_weight_kg' => round($actualWeightKg, 3),
            'chargeable_weight_kg' => round($chargeable, 3),
            'divisor' => $divisor,
            'mode' => $mode,
            'formula' => sprintf('(%.2f × %.2f × %.2f) / %d', $lengthCm, $widthCm, $heightCm, $divisor),
        ];
    }
}
