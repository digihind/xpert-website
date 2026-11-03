<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CmsSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'label',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('key', $key)->first();

        return $setting?->value ?? $default;
    }

    public static function setValue(
        string $key,
        mixed $value,
        string $group = 'general',
        string $type = 'text',
        ?string $label = null
    ): self {
        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value,
                'type' => $type,
                'label' => $label ?? str_replace('_', ' ', ucfirst($key)),
            ]
        );

        Cache::forget('cms.group.'.$group);

        return $setting;
    }

    /**
     * @return array<string, mixed>
     */
    public static function groupValues(string $group): array
    {
        return static::query()
            ->where('group', $group)
            ->get()
            ->mapWithKeys(function (self $row) {
                $value = $row->value;
                if (in_array($row->type, ['json', 'list'], true) && is_string($value) && $value !== '') {
                    $decoded = json_decode($value, true);
                    $value = json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
                }

                return [$row->key => $value];
            })
            ->all();
    }
}
