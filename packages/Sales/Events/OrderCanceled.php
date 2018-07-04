<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 06/03/18
 * Time: 10:55 AM
 */

namespace Czone\Sales\Events;

use Czone\Sales\Models\Order;
use Czone\Shipments\Models\Shipment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;



class OrderCanceled
{
	use Dispatchable, InteractsWithSockets, SerializesModels;

	public $order;

	/**
	 * Create a new event instance.
	 *
	 * @return void
	 */
	public function __construct(Order $order)
	{
		$this->order =   $order;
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