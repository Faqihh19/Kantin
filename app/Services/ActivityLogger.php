<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log(string $action, ?string $description = null, ?Request $request = null): void
    {
        $request = $request ?? request();
        $user = Auth::user();

        ActivityLog::create([
            'action' => $action,
            'description' => $description,
            'actor_type' => $user ? get_class($user) : 'guest',
            'actor_id' => $user?->id,
            'actor_role' => $user?->role,
        ]);
    }
}

