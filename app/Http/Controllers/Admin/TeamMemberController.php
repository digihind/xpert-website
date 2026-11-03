<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        return view('admin.cms.team', [
            'members' => TeamMember::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['highlights_text']);
        $data['highlights'] = $this->parseLines($request->input('highlights_text'));
        $data['is_active'] = $request->boolean('is_active', true);

        TeamMember::query()->create($data);

        return back()->with('success', 'Team member added.');
    }

    public function update(Request $request, TeamMember $member): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['highlights_text']);
        $data['highlights'] = $this->parseLines($request->input('highlights_text'));
        $data['is_active'] = $request->boolean('is_active');

        $member->update($data);

        return back()->with('success', 'Team member updated.');
    }

    public function destroy(TeamMember $member): RedirectResponse
    {
        $member->delete();

        return back()->with('success', 'Team member deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'member_type' => ['required', 'in:leadership,team'],
            'role' => ['nullable', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'since' => ['nullable', 'string', 'max:180'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'email' => ['nullable', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:30'],
            'initials' => ['nullable', 'string', 'max:8'],
            'photo_path' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'highlights_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @return list<string>
     */
    private function parseLines(?string $text): array
    {
        $lines = preg_split("/\r\n|\n|\r/", (string) $text) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
