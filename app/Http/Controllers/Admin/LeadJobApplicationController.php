<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadJobApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status', 'all');

        $leads = JobApplication::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('reference_no', 'like', '%'.$q.'%')
                        ->orWhere('contact_name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%')
                        ->orWhere('phone', 'like', '%'.$q.'%')
                        ->orWhere('position_title', 'like', '%'.$q.'%')
                        ->orWhere('message', 'like', '%'.$q.'%');
                });
            })
            ->when($status !== 'all' && $status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $viewingId = $request->integer('view');
        $viewing = $viewingId
            ? JobApplication::query()->find($viewingId)
            : null;

        return view('admin.leads.jobs', [
            'leads' => $leads,
            'q' => $q,
            'status' => $status ?: 'all',
            'viewing' => $viewing,
            'statuses' => ['new', 'reviewing', 'shortlisted', 'rejected', 'hired'],
        ]);
    }

    public function update(Request $request, JobApplication $job): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,reviewing,shortlisted,rejected,hired'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $job->update($data);

        return back()->with('success', 'Application '.$job->reference_no.' updated.');
    }

    public function destroy(JobApplication $job): RedirectResponse
    {
        $ref = $job->reference_no;
        if ($job->resume_path && Storage::disk('local')->exists($job->resume_path)) {
            Storage::disk('local')->delete($job->resume_path);
        }
        $job->delete();

        return back()->with('success', 'Application '.$ref.' deleted.');
    }

    public function resume(JobApplication $job): StreamedResponse
    {
        abort_unless($job->resumeExists(), 404);

        return Storage::disk('local')->download(
            $job->resume_path,
            $job->resume_original_name ?: basename($job->resume_path)
        );
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:job_applications,id'],
            'action' => ['required', 'in:mark_new,mark_reviewing,mark_shortlisted,mark_rejected,delete'],
        ]);

        $query = JobApplication::query()->whereIn('id', $data['ids']);
        $count = $query->count();

        if ($data['action'] === 'delete') {
            $paths = (clone $query)->pluck('resume_path')->filter()->all();
            $query->delete();
            foreach ($paths as $path) {
                if (Storage::disk('local')->exists($path)) {
                    Storage::disk('local')->delete($path);
                }
            }
        } else {
            match ($data['action']) {
                'mark_new' => $query->update(['status' => 'new']),
                'mark_reviewing' => $query->update(['status' => 'reviewing']),
                'mark_shortlisted' => $query->update(['status' => 'shortlisted']),
                'mark_rejected' => $query->update(['status' => 'rejected']),
            };
        }

        $labels = [
            'mark_new' => 'marked new',
            'mark_reviewing' => 'marked reviewing',
            'mark_shortlisted' => 'marked shortlisted',
            'mark_rejected' => 'marked rejected',
            'delete' => 'deleted',
        ];

        return back()->with('success', "{$count} application(s) {$labels[$data['action']]}.");
    }
}
