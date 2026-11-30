<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'module', 'description', 'visibility'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $module, string $description, string $visibility = 'officers'): void
    {
        static::create([
            'user_id' => auth()->id(),
            'module' => $module,
            'description' => $description,
            'visibility' => $visibility,
        ]);
    }
}
