<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterColumn;
use App\Models\FooterLink;
use App\Support\FooterCms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FooterMenuController extends Controller
{
    public function index(): View
    {
        return view('admin.cms.footer-menus', [
            'columns' => FooterColumn::query()->with('links')->orderBy('sort_order')->orderBy('id')->get(),
            'routeOptions' => FooterCms::routeOptions(),
            'pageOptions' => FooterCms::pageOptions(),
        ]);
    }

    public function storeColumn(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:links,contact'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        FooterColumn::query()->create([
            'title' => $data['title'],
            'type' => $data['type'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Footer column added.');
    }

    public function updateColumn(Request $request, FooterColumn $column): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:links,contact'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $column->update([
            'title' => $data['title'],
            'type' => $data['type'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Footer column updated.');
    }

    public function destroyColumn(FooterColumn $column): RedirectResponse
    {
        $column->delete();

        return back()->with('success', 'Footer column removed.');
    }

    public function storeLink(Request $request, FooterColumn $column): RedirectResponse
    {
        abort_unless($column->type === 'links', 404);

        $data = $this->validatedLink($request);

        FooterLink::query()->create([
            ...$data,
            'footer_column_id' => $column->id,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Footer link added.');
    }

    public function updateLink(Request $request, FooterLink $link): RedirectResponse
    {
        $data = $this->validatedLink($request);

        $link->update([
            ...$data,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Footer link updated.');
    }

    public function destroyLink(FooterLink $link): RedirectResponse
    {
        $link->delete();

        return back()->with('success', 'Footer link removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedLink(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:160'],
            'link_type' => ['required', 'in:route,url,page'],
            'link_value' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
