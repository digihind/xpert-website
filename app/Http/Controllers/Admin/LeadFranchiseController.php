<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FranchiseApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadFranchiseController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status', 'all');

        $leads = FranchiseApplication::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('reference_no', 'like', '%'.$q.'%')
                        ->orWhere('contact_name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%')
                        ->orWhere('phone', 'like', '%'.$q.'%')
                        ->orWhere('company_name', 'like', '%'.$q.'%')
                        ->orWhere('message', 'like', '%'.$q.'%');
                });
            })
            ->when($status !== 'all' && $status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $viewingId = $request->integer('view');
        $viewing = $viewingId
            ? FranchiseApplication::query()->find($viewingId)
            : null;

        return view('admin.leads.franchise', [
            'leads' => $leads,
            'q' => $q,
            'status' => $status ?: 'all',
            'viewing' => $viewing,
            'statuses' => ['new', 'reviewing', 'contacted', 'approved', 'rejected', 'closed'],
        ]);
    }

    public function update(Request $request, FranchiseApplication $franchise): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,reviewing,contacted,approved,rejected,closed'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $franchise->update($data);

        return back()->with('success', 'Application '.$franchise->reference_no.' updated.');
    }

    public function destroy(FranchiseApplication $franchise): RedirectResponse
    {
        $ref = $franchise->reference_no;
        $franchise->delete();

        return back()->with('success', 'Application '.$ref.' deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:franchise_applications,id'],
            'action' => ['required', 'in:mark_new,mark_reviewing,mark_contacted,mark_closed,delete'],
        ]);

        $query = FranchiseApplication::query()->whereIn('id', $data['ids']);
        $count = $query->count();

        match ($data['action']) {
            'mark_new' => $query->update(['status' => 'new']),
            'mark_reviewing' => $query->update(['status' => 'reviewing']),
            'mark_contacted' => $query->update(['status' => 'contacted']),
            'mark_closed' => $query->update(['status' => 'closed']),
            'delete' => $query->delete(),
        };

        $labels = [
            'mark_new' => 'marked new',
            'mark_reviewing' => 'marked reviewing',
            'mark_contacted' => 'marked contacted',
            'mark_closed' => 'closed',
            'delete' => 'deleted',
        ];

        return back()->with('success', "{$count} application(s) {$labels[$data['action']]}.");
    }
}
