<?php

namespace App\Events;

use App\Models\Salon;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SalonCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $salon;

    public function __construct(Salon $salon)
    {
        $this->salon = $salon;
    }

    public function broadcastOn(): array
    {
        // On diffuse sur un canal spécifique au serveur
        return [
            new Channel('server.' . $this->salon->server_id),
        ];
    }
}
