<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['scope', 'key', 'value'];

    /** All settings of one scope as [key => value]. */
    public static function forScope(string $scope): array
    {
        return static::where('scope', $scope)->pluck('value', 'key')->all();
    }

    public static function putMany(string $scope, array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(compact('scope', 'key'), compact('value'));
        }
    }

    public static function perPage(): int
    {
        return (int) (static::forScope('user:' . auth()->id())['per_page'] ?? 10);
    }
}
