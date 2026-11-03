<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaLibraryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (MediaAsset::query()->count() === 0) {
            $this->syncFromDisk();
        }

        $query = MediaAsset::query()->orderByDesc('id');

        if ($folder = $request->string('folder')->toString()) {
            $query->where('folder', $folder);
        }

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('filename', 'like', '%'.$search.'%')
                    ->orWhere('path', 'like', '%'.$search.'%')
                    ->orWhere('alt', 'like', '%'.$search.'%');
            });
        }

        $items = $query->limit(200)->get()->map->toLibraryItem()->values();

        if ($request->wantsJson() || $request->boolean('json')) {
            return response()->json([
                'items' => $items,
                'folders' => MediaAsset::query()
                    ->whereNotNull('folder')
                    ->distinct()
                    ->orderBy('folder')
                    ->pluck('folder'),
            ]);
        }

        return view('admin.cms.media', [
            'items' => MediaAsset::query()->orderByDesc('id')->paginate(48),
            'folders' => MediaAsset::query()
                ->whereNotNull('folder')
                ->distinct()
                ->orderBy('folder')
                ->pluck('folder'),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,gif,webp,svg,ico'],
            'alt' => ['nullable', 'string', 'max:180'],
            'folder' => ['nullable', 'string', 'max:120'],
        ]);

        $file = $request->file('file');
        $folder = trim((string) ($data['folder'] ?? 'media'), '/');
        $folder = $folder !== '' ? $folder : 'media';
        $subdir = 'images/'.$folder.'/'.now()->format('Y/m');
        $dir = public_path($subdir);
        File::ensureDirectoryExists($dir);

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $filename = $base.'-'.Str::lower(Str::random(6)).'.'.$ext;
        $file->move($dir, $filename);

        $path = $subdir.'/'.$filename;
        $asset = MediaAsset::query()->updateOrCreate(
            ['path' => $path],
            [
                'filename' => $filename,
                'mime' => $file->getClientMimeType() ?: File::mimeType(public_path($path)),
                'size' => File::size(public_path($path)),
                'alt' => $data['alt'] ?? null,
                'folder' => $folder,
            ]
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['item' => $asset->toLibraryItem()]);
        }

        return back()->with('success', 'Image uploaded to media library.');
    }

    public function destroy(MediaAsset $media): JsonResponse|RedirectResponse
    {
        $full = public_path($media->path);
        if (is_file($full) && str_starts_with(realpath($full) ?: '', realpath(public_path('images')) ?: '___')) {
            // Keep seeded graphics/clients — only delete files under images/media
            if (str_starts_with($media->path, 'images/media/')) {
                @unlink($full);
            }
        }

        $media->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Removed from media library.');
    }

    public function sync(): RedirectResponse
    {
        $count = $this->syncFromDisk();

        return back()->with('success', "Synced {$count} images into the media library.");
    }

    private function syncFromDisk(): int
    {
        $root = public_path('images');
        if (! is_dir($root)) {
            return 0;
        }

        $count = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $ext = strtolower($file->getExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'], true)) {
                continue;
            }

            $absolute = $file->getPathname();
            $relative = 'images/'.ltrim(str_replace('\\', '/', substr($absolute, strlen($root))), '/');
            $folder = explode('/', Str::after($relative, 'images/'))[0] ?? 'images';

            MediaAsset::query()->updateOrCreate(
                ['path' => $relative],
                [
                    'filename' => $file->getFilename(),
                    'mime' => File::mimeType($absolute) ?: null,
                    'size' => $file->getSize(),
                    'folder' => $folder,
                ]
            );
            $count++;
        }

        return $count;
    }
}
