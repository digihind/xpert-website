<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FleetApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadFleetController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status', 'all');

        $leads = FleetApplication::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('reference_no', 'like', '%'.$q.'%')
                        ->orWhere('contact_name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%')
                        ->orWhere('phone', 'like', '%'.$q.'%')
                        ->orWhere('company_name', 'like', '%'.$q.'%')
                        ->orWhere('city', 'like', '%'.$q.'%')
                        ->orWhere('vehicle_types', 'like', '%'.$q.'%')
                        ->orWhere('message', 'like', '%'.$q.'%');
                });
            })
            ->when($status !== 'all' && $status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $viewingId = $request->integer('view');
        $viewing = $viewingId
            ? FleetApplication::query()->find($viewingId)
            : null;

        return view('admin.leads.fleet', [
            'leads' => $leads,
            'q' => $q,
            'status' => $status ?: 'all',
            'viewing' => $viewing,
            'statuses' => ['new', 'reviewing', 'contacted', 'approved', 'rejected', 'closed'],
        ]);
    }

    public function update(Request $request, FleetApplication $fleet): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,reviewing,contacted,approved,rejected,closed'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $fleet->update($data);

        return back()->with('success', 'Request '.$fleet->reference_no.' updated.');
    }

    public function destroy(FleetApplication $fleet): RedirectResponse
    {
        $ref = $fleet->reference_no;
        $fleet->delete();

        return back()->with('success', 'Request '.$ref.' deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:fleet_applications,id'],
            'action' => ['required', 'in:mark_new,mark_reviewing,mark_contacted,mark_closed,delete'],
        ]);

        $query = FleetApplication::query()->whereIn('id', $data['ids']);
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

        return back()->with('success', "{$count} request(s) {$labels[$data['action']]}.");
    }
}
