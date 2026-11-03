<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PickupRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadPickupController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status', 'all');

        $leads = PickupRequest::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('reference_no', 'like', '%'.$q.'%')
                        ->orWhere('contact_name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%')
                        ->orWhere('phone', 'like', '%'.$q.'%')
                        ->orWhere('company_name', 'like', '%'.$q.'%')
                        ->orWhere('pickup_address', 'like', '%'.$q.'%')
                        ->orWhere('city', 'like', '%'.$q.'%');
                });
            })
            ->when($status !== 'all' && $status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $viewingId = $request->integer('view');
        $viewing = $viewingId
            ? PickupRequest::query()->find($viewingId)
            : null;

        return view('admin.leads.pickups', [
            'leads' => $leads,
            'q' => $q,
            'status' => $status ?: 'all',
            'viewing' => $viewing,
            'statuses' => ['new', 'contacted', 'scheduled', 'completed', 'cancelled'],
        ]);
    }

    public function update(Request $request, PickupRequest $pickup): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,scheduled,completed,cancelled'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $pickup->update($data);

        return back()->with('success', 'Pickup '.$pickup->reference_no.' updated.');
    }

    public function destroy(PickupRequest $pickup): RedirectResponse
    {
        $ref = $pickup->reference_no;
        $pickup->delete();

        return back()->with('success', 'Pickup '.$ref.' deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:pickup_requests,id'],
            'action' => ['required', 'in:mark_new,mark_contacted,mark_scheduled,mark_completed,delete'],
        ]);

        $query = PickupRequest::query()->whereIn('id', $data['ids']);
        $count = $query->count();

        match ($data['action']) {
            'mark_new' => $query->update(['status' => 'new']),
            'mark_contacted' => $query->update(['status' => 'contacted']),
            'mark_scheduled' => $query->update(['status' => 'scheduled']),
            'mark_completed' => $query->update(['status' => 'completed']),
            'delete' => $query->delete(),
        };

        $labels = [
            'mark_new' => 'marked new',
            'mark_contacted' => 'marked contacted',
            'mark_scheduled' => 'marked scheduled',
            'mark_completed' => 'marked completed',
            'delete' => 'deleted',
        ];

        return back()->with('success', "{$count} pickup(s) {$labels[$data['action']]}.");
    }
}
