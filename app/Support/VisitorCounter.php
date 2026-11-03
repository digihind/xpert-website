<?php

namespace App\Support;

use App\Models\CmsSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class VisitorCounter
{
    public const KEY = 'site_visitor_count';

    public static function total(): int
    {
        return (int) Cache::remember('site.visitor_count', 30, function () {
            return (int) CmsSetting::getValue(self::KEY, 0);
        });
    }

    public static function hit(): int
    {
        // Atomic increment when possible
        $affected = DB::table('cms_settings')
            ->where('key', self::KEY)
            ->update([
                'value' => DB::raw('CAST(value AS UNSIGNED) + 1'),
                'updated_at' => now(),
            ]);

        if ($affected === 0) {
            CmsSetting::setValue(self::KEY, '1', 'site', 'text', 'Total visitors');
            Cache::forget('site.visitor_count');

            return 1;
        }

        Cache::forget('site.visitor_count');

        return self::total();
    }

    public static function formatted(): string
    {
        return number_format(self::total());
    }
}
