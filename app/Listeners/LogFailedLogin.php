<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Log;

class LogFailedLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Failed $event): void
    {
        $username=$event->credentials['email'] ?? 'Desconocido';
        $ip_address = request()->ip();
        Log::channel('syslog_remote')->warning("Autenticación Fallida: Usuario '${username}' intentó acceder desde IP: '${ip_address}'");
    }
}
