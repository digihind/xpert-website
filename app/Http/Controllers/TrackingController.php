<?php

namespace App\Http\Controllers;

use App\Models\Consignment;
use App\Services\AwbTrackingApi;
use App\Services\TrackingService;
use App\Support\CmsContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct(
        private TrackingService $tracking,
        private AwbTrackingApi $api,
    ) {}

    public function show(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'awb' => ['required', 'string', 'min:4', 'max:32', 'regex:/^[A-Za-z0-9\-]+$/'],
            'ref' => ['nullable', 'string', 'max:50'],
        ], [
            'awb.regex' => 'AWB numbers can only contain letters, numbers and hyphens.',
        ]);

        $awb = strtoupper(trim($validated['awb']));
        $ref = $validated['ref'] ?? null;

        if ($request->wantsJson() || $request->ajax()) {
            $result = $this->resolve($awb, $ref);

            return response()->json($result, $result['found'] ? 200 : 404);
        }

        // Direct hits / shared links land on the tracking page with the AWB primed.
        return view('pages.tracking-landing', [
            'page' => CmsContent::tracking(),
            'initialAwb' => $awb,
        ]);
    }

    public function pod(Request $request, string $awb): Response
    {
        if ($pod = $this->api->pod($awb, $request->query('ref'))) {
            return response($pod['bytes'], 200, [
                'Content-Type' => $pod['mime'],
                'Content-Disposition' => 'inline; filename="POD-'.$awb.'.jpg"',
                'Cache-Control' => 'private, max-age=300',
            ]);
        }

        $consignment = $this->tracking->findByAwbOrLr($awb);

        abort_unless($consignment?->hasPod(), 404);

        $path = storage_path('app/public/'.$consignment->pod_path);

        abort_unless(is_file($path), 404);

        return response()->file($path);
    }

    /**
     * Live API is authoritative; locally stored consignments are the fallback
     * so demo/legacy AWBs keep resolving.
     *
     * @return array<string, mixed>
     */
    private function resolve(string $awb, ?string $ref): array
    {
        $result = $this->api->track($awb, $ref);

        if ($result['found'] ?? false) {
            $result['pod_url'] = ($result['has_pod'] ?? false)
                ? route('tracking.pod', ['awb' => $result['awb']] + ($ref ? ['ref' => $ref] : []))
                : null;

            return $result;
        }

        if ($local = $this->tracking->findByAwbOrLr($awb)) {
            return $this->fromConsignment($local);
        }

        // Keep transport/config failures visible, otherwise report a clean miss.
        if (($result['error'] ?? false) || ($result['configured'] ?? true) === false) {
            return $result;
        }

        return [
            'found' => false,
            'configured' => true,
            'error' => false,
            'source' => 'api',
            'message' => 'No shipment found for '.$awb.'. Double-check the number on your consignment note.',
            'events' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function fromConsignment(Consignment $c): array
    {
        $events = $c->events
            ->sortByDesc('event_at')
            ->map(fn ($e) => [
                'detail' => ucwords(str_replace('_', ' ', (string) $e->status)),
                'from' => $e->location,
                'to' => null,
                'location' => $e->location,
                'date' => $e->event_at?->toIso8601String(),
                'date_human' => $e->event_at?->format('d M Y'),
                'time_human' => $e->event_at?->format('h:i A'),
                'icon' => 'fa-location-dot',
                'remarks' => $e->remarks,
            ])
            ->values()
            ->all();

        $step = $c->status->step();

        return [
            'found' => true,
            'configured' => true,
            'error' => false,
            'source' => 'local',
            'message' => null,

            'awb' => $c->awb_number,
            'reference_no' => $c->lr_number,
            'booking_date' => $c->booked_at?->format('d M Y'),
            'service_type' => $c->service_type,
            'package_type' => null,

            'origin' => $c->origin_city ?: $c->origin_pincode,
            'destination' => $c->destination_city ?: $c->destination_pincode,

            'status_raw' => $c->status->value,
            'status_label' => $c->status->label(),
            'status_tone' => match (true) {
                $step === 5 => 'success',
                $step === 0 => 'alert',
                default => 'active',
            },
            'step' => $step,
            'is_delivered' => $step === 5,
            'is_exception' => $step === 0,

            'consignor' => $c->shipper_name,
            'consignee' => $c->consignee_name,
            'place' => $c->consignee_address,
            'pin' => $c->destination_pincode,

            'received_on' => $c->delivered_at?->format('d M Y'),
            'received_by' => null,
            'expected_delivery' => $c->expected_delivery_at?->format('d M Y'),
            'current_location' => $c->current_location,

            'packages' => $c->pieces,
            'invoice_no' => null,
            'part_no' => null,
            'part_quantity' => null,

            'has_pod' => $c->hasPod(),
            'pod_url' => $c->hasPod() ? route('tracking.pod', $c->awb_number) : null,
            'last_scan' => $events[0] ?? null,
            'events' => $events,
        ];
    }
}
