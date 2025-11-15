<?php

use App\Models\AppLog;

if (! function_exists('log_event')) {
    function log_event(string $type, array $context = []): void
    {
        try {
            AppLog::create([
                'actor_user_id' => auth()->id(),
                'level'         => 'info',
                'action'        => $type,
                'message'       => null,
                'context'       => $context,
            ]);
        } catch (\Throwable $e) {
            // Never break app because of logging
        }
    }
}
