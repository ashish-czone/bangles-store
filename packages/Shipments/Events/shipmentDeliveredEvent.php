<?php

namespace Czone\Shipments\Events;

use Czone\Shipments\Models\Shipment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class shipmentDeliveredEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

	public $shipment;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Shipment $shipment)
    {
        $this->shipment =   $shipment;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
