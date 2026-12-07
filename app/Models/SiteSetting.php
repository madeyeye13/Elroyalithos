<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Simple key/value settings that the admin can edit (e.g. payment terms).
 *   SiteSetting::get('balance_payment_terms')
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'balance_payment_terms' => 'The balance is due within one month. Late payment attracts a 10% charge on the remaining balance.',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            $value = Cache::rememberForever("site_setting.{$key}", function () use ($key) {
                return static::where('key', $key)->value('value');
            });
        } catch (\Throwable $e) {
            $value = null; // table missing (migration not run yet) - fall back to default
        }

        return filled($value) ? $value : ($default ?? (self::DEFAULTS[$key] ?? null));
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("site_setting.{$key}");
    }
}
