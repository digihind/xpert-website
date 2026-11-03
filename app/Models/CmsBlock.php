<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsBlock extends Model
{
    protected $fillable = [
        'group',
        'section',
        'title',
        'subtitle',
        'body',
        'icon',
        'image_path',
        'link_url',
        'metric',
        'year',
        'frame',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'year' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function lines(): HasMany
    {
        return $this->hasMany(CmsBlockLine::class)->orderBy('sort_order');
    }

    /**
     * @return \Illuminate\Support\Collection<int, self>
     */
    public static function forSection(string $group, string $section)
    {
        return static::query()
            ->where('group', $group)
            ->where('section', $section)
            ->where('is_active', true)
            ->with('lines')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
