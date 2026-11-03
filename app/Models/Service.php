<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'icon',
        'image_path',
        'excerpt',
        'lead',
        'body',
        'body_paragraphs',
        'features',
        'offerings',
        'highlights',
        'sort_order',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'offerings' => 'array',
            'highlights' => 'array',
            'body_paragraphs' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Service $service): void {
            if (blank($service->slug)) {
                $service->slug = Str::slug($service->title);
            }
        });
    }

    /**
     * Shape used by the public service-show view.
     *
     * @return object
     */
    public function toPublicObject(): object
    {
        $paragraphs = $this->body_paragraphs;
        if (empty($paragraphs) && filled($this->body)) {
            $paragraphs = preg_split("/\n{2,}/", trim((string) $this->body)) ?: [];
        }

        return (object) [
            'slug' => $this->slug,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'icon' => $this->icon,
            'image' => $this->image_path ?: null,
            'excerpt' => $this->excerpt,
            'lead' => $this->lead ?: $this->excerpt,
            'body' => array_values(array_filter($paragraphs ?? [])),
            'features' => $this->features ?? [],
            'offerings' => $this->offerings ?? [],
            'highlights' => $this->highlights ?? [],
        ];
    }
}
