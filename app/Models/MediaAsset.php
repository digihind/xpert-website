<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    protected $fillable = [
        'path',
        'filename',
        'disk',
        'mime',
        'size',
        'alt',
        'folder',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    public function url(): string
    {
        return asset($this->path);
    }

    /**
     * @return array{id: int, path: string, filename: string, url: string, mime: string|null, size: int, folder: string|null, alt: string|null}
     */
    public function toLibraryItem(): array
    {
        return [
            'id' => $this->id,
            'path' => $this->path,
            'filename' => $this->filename,
            'url' => $this->url(),
            'mime' => $this->mime,
            'size' => $this->size,
            'folder' => $this->folder,
            'alt' => $this->alt,
        ];
    }
}
