<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsBlock;
use App\Support\CmsBlockCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentBlockController extends Controller
{
    public function index(string $group, string $section): View
    {
        $groups = CmsBlockCatalog::groups();
        abort_unless(isset($groups[$group]['sections'][$section]), 404);

        $config = $groups[$group]['sections'][$section];

        return view('admin.cms.blocks', [
            'group' => $group,
            'section' => $section,
            'groupLabel' => $groups[$group]['label'],
            'config' => $config,
            'fieldLabels' => CmsBlockCatalog::fieldLabels(),
            'blocks' => CmsBlock::query()
                ->where('group', $group)
                ->where('section', $section)
                ->with('lines')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(Request $request, string $group, string $section): RedirectResponse
    {
        $config = CmsBlockCatalog::sectionConfig($group, $section);
        abort_unless($config, 404);

        $data = $this->validated($request, $config);
        $block = CmsBlock::query()->create([
            ...$data,
            'group' => $group,
            'section' => $section,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->syncLines($block, $request, $config);

        return back()->with('success', 'Item added.');
    }

    public function update(Request $request, CmsBlock $block): RedirectResponse
    {
        $config = CmsBlockCatalog::sectionConfig($block->group, $block->section);
        abort_unless($config, 404);

        $data = $this->validated($request, $config);
        $block->update([
            ...$data,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->syncLines($block, $request, $config);

        return back()->with('success', 'Item updated.');
    }

    public function destroy(CmsBlock $block): RedirectResponse
    {
        $block->delete();

        return back()->with('success', 'Item deleted.');
    }

    /**
     * @param  array{fields: list<string>, has_lines?: bool}  $config
     * @return array<string, mixed>
     */
    private function validated(Request $request, array $config): array
    {
        $rules = [
            'is_active' => ['nullable', 'boolean'],
            'lines_text' => ['nullable', 'string'],
        ];

        foreach ($config['fields'] as $field) {
            $rules[$field] = match ($field) {
                'sort_order', 'year' => ['nullable', 'integer', 'min:0'],
                'body' => ['nullable', 'string'],
                default => ['nullable', 'string', 'max:500'],
            };
            if (in_array($field, ['title', 'metric'], true) && ! in_array('body', $config['fields'], true)) {
                // title often required for pains/solutions stored as title
            }
        }

        $data = $request->validate($rules);
        unset($data['lines_text'], $data['is_active']);

        return $data;
    }

    /**
     * @param  array{has_lines?: bool}  $config
     */
    private function syncLines(CmsBlock $block, Request $request, array $config): void
    {
        if (empty($config['has_lines'])) {
            return;
        }

        $block->lines()->delete();
        $lines = preg_split("/\r\n|\n|\r/", (string) $request->input('lines_text', '')) ?: [];
        $order = 0;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $block->lines()->create([
                'body' => $line,
                'sort_order' => $order++,
            ]);
        }
    }
}
