<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ComplianceDocument extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'file_path',
        'category',
        'is_public',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ComplianceDocument $doc): void {
            if (blank($doc->slug)) {
                $doc->slug = Str::slug($doc->title);
            }
        });
    }
}
