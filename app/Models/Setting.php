<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    private const CACHE_KEY = 'site_settings_map';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    protected static function booted(): void
    {
        static::saved(static function (): void {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(static function (): void {
            Cache::forget(self::CACHE_KEY);
        });
    }

    /**
     * Ambil seluruh pengaturan dalam bentuk associative array [key => value] dengan cache.
     *
     * @return array<string, string|null>
     */
    public static function allMap(): array
    {
        return Cache::rememberForever(
            self::CACHE_KEY,
            static fn (): array => static::query()->pluck('value', 'key')->toArray()
        );
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return static::allMap()[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
