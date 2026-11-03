<?php

namespace App\Support;

use Illuminate\Support\Str;

final class IndiaMap
{
    public const VIEW_W = 560;

    public const VIEW_H = 640;

    public const PAD = 8;

    private const LON_MIN = 68.0;

    private const LON_MAX = 97.5;

    private const LAT_MIN = 6.5;

    private const LAT_MAX = 37.1;

    /**
     * Approximate lat/lng for known hub cities.
     *
     * @return array<string, array{lat: float, lng: float}>
     */
    public static function cityCoordinates(): array
    {
        return [
            'jamshedpur' => ['lat' => 22.8046, 'lng' => 86.2029],
            'ahmadabad' => ['lat' => 23.0225, 'lng' => 72.5714],
            'ahmedabad' => ['lat' => 23.0225, 'lng' => 72.5714],
            'bangalore' => ['lat' => 12.9716, 'lng' => 77.5946],
            'bengaluru' => ['lat' => 12.9716, 'lng' => 77.5946],
            'chennai' => ['lat' => 13.0827, 'lng' => 80.2707],
            'delhi' => ['lat' => 28.6139, 'lng' => 77.2090],
            'delhi/ncr' => ['lat' => 28.6139, 'lng' => 77.2090],
            'new delhi' => ['lat' => 28.6139, 'lng' => 77.2090],
            'ncr' => ['lat' => 28.6139, 'lng' => 77.2090],
            'pantnagar' => ['lat' => 29.0222, 'lng' => 79.4908],
            'pithampur' => ['lat' => 22.6131, 'lng' => 75.6821],
            'pune' => ['lat' => 18.5204, 'lng' => 73.8567],
            'mumbai' => ['lat' => 19.0760, 'lng' => 72.8777],
            'hyderabad' => ['lat' => 17.3850, 'lng' => 78.4867],
            'kolkata' => ['lat' => 22.5726, 'lng' => 88.3639],
            'jaipur' => ['lat' => 26.9124, 'lng' => 75.7873],
            'indore' => ['lat' => 22.7196, 'lng' => 75.8577],
            'nagpur' => ['lat' => 21.1458, 'lng' => 79.0882],
            'lucknow' => ['lat' => 26.8467, 'lng' => 80.9462],
            'coimbatore' => ['lat' => 11.0168, 'lng' => 76.9558],
            'surat' => ['lat' => 21.1702, 'lng' => 72.8311],
            'vadodara' => ['lat' => 22.3072, 'lng' => 73.1812],
            'bhubaneswar' => ['lat' => 20.2961, 'lng' => 85.8245],
            'ranchi' => ['lat' => 23.3441, 'lng' => 85.3096],
            'guwahati' => ['lat' => 26.1445, 'lng' => 91.7362],
            'chandigarh' => ['lat' => 30.7333, 'lng' => 76.7794],
        ];
    }

    /**
     * @return array{x: float, y: float, lat: float, lng: float}|null
     */
    public static function pointForCity(string $city): ?array
    {
        $key = Str::lower(trim($city));
        $key = str_replace(['.', ','], '', $key);
        $coords = self::cityCoordinates()[$key] ?? null;

        if ($coords === null) {
            foreach (self::cityCoordinates() as $known => $pair) {
                if (str_contains($key, $known) || str_contains($known, $key)) {
                    $coords = $pair;
                    break;
                }
            }
        }

        if ($coords === null) {
            return null;
        }

        $xy = self::project($coords['lat'], $coords['lng']);

        return [
            'x' => $xy['x'],
            'y' => $xy['y'],
            'lat' => $coords['lat'],
            'lng' => $coords['lng'],
        ];
    }

    /**
     * @return array{x: float, y: float}
     */
    public static function project(float $lat, float $lng): array
    {
        $innerW = self::VIEW_W - (2 * self::PAD);
        $innerH = self::VIEW_H - (2 * self::PAD);

        $x = self::PAD + (($lng - self::LON_MIN) / (self::LON_MAX - self::LON_MIN)) * $innerW;
        $y = self::PAD + ((self::LAT_MAX - $lat) / (self::LAT_MAX - self::LAT_MIN)) * $innerH;

        return [
            'x' => round($x, 2),
            'y' => round($y, 2),
        ];
    }

    /**
     * Real India land outline (mainland + major islands) from official boundary GeoJSON.
     */
    public static function outlinePath(): string
    {
        static $path = null;

        if ($path === null) {
            $file = __DIR__.'/india_outline_path.php';
            $path = is_file($file) ? (string) require $file : '';
        }

        return $path;
    }

    /**
     * Simplified state / UT polygons for partition lines.
     *
     * @return list<array{name: string, d: string}>
     */
    public static function statePaths(): array
    {
        static $states = null;

        if ($states === null) {
            $file = __DIR__.'/india_states_paths.php';
            $states = is_file($file) ? (array) require $file : [];
        }

        return $states;
    }
}
