<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerOpening;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareerOpeningController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status'); // active|inactive|all

        $openings = CareerOpening::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('title', 'like', '%'.$q.'%')
                        ->orWhere('dept', 'like', '%'.$q.'%')
                        ->orWhere('location', 'like', '%'.$q.'%');
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(30)
            ->withQueryString();

        $editingId = $request->integer('edit');
        if (! $editingId && session('errors') && old('_method') === 'PUT') {
            $editingId = (int) old('edit_id', 0);
        }

        return view('admin.cms.careers', [
            'openings' => $openings,
            'q' => $q,
            'status' => $status ?: 'all',
            'editing' => $editingId ? CareerOpening::query()->find($editingId) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        CareerOpening::query()->create($data);

        return redirect()->route('admin.cms.careers')->with('success', 'Opening added.');
    }

    public function update(Request $request, CareerOpening $opening): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $opening->update($data);

        return redirect()
            ->route('admin.cms.careers', array_filter([
                'q' => $request->get('q') ?: null,
                'status' => ($request->get('status') && $request->get('status') !== 'all') ? $request->get('status') : null,
                'page' => $request->get('page') ?: null,
            ]))
            ->with('success', 'Opening updated.');
    }

    public function destroy(CareerOpening $opening): RedirectResponse
    {
        $opening->delete();

        return back()->with('success', 'Opening deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:career_openings,id'],
            'action' => ['required', 'in:activate,deactivate,delete'],
        ]);

        $query = CareerOpening::query()->whereIn('id', $data['ids']);
        $count = $query->count();

        match ($data['action']) {
            'activate' => $query->update(['is_active' => true]),
            'deactivate' => $query->update(['is_active' => false]),
            'delete' => $query->delete(),
        };

        $labels = [
            'activate' => 'activated',
            'deactivate' => 'set inactive',
            'delete' => 'deleted',
        ];

        return back()->with('success', "{$count} opening(s) {$labels[$data['action']]}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'dept' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
