<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadInquiryController extends Controller
{
    /**
     * Contact form leads (non-quote).
     */
    public function contact(Request $request): View
    {
        return $this->index($request, 'contact');
    }

    /**
     * Get-a-quote form leads.
     */
    public function quotes(Request $request): View
    {
        return $this->index($request, 'quote');
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,quoted,won,lost,closed'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $inquiry->update($data);

        return back()->with('success', 'Lead '.$inquiry->reference_no.' updated.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $ref = $inquiry->reference_no;
        $inquiry->delete();

        return back()->with('success', 'Lead '.$ref.' deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:inquiries,id'],
            'action' => ['required', 'in:mark_new,mark_in_progress,mark_closed,delete'],
        ]);

        $query = Inquiry::query()->whereIn('id', $data['ids']);
        $count = $query->count();

        match ($data['action']) {
            'mark_new' => $query->update(['status' => 'new']),
            'mark_in_progress' => $query->update(['status' => 'in_progress']),
            'mark_closed' => $query->update(['status' => 'closed']),
            'delete' => $query->delete(),
        };

        $labels = [
            'mark_new' => 'marked new',
            'mark_in_progress' => 'marked in progress',
            'mark_closed' => 'closed',
            'delete' => 'deleted',
        ];

        return back()->with('success', "{$count} lead(s) {$labels[$data['action']]}.");
    }

    private function index(Request $request, string $channel): View
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status', 'all');

        $leads = Inquiry::query()
            ->when($channel === 'quote', fn ($query) => $query->where('type', 'quote'))
            ->when($channel === 'contact', fn ($query) => $query->where('type', '!=', 'quote'))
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

        $editingId = $request->integer('view');
        $viewing = $editingId
            ? Inquiry::query()->find($editingId)
            : null;

        return view('admin.leads.inquiries', [
            'channel' => $channel,
            'leads' => $leads,
            'q' => $q,
            'status' => $status ?: 'all',
            'viewing' => $viewing,
            'statuses' => ['new', 'in_progress', 'quoted', 'won', 'lost', 'closed'],
        ]);
    }
}
