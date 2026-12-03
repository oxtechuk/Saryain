<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    protected static array $encryptedKeys = ['meta_capi_token'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('key', $key)->first();
        if (! $setting || $setting->value === null) {
            return $default;
        }

        return static::maybeDecrypt($key, $setting->value);
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): self
    {
        $stored = ($value !== null && $value !== '' && in_array($key, static::$encryptedKeys, true))
            ? Crypt::encryptString((string) $value)
            : $value;

        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $stored, 'group' => $group]
        );

        Cache::forget('sitekit.api.config');

        return $setting;
    }

    public static function getGroupMap(string $group): array
    {
        $rows = static::query()->where('group', $group)->pluck('value', 'key')->toArray();
        foreach ($rows as $key => $val) {
            $rows[$key] = static::maybeDecrypt($key, $val);
        }

        return $rows;
    }

    public static function getAllMap(): array
    {
        $rows = static::query()->pluck('value', 'key')->toArray();
        foreach ($rows as $key => $val) {
            $rows[$key] = static::maybeDecrypt($key, $val);
        }

        return $rows;
    }

    protected static function maybeDecrypt(string $key, mixed $value): mixed
    {
        if ($value === null || $value === '' || ! in_array($key, static::$encryptedKeys, true)) {
            return $value;
        }

        try {
            return Crypt::decryptString((string) $value);
        } catch (DecryptException) {
            return $value;
        }
    }
}
