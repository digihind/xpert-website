<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SitePageController extends Controller
{
    public function index(): View
    {
        return view('admin.cms.site-pages', [
            'pages' => SitePage::query()->orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.cms.site-page-form', [
            'page' => new SitePage([
                'title' => $request->string('title')->toString() ?: null,
                'slug' => $request->string('slug')->toString() ?: null,
                'is_published' => true,
                'eyebrow' => 'Legal',
                'image_path' => 'images/graphics/hero-bg-geometric.png',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published', true);

        SitePage::query()->create($data);

        return redirect()->route('admin.cms.pages.index')->with('success', 'Page created.');
    }

    public function edit(SitePage $page): View
    {
        return view('admin.cms.site-page-form', [
            'page' => $page,
        ]);
    }

    public function update(Request $request, SitePage $page): RedirectResponse
    {
        $data = $this->validated($request, $page->id);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published');

        $page->update($data);

        return redirect()->route('admin.cms.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(SitePage $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('admin.cms.pages.index')->with('success', 'Page deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'unique:site_pages,slug,'.($ignoreId ?? 'NULL')],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'lead' => ['nullable', 'string', 'max:1000'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }
}
