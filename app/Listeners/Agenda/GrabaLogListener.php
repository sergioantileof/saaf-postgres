<?php

namespace App\Listeners\Agenda;

use App\Events\AgendaEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class GrabaLogListener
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
    public function handle(AgendaEvent $event): void
    {
        Log::info($event);
    }
}
