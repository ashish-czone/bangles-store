<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 7/3/18
 * Time: 6:14 PM
 */

namespace Czone\Shipments\Subscribers;


use Czone\Core\Notifications\GenericNotification;
use Czone\Shipments\Events\shipmentDeliveredEvent;

class NotificationSubscriber {

	public function onShipmentDelivered(shipmentDeliveredEvent $shipmentDeliveredEvent)
	{
		$user = $shipmentDeliveredEvent->shipment->order->customer;

		\Notification::send($user, new GenericNotification('shipments::shipmentDeliveredNotification', [
				'shipmentDeliveredEvent' => $shipmentDeliveredEvent,
				'user' => $user
			])
		);
	}

	public function subscribe($events)
	{
		$events->listen(shipmentDeliveredEvent::class, static::class.'@onShipmentDelivered');
	}

}