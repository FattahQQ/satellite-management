<?php

namespace App\Listeners;

use App\Models\UserActivityLog;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Request;

class LogUserLogout
{
    public function __construct(protected Request $request)
    {
    }

    public function handle(Logout $event): void
    {
        if (! $event->user) {
            return;
        }

        UserActivityLog::create([
            'user_id' => $event->user->id,
            'event_type' => 'logout',
            'method' => $this->request->method(),
            'path' => $this->request->path(),
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
            'logged_out_at' => now(),
        ]);
    }
}