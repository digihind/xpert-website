<?php

namespace App\Http\Controllers;

use App\Models\FranchiseApplication;
use App\Support\FormSpamGuard;
use App\Support\LeadMailer;
use App\Support\MathCaptcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FranchiseApplicationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'company_name' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:3000'],
            ...MathCaptcha::rules(),
            ...FormSpamGuard::rules(),
        ], array_merge([
            'message.required' => 'Please share your city, experience and why you want to partner.',
        ], MathCaptcha::messages(), FormSpamGuard::messages()));

        MathCaptcha::assertValid($request->input('captcha_answer'));
        FormSpamGuard::assertClean($request, 'franchise');

        $application = FranchiseApplication::query()->create([
            'reference_no' => 'FRN-'.strtoupper(Str::random(8)),
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        LeadMailer::sendForFranchiseApplication($application);

        return redirect()
            ->route('franchise')
            ->with('success', 'Thank you. Your franchise application '.$application->reference_no.' has been received — our partnership desk will follow up.');
    }
}
