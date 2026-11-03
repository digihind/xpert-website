<?php

namespace App\Http\Controllers;

use App\Models\Pincode;
use App\Services\TrackingService;
use App\Services\VolumetricCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ToolsController extends Controller
{
    public function __construct(
        private TrackingService $tracking,
        private VolumetricCalculator $calculator,
    ) {}

    public function pincodeLookup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'origin' => ['required', 'digits:6', 'regex:/^[1-9][0-9]{5}$/'],
            'destination' => ['required', 'digits:6', 'regex:/^[1-9][0-9]{5}$/', 'different:origin'],
            'service_type' => ['nullable', 'in:surface,express,air,rail,multimodal'],
        ]);

        $result = $this->tracking->checkServiceability(
            $validated['origin'],
            $validated['destination'],
            $validated['service_type'] ?? 'surface'
        );

        return response()->json($result, $result['serviceable'] ? 200 : 422);
    }

    /**
     * Resolve a single Indian pincode to city / state for form caveats.
     */
    public function resolvePincode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'digits:6', 'regex:/^[1-9][0-9]{5}$/'],
        ]);

        $pin = $validated['pin'];

        $local = Pincode::query()->where('pincode', $pin)->first();
        if ($local) {
            return response()->json([
                'found' => true,
                'pincode' => $local->pincode,
                'city' => $local->city,
                'state' => $local->state,
                'district' => $local->district,
                'office_name' => $local->office_name,
                'source' => 'local',
            ]);
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'User-Agent' => 'XpertLogisticsQuote/1.0',
                    'Accept' => 'application/json',
                ])
                ->get('https://api.postalpincode.in/pincode/'.$pin);

            $payload = $response->json();
            $status = is_array($payload) ? ($payload[0]['Status'] ?? null) : null;
            $offices = is_array($payload) ? ($payload[0]['PostOffice'] ?? null) : null;

            if ($status === 'Success' && is_array($offices) && $offices !== []) {
                $office = collect($offices)->first(
                    fn ($row) => ($row['DeliveryStatus'] ?? '') === 'Delivery'
                ) ?? $offices[0];

                $city = $office['District'] ?: ($office['Block'] ?: ($office['Name'] ?? ''));
                $state = $office['State'] ?? '';

                return response()->json([
                    'found' => true,
                    'pincode' => $pin,
                    'city' => $city,
                    'state' => $state,
                    'district' => $office['District'] ?? null,
                    'office_name' => $office['Name'] ?? null,
                    'source' => 'india-post',
                ]);
            }
        } catch (\Throwable) {
            // Fall through to not-found response.
        }

        return response()->json([
            'found' => false,
            'pincode' => $pin,
            'message' => 'Pincode not found. Please check and try again.',
        ], 404);
    }

    public function volumetric(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'length' => ['required', 'numeric', 'min:1', 'max:1000'],
            'width' => ['required', 'numeric', 'min:1', 'max:1000'],
            'height' => ['required', 'numeric', 'min:1', 'max:1000'],
            'actual_weight' => ['required', 'numeric', 'min:0.1', 'max:50000'],
            'mode' => ['required', 'in:surface,air'],
        ]);

        $result = $this->calculator->calculate(
            (float) $validated['length'],
            (float) $validated['width'],
            (float) $validated['height'],
            (float) $validated['actual_weight'],
            $validated['mode']
        );

        return response()->json($result);
    }

    public function findPincode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:64'],
        ]);

        $query = $validated['q'];

        $pins = Pincode::query()
            ->where('is_serviceable', true)
            ->where(function ($builder) use ($query) {
                $builder->where('pincode', 'like', $query.'%')
                    ->orWhere('city', 'like', '%'.$query.'%')
                    ->orWhere('office_name', 'like', '%'.$query.'%');
            })
            ->orderBy('pincode')
            ->limit(15)
            ->get(['pincode', 'office_name', 'city', 'state']);

        return response()->json(['data' => $pins]);
    }
}
