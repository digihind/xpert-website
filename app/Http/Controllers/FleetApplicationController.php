<?php

namespace App\Http\Controllers;

use App\Models\FleetApplication;
use App\Support\FormSpamGuard;
use App\Support\LeadMailer;
use App\Support\MathCaptcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FleetApplicationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'company_name' => ['nullable', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'applicant_type' => ['required', Rule::in(array_keys(FleetApplication::applicantTypes()))],
            'vehicle_count' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'vehicle_types' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
            ...MathCaptcha::rules(),
            ...FormSpamGuard::rules(),
        ], array_merge([
            'phone.required' => 'Please share a phone number so the fleet desk can call you.',
            'city.required' => 'Tell us your operating city or base.',
            'message.required' => 'Please share routes, vehicle types and how you want to work with Xpert.',
        ], MathCaptcha::messages(), FormSpamGuard::messages()));

        MathCaptcha::assertValid($request->input('captcha_answer'));
        FormSpamGuard::assertClean($request, 'fleet');

        $application = FleetApplication::query()->create([
            'reference_no' => 'FLT-'.strtoupper(Str::random(8)),
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company_name' => $validated['company_name'] ?? null,
            'city' => $validated['city'],
            'applicant_type' => $validated['applicant_type'],
            'vehicle_count' => $validated['vehicle_count'] ?? null,
            'vehicle_types' => $validated['vehicle_types'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        LeadMailer::sendForFleetApplication($application);

        return redirect()
            ->route('fleet.page')
            ->with('success', 'Thank you. Your fleet join request '.$application->reference_no.' has been received — our fleet desk will follow up within 15–30 minutes on working hours.');
    }
}
