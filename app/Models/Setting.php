<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'value_type',
        'description',
        'is_public',
        'group',
    ];

    // Cache duration (in minutes)
    const CACHE_DURATION = 60;

    // Helper Methods
    public static function get($key, $default = null)
    {
        $cacheKey = "setting_{$key}";
        
        return Cache::remember($cacheKey, now()->addMinutes(self::CACHE_DURATION), function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? self::castValue($setting->value, $setting->value_type) : $default;
        });
    }

    public static function set($key, $value, $valueType = 'string'): bool
    {
        Cache::forget("setting_{$key}");
        
        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'value_type' => $valueType,
            ]
        ) !== null;
    }

    protected static function castValue($value, $valueType)
    {
        return match($valueType) {
            'integer' => (int) $value,
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($value, true),
            default => $value,
        };
    }

    public static function getPublicSettings(): array
    {
        return Cache::remember('public_settings', now()->addMinutes(self::CACHE_DURATION), function () {
            $settings = self::where('is_public', true)->get();
            $result = [];
            foreach ($settings as $setting) {
                $result[$setting->key] = self::castValue($setting->value, $setting->value_type);
            }
            return $result;
        });
    }
}
