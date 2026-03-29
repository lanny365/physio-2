<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditTrail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model',
        'model_id',
        'changes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Static methods to log events
    public static function logCreate($model, $modelId, $user = null)
    {
        $user = $user ?? auth()->user();
        if (!$user) {
            return;
        }

        static::create([
            'user_id' => $user->id,
            'action' => 'created',
            'model' => $model,
            'model_id' => $modelId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public static function logUpdate($model, $modelId, $user = null, $changes = null)
    {
        $user = $user ?? auth()->user();
        if (!$user) {
            return;
        }

        static::create([
            'user_id' => $user->id,
            'action' => 'updated',
            'model' => $model,
            'model_id' => $modelId,
            'changes' => $changes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public static function logDelete($model, $modelId, $user = null)
    {
        $user = $user ?? auth()->user();
        if (!$user) {
            return;
        }

        static::create([
            'user_id' => $user->id,
            'action' => 'deleted',
            'model' => $model,
            'model_id' => $modelId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public static function logView($model, $modelId, $user = null)
    {
        $user = $user ?? auth()->user();
        if (!$user) {
            return;
        }

        static::create([
            'user_id' => $user->id,
            'action' => 'viewed',
            'model' => $model,
            'model_id' => $modelId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
