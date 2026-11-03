<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'member_type',
        'role',
        'location',
        'since',
        'linkedin',
        'email',
        'phone',
        'initials',
        'photo_path',
        'body',
        'highlights',
        'sort_order',
        'is_active',
    ];

    public const TYPE_LEADERSHIP = 'leadership';

    public const TYPE_TEAM = 'team';

    /**
     * @return array<string, string>
     */
    public static function memberTypes(): array
    {
        return [
            self::TYPE_LEADERSHIP => 'Leadership',
            self::TYPE_TEAM => 'Team',
        ];
    }

    public function isLeadership(): bool
    {
        return ($this->member_type ?: self::TYPE_LEADERSHIP) === self::TYPE_LEADERSHIP;
    }

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
