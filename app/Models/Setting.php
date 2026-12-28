<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = ['key', 'group', 'label', 'value', 'type'];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = self::allCached();

        return $all[$key] ?? $default;
    }

    public static function allCached(): array
    {
        return Cache::remember('ppid_settings', 300, function () {
            try {
                return self::query()->pluck('value', 'key')->toArray();
            } catch (\Throwable) {
                return [];
            }
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('ppid_settings');
    }
}
