<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Client for the Xpert "Track Shipment Detail" API.
 *
 * POST {endpoint} { Token, AwbNo, ReferenceNo } -> { TrackDetail: [...], Status }
 */
class AwbTrackingApi
{
    /** Public milestone rail rendered on the tracking page. */
    public const STEPS = ['Booked', 'Picked Up', 'In Transit', 'Out for Delivery', 'Delivered'];

    public function isConfigured(): bool
    {
        return filled(config('services.xpert_tracking.token'))
            && filled(config('services.xpert_tracking.endpoint'));
    }

    /**
     * Look up a shipment. Returns a normalised payload; POD binary is excluded
     * so the result stays small enough to cache.
     *
     * @return array<string, mixed>
     */
    public function track(string $awb, ?string $referenceNo = null): array
    {
        $awb = $this->normaliseAwb($awb);
        $referenceNo = $referenceNo ? trim($referenceNo) : null;

        if ($awb === '' && ! $referenceNo) {
            return $this->failure('Enter an AWB or reference number to continue.');
        }

        if (! $this->isConfigured()) {
            return $this->failure('Live tracking is not configured yet.', configured: false);
        }

        $ttl = max(0, (int) config('services.xpert_tracking.cache_ttl', 90));
        $key = 'awb-track:'.md5($awb.'|'.$referenceNo);

        $resolver = fn () => $this->normalise($this->request($awb, $referenceNo), $awb, $referenceNo);

        if ($ttl === 0) {
            return $resolver();
        }

        $payload = Cache::remember($key, $ttl, $resolver);

        // Never cache transport failures — the next visitor should retry live.
        if (($payload['error'] ?? false) === true) {
            Cache::forget($key);
        }

        return $payload;
    }

    /**
     * Fetch the Proof of Delivery image for an AWB.
     *
     * @return array{mime: string, bytes: string}|null
     */
    public function pod(string $awb, ?string $referenceNo = null): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $detail = Arr::get($this->request($this->normaliseAwb($awb), $referenceNo), 'TrackDetail.0');

        return $this->decodePod(is_array($detail) ? ($detail['PODImage'] ?? null) : null);
    }

    /**
     * Raw API call. Returns the decoded body, or a marker array on failure.
     *
     * @return array<string, mixed>
     */
    private function request(string $awb, ?string $referenceNo): array
    {
        $config = config('services.xpert_tracking');

        try {
            $response = Http::asJson()
                ->acceptJson()
                ->timeout(max(5, (int) ($config['timeout'] ?? 15)))
                ->withOptions(['verify' => (bool) ($config['verify'] ?? true)])
                ->post($config['endpoint'], [
                    'Token' => $config['token'],
                    'AwbNo' => $awb,
                    'ReferenceNo' => $referenceNo ?? '',
                ]);
        } catch (Throwable $e) {
            Log::warning('AWB tracking API unreachable', ['awb' => $awb, 'error' => $e->getMessage()]);

            return ['__transport_error' => true];
        }

        if ($response->status() === 400) {
            return ['__bad_request' => true];
        }

        if ($response->failed()) {
            Log::warning('AWB tracking API returned an error', [
                'awb' => $awb,
                'status' => $response->status(),
            ]);

            return ['__transport_error' => true];
        }

        return is_array($response->json()) ? $response->json() : ['__transport_error' => true];
    }

    /**
     * Map the vendor payload onto the shape the views consume.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function normalise(array $body, string $awb, ?string $referenceNo): array
    {
        if ($body['__transport_error'] ?? false) {
            return $this->failure('Live tracking is temporarily unavailable. Please try again in a moment.', error: true);
        }

        if ($body['__bad_request'] ?? false) {
            return $this->failure('That AWB or reference number was rejected by the tracking service.');
        }

        $detail = Arr::get($body, 'TrackDetail.0');
        $status = (string) Arr::get($body, 'Status', '');

        if (! is_array($detail) || ! Str::contains($status, 'success', ignoreCase: true)) {
            return $this->failure(
                sprintf('No shipment found for %s.', $referenceNo && $awb === '' ? $referenceNo : $awb)
            );
        }

        $events = $this->events(Arr::get($detail, 'TrackingHistory', []));
        $packetStatus = trim((string) Arr::get($detail, 'PacketStatus', ''));
        $latestMovement = (string) ($events[0]['detail'] ?? '');
        $state = $this->resolveState($packetStatus, $latestMovement);
        $place = $this->splitPlace((string) Arr::get($detail, 'Place', ''));

        return [
            'found' => true,
            'configured' => true,
            'error' => false,
            'source' => 'api',
            'message' => null,

            'awb' => (string) (Arr::get($detail, 'AwbNo') ?: $awb),
            'reference_no' => $this->clean(Arr::get($detail, 'ReferenceNo')),
            'booking_date' => $this->humanDate(Arr::get($detail, 'BookingDate'), 'd M Y'),
            'service_type' => $this->clean(Arr::get($detail, 'ServiceType')),
            'package_type' => $this->clean(Arr::get($detail, 'PackageType')),

            'origin' => $this->cleanPlace(Arr::get($detail, 'Origin')),
            'destination' => $this->cleanPlace(Arr::get($detail, 'Destination')),

            'status_raw' => $packetStatus,
            'status_label' => $state['label'],
            'status_tone' => $state['tone'],
            'step' => $state['step'],
            'is_delivered' => $state['step'] === 5,
            'is_exception' => $state['tone'] === 'alert',

            'consignor' => $this->clean(Arr::get($detail, 'Consignor')),
            'consignee' => $this->clean(Arr::get($detail, 'Consignee')),
            'place' => $place['address'],
            'pin' => $place['pin'],

            'received_on' => $this->humanDate(Arr::get($detail, 'RCDate'), 'd M Y'),
            'received_by' => $this->clean(Arr::get($detail, 'RCName')),

            'packages' => $this->clean(Arr::get($detail, 'Packages')),
            'invoice_no' => $this->clean(Arr::get($detail, 'InvoiceNo')),
            'part_no' => $this->clean(Arr::get($detail, 'PartNo')),
            'part_quantity' => $this->clean(Arr::get($detail, 'PartQuantity')),

            'has_pod' => filled(Arr::get($detail, 'PODImage')),
            'last_scan' => $events[0] ?? null,
            'events' => $events,
        ];
    }

    /**
     * Newest-first scan list with a display date and an icon per movement.
     *
     * @param  mixed  $history
     * @return list<array<string, mixed>>
     */
    private function events($history): array
    {
        if (! is_array($history)) {
            return [];
        }

        $events = [];

        foreach ($history as $row) {
            if (! is_array($row)) {
                continue;
            }

            $when = $this->parseDate($row['Date'] ?? null);
            $detail = $this->clean($row['MovementDetail'] ?? null) ?? 'Scan update';
            $from = $this->cleanPlace($row['FromLocation'] ?? null);
            $to = $this->cleanPlace($row['ToLocation'] ?? null);

            $events[] = [
                'detail' => Str::title($detail),
                'from' => $from,
                'to' => $to,
                'location' => $from && $to ? $from.' → '.$to : ($from ?: $to),
                'date' => $when?->toIso8601String(),
                'date_human' => $when?->format('d M Y'),
                'time_human' => $when?->format('h:i A'),
                'sort' => $when?->getTimestamp() ?? 0,
                'icon' => $this->movementIcon($detail),
            ];
        }

        usort($events, fn ($a, $b) => $b['sort'] <=> $a['sort']);

        return array_values($events);
    }

    /**
     * @return array{label: string, step: int, tone: string}
     */
    private function resolveState(string $packetStatus, string $latestMovement): array
    {
        $haystack = Str::lower($packetStatus.' '.$latestMovement);

        $matches = fn (array $needles) => Str::contains($haystack, $needles);

        return match (true) {
            $matches(['cancel']) => ['label' => 'Cancelled', 'step' => 0, 'tone' => 'alert'],
            $matches(['rto', 'return to origin']) => ['label' => 'Returned to Origin', 'step' => 0, 'tone' => 'alert'],
            $matches(['hold', 'undeliver', 'exception', 'misroute']) => [
                'label' => $packetStatus !== '' ? Str::title($packetStatus) : 'On Hold',
                'step' => 0,
                'tone' => 'alert',
            ],
            $matches(['deliver']) && ! $matches(['out for deliver', 'undeliver']) => [
                'label' => 'Delivered', 'step' => 5, 'tone' => 'success',
            ],
            $matches(['out for deliver', 'ofd']) => ['label' => 'Out for Delivery', 'step' => 4, 'tone' => 'active'],
            $matches(['transit', 'arriv', 'depart', 'bagged', 'in-scan', 'received at']) => [
                'label' => 'In Transit', 'step' => 3, 'tone' => 'active',
            ],
            $matches(['pick', 'collected']) => ['label' => 'Picked Up', 'step' => 2, 'tone' => 'active'],
            $matches(['book', 'manifest']) => ['label' => 'Booked', 'step' => 1, 'tone' => 'active'],
            default => [
                'label' => $packetStatus !== '' ? Str::title($packetStatus) : 'Tracking',
                'step' => 1,
                'tone' => 'active',
            ],
        };
    }

    private function movementIcon(string $detail): string
    {
        $detail = Str::lower($detail);

        return match (true) {
            Str::contains($detail, 'deliver') && ! Str::contains($detail, 'out for') => 'fa-circle-check',
            Str::contains($detail, 'out for') => 'fa-truck-ramp-box',
            Str::contains($detail, ['book', 'manifest']) => 'fa-box',
            Str::contains($detail, ['pick', 'collected']) => 'fa-truck-pickup',
            Str::contains($detail, ['depart', 'bagged']) => 'fa-plane-departure',
            Str::contains($detail, ['arriv', 'received at', 'in-scan']) => 'fa-warehouse',
            Str::contains($detail, ['hold', 'undeliver', 'exception']) => 'fa-triangle-exclamation',
            default => 'fa-location-dot',
        };
    }

    /**
     * "JAMSHEDPUR ,JAMSHEDPUR HARYANA , INDIA - PIN 831016" -> address + pin.
     *
     * @return array{address: ?string, pin: ?string}
     */
    private function splitPlace(string $place): array
    {
        $pin = null;

        if (preg_match('/\b(\d{6})\b/', $place, $m)) {
            $pin = $m[1];
        }

        $address = preg_replace('/[-–]?\s*PIN\s*\d{6}\s*$/i', '', $place) ?? $place;

        return [
            'address' => $this->cleanPlace($address),
            'pin' => $pin,
        ];
    }

    /** Collapse the vendor's ragged comma spacing into readable text. */
    private function cleanPlace(mixed $value): ?string
    {
        $value = $this->clean($value);

        if ($value === null) {
            return null;
        }

        $value = preg_replace('/\s*,\s*/', ', ', $value) ?? $value;
        $value = preg_replace('/(,\s*)+/', ', ', $value) ?? $value;

        return trim($value, " ,\t\n") ?: null;
    }

    private function clean(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $value = preg_replace('/\s+/', ' ', trim((string) $value)) ?? '';

        return $value === '' ? null : $value;
    }

    private function humanDate(mixed $value, string $format): ?string
    {
        return $this->parseDate($value)?->format($format);
    }

    private function parseDate(mixed $value): ?Carbon
    {
        $value = $this->clean($value);

        if ($value === null) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array{mime: string, bytes: string}|null
     */
    private function decodePod(mixed $raw): ?array
    {
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $raw = trim($raw);
        $mime = 'image/jpeg';

        if (preg_match('#^data:(image/[a-z0-9.+-]+);base64,(.*)$#is', $raw, $m)) {
            $mime = strtolower($m[1]);
            $raw = $m[2];
        }

        $bytes = base64_decode(preg_replace('/\s+/', '', $raw) ?? '', true);

        return $bytes === false || $bytes === '' ? null : ['mime' => $mime, 'bytes' => $bytes];
    }

    private function normaliseAwb(string $awb): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', trim($awb)) ?? '');
    }

    /**
     * @return array<string, mixed>
     */
    private function failure(string $message, bool $configured = true, bool $error = false): array
    {
        return [
            'found' => false,
            'configured' => $configured,
            'error' => $error,
            'source' => 'api',
            'message' => $message,
            'events' => [],
        ];
    }
}
