<?php

namespace App\Events;

use App\Models\AgendaProceso;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AgendaEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $agendaProceso;
    /**
     * Create a new event instance.
     */
    public function __construct($agendaProceso)
    {
        $this->agendaProceso = $agendaProceso;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return $this->agendaProceso;
    }
}
