<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Route;

class FooterLink extends Model
{
    protected $fillable = [
        'footer_column_id',
        'label',
        'link_type',
        'link_value',
        'open_in_new_tab',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'open_in_new_tab' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function column(): BelongsTo
    {
        return $this->belongsTo(FooterColumn::class, 'footer_column_id');
    }

    public function href(): string
    {
        $value = trim((string) $this->link_value);

        return match ($this->link_type) {
            'url' => $value !== '' ? $value : '#',
            'page' => $value !== '' ? route('pages.show', $value) : '#',
            default => ($value !== '' && Route::has($value)) ? route($value) : '#',
        };
    }
}
