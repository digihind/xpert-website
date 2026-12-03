<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hub;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        return view('admin.cms.locations', [
            'hubs' => Hub::query()
                ->orderByRaw("CASE type WHEN 'hq' THEN 1 WHEN 'regional' THEN 2 WHEN 'branch' THEN 3 ELSE 4 END")
                ->orderBy('city')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['code'] = ($data['code'] ?? '') ?: Str::upper(Str::substr(Str::slug($data['city']), 0, 6)).'-'.Str::upper(Str::random(3));
        $data['is_active'] = $request->boolean('is_active', true);

        Hub::query()->create($data);

        return back()->with('success', 'Location added.');
    }

    public function update(Request $request, Hub $hub): RedirectResponse
    {
        $data = $this->validated($request, $hub->id);
        $data['is_active'] = $request->boolean('is_active');
        $hub->update($data);

        return back()->with('success', 'Location updated.');
    }

    public function destroy(Hub $hub): RedirectResponse
    {
        $hub->delete();

        return back()->with('success', 'Location removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['nullable', 'string', 'max:20', 'unique:hubs,code,'.($ignoreId ?? 'NULL')],
            'name' => ['required', 'string', 'max:180'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:64'],
            'pincode' => ['required', 'digits:6'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:180'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:hq,regional,branch,franchise'],
        ]);
    }
}
