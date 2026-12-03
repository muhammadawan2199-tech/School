<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'is_encrypted', 'group'];

    protected function casts(): array
    {
        return ['is_encrypted' => 'boolean'];
    }

    public static function valueFor(string $key, mixed $default = null): mixed
    {
        try {
            if (! Schema::hasTable('settings')) {
                return $default;
            }

            $row = static::query()->where('key', $key)->first();
        } catch (\Throwable) {
            return $default;
        }

        if (! $row || $row->value === null || $row->value === '') {
            return $default;
        }

        if (! $row->is_encrypted) {
            return $row->value;
        }

        try {
            return Crypt::decryptString($row->value);
        } catch (\Throwable) {
            // APP_KEY changed: the secret is deliberately unusable and must be
            // entered again instead of exposing broken cipher text.
            return $default;
        }
    }

    public static function put(string $key, mixed $value, bool $encrypt = false, string $group = 'general'): void
    {
        $stored = $value;
        if ($encrypt && filled($value)) {
            $stored = Crypt::encryptString((string) $value);
        }

        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $stored, 'is_encrypted' => $encrypt, 'group' => $group],
        );
    }
}
