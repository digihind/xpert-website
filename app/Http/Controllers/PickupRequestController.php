<?php

namespace App\Http\Controllers;

use App\Models\PickupRequest;
use App\Support\FormSpamGuard;
use App\Support\LeadMailer;
use App\Support\MathCaptcha;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PickupRequestController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        try {
            $validated = $request->validate([
                'company_name' => ['nullable', 'string', 'max:120'],
                'contact_name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:120'],
                'phone' => ['required', 'string', 'max:20', 'regex:/^[6-9]\d{9}$/'],
                'origin_pincode' => ['required', 'digits:6', 'regex:/^[1-9][0-9]{5}$/'],
                'destination_pincode' => ['nullable', 'digits:6', 'regex:/^[1-9][0-9]{5}$/'],
                'pickup_address' => ['required', 'string', 'max:500'],
                'city' => ['nullable', 'string', 'max:100'],
                'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
                'preferred_time_slot' => ['nullable', 'string', 'max:32'],
                'service_type' => ['required', 'in:ftl,ltl,express,air,odc,warehousing'],
                'approx_weight_kg' => ['nullable', 'numeric', 'min:0.1', 'max:50000'],
                'pieces' => ['nullable', 'integer', 'min:1', 'max:10000'],
                'cargo_description' => ['nullable', 'string', 'max:1000'],
                ...MathCaptcha::rules(),
                ...FormSpamGuard::rules(),
            ], array_merge([
                'phone.regex' => 'Enter a valid 10-digit Indian mobile number.',
                'origin_pincode.regex' => 'Origin must be a valid 6-digit Indian pincode.',
            ], MathCaptcha::messages(), FormSpamGuard::messages()));

            MathCaptcha::assertValid($request->input('captcha_answer'));
            FormSpamGuard::assertClean($request, 'pickup', ['contact_name', 'company_name', 'pickup_address', 'cargo_description']);
        } catch (ValidationException $e) {
            $captcha = MathCaptcha::challenge();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'message' => collect($e->errors())->flatten()->first() ?: 'Validation failed.',
                    'errors' => $e->errors(),
                    'captcha' => $captcha,
                ], 422);
            }

            throw $e;
        }

        unset($validated['captcha_answer'], $validated['captcha_token'], $validated['website'], $validated['form_started']);

        $pickup = PickupRequest::create([
            ...$validated,
            'reference_no' => 'PKP-'.strtoupper(Str::random(8)),
            'status' => 'new',
        ]);

        LeadMailer::sendForPickup($pickup);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'reference_no' => $pickup->reference_no,
                'message' => 'Pickup request submitted successfully. Our team will contact you shortly.',
                'captcha' => MathCaptcha::challenge(),
            ], 201);
        }

        return back()->with('success', 'Pickup request '.$pickup->reference_no.' submitted successfully.');
    }
}
