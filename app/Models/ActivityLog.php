<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'details', 'ip', 'created_at'];

    protected function casts(): array
    {
        return ['details' => 'array', 'created_at' => 'datetime'];
    }

    public static function record(string $action, ?string $subjectType = null, ?int $subjectId = null, array $details = []): void
    {
        try {
            static::query()->create([
                'user_id' => auth()->id(),
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'details' => $details,
                'ip' => request()->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Logging must never break the main action.
        }
    }
}
