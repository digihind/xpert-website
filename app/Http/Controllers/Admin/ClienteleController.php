<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientLogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteleController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status'); // active|inactive|featured|all

        $logos = ClientLogo::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', '%'.$q.'%')
                        ->orWhere('sector', 'like', '%'.$q.'%')
                        ->orWhere('domain', 'like', '%'.$q.'%');
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($status === 'featured', fn ($query) => $query->where('is_featured', true))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        $editingId = $request->integer('edit');
        if (! $editingId && session('errors') && old('_method') === 'PUT') {
            // Keep edit modal open after validation failure when possible
            $editingId = (int) old('edit_id', 0);
        }

        return view('admin.cms.clientele', [
            'logos' => $logos,
            'q' => $q,
            'status' => $status ?: 'all',
            'editing' => $editingId ? ClientLogo::query()->find($editingId) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        ClientLogo::query()->create([
            ...$data,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.cms.clientele')->with('success', 'Client logo added.');
    }

    public function update(Request $request, ClientLogo $clientLogo): RedirectResponse
    {
        $data = $this->validated($request);

        $clientLogo->update([
            ...$data,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.cms.clientele', array_filter([
                'q' => $request->get('q') ?: null,
                'status' => ($request->get('status') && $request->get('status') !== 'all') ? $request->get('status') : null,
                'page' => $request->get('page') ?: null,
            ]))
            ->with('success', 'Client logo updated.');
    }

    public function destroy(ClientLogo $clientLogo): RedirectResponse
    {
        $clientLogo->delete();

        return back()->with('success', 'Client logo removed.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:client_logos,id'],
            'action' => ['required', 'in:activate,deactivate,feature,unfeature,delete'],
        ]);

        $query = ClientLogo::query()->whereIn('id', $data['ids']);
        $count = $query->count();

        match ($data['action']) {
            'activate' => $query->update(['is_active' => true]),
            'deactivate' => $query->update(['is_active' => false]),
            'feature' => $query->update(['is_featured' => true]),
            'unfeature' => $query->update(['is_featured' => false]),
            'delete' => $query->delete(),
        };

        $labels = [
            'activate' => 'activated',
            'deactivate' => 'set inactive',
            'feature' => 'marked featured',
            'unfeature' => 'unfeatured',
            'delete' => 'deleted',
        ];

        return back()->with('success', "{$count} client(s) {$labels[$data['action']]}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'sector' => ['nullable', 'string', 'max:120'],
            'domain' => ['nullable', 'string', 'max:180'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'logo_path' => ['required', 'string', 'max:255'],
        ]);
    }
}
