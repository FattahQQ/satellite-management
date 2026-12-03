<?php

namespace App\Listeners;

use App\Models\UserActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class LogUserLogin
{
    public function __construct(protected Request $request)
    {
    }

    public function handle(Login $event): void
    {
        if (! $event->user) {
            return;
        }

        UserActivityLog::create([
            'user_id' => $event->user->id,
            'event_type' => 'login',
            'method' => $this->request->method(),
            'path' => $this->request->path(),
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
            'logged_in_at' => now(),
        ]);
    }
}