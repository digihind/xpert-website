<?php

namespace App\Http\Controllers;

use App\Models\CareerOpening;
use App\Models\JobApplication;
use App\Support\FormSpamGuard;
use App\Support\LeadMailer;
use App\Support\MathCaptcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CareerApplicationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $openIds = CareerOpening::query()->where('is_active', true)->pluck('id')->all();

        $validated = $request->validate([
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['required', 'string', 'max:180'],
            'message' => ['nullable', 'string', 'max:3000'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            ...MathCaptcha::rules(),
            ...FormSpamGuard::rules(),
        ], array_merge([
            'resume.required' => 'Please upload your resume (PDF or DOC).',
            'resume.mimes' => 'Resume must be a PDF or DOC/DOCX file.',
            'resume.max' => 'Resume must be under 5 MB.',
            'position.required' => 'Please select a position.',
        ], MathCaptcha::messages(), FormSpamGuard::messages()));

        MathCaptcha::assertValid($request->input('captcha_answer'));
        FormSpamGuard::assertClean($request, 'career');

        $openingId = null;
        $positionTitle = 'Other roles';

        if ($validated['position'] !== 'other') {
            if (! in_array((int) $validated['position'], array_map('intval', $openIds), true)) {
                return back()->withInput()->withErrors(['position' => 'Please select a valid open position.']);
            }
            $opening = CareerOpening::query()->find((int) $validated['position']);
            $openingId = $opening?->id;
            $positionTitle = $opening?->title ?: 'Open role';
        }

        $file = $request->file('resume');
        $path = $file->store('resumes/'.date('Y/m'), 'local');

        $application = JobApplication::query()->create([
            'reference_no' => 'JOB-'.strtoupper(Str::random(8)),
            'career_opening_id' => $openingId,
            'position_title' => $positionTitle,
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'] ?? null,
            'resume_path' => $path,
            'resume_original_name' => $file->getClientOriginalName(),
            'status' => 'new',
        ]);

        LeadMailer::sendForJobApplication($application);

        return redirect()
            ->route('career')
            ->with('success', 'Thank you. Your application '.$application->reference_no.' has been received — HR will review and follow up.');
    }
}
