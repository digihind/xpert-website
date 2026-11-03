<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminNav;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceEditorController extends Controller
{
    public function edit(string $slug): View
    {
        $service = AdminNav::ensureService($slug);
        $labels = AdminNav::serviceLabels();

        return view('admin.services.edit', [
            'service' => $service,
            'label' => $labels[$slug],
            'slug' => $slug,
        ]);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $service = AdminNav::ensureService($slug);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:64'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'lead' => ['nullable', 'string'],
            'body_text' => ['nullable', 'string'],
            'features_text' => ['nullable', 'string'],
            'offerings_text' => ['nullable', 'string'],
            'highlights_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $paragraphs = $this->linesToArray($data['body_text'] ?? '');
        $features = $this->linesToArray($data['features_text'] ?? '');
        $offerings = $this->linesToArray($data['offerings_text'] ?? '');
        $highlights = $this->linesToArray($data['highlights_text'] ?? '');

        $service->update([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'icon' => $data['icon'] ?? null,
            'image_path' => $data['image_path'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'lead' => $data['lead'] ?? null,
            'body' => implode("\n\n", $paragraphs),
            'body_paragraphs' => $paragraphs,
            'features' => $features,
            'offerings' => $offerings,
            'highlights' => $highlights,
            'sort_order' => $data['sort_order'] ?? $service->sort_order,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', $service->title.' saved.');
    }

    /**
     * @return list<string>
     */
    private function linesToArray(string $text): array
    {
        $parts = preg_split("/\r\n|\n|\r/", $text) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn ($line) => $line !== ''));
    }
}
