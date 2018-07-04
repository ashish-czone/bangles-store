<?php

namespace Czone\Sales\Subscribers;

use Czone\Core\Api\Utils;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\Users\Models\User;
use Czone\Sales\Events\OrderCanceled;
use Czone\Sales\Events\OrderRefunded;
use Czone\Sales\Events\OrderShipped;
use Czone\Sales\Models\Invoice;
use Czone\Shipments\Models\Shipment;

class NotificationSubscriber {

	/**
	 * Handle user login events.
	 */
	public function onOrderConfirmation(Invoice $invoice) {
		$user = $invoice->order->customer;
		\Notification::send($user, new GenericNotification('sales::invoiceGeneratedNotification', [
					'invoice' => $invoice,
					'user' => $user
					])
		);

		$users   =   User::all();

		if($users->isNotEmpty())
		{
			foreach ($users as $usr)
			{
				\Notification::send($usr, new GenericNotification('sales::orderConfirmationAdminNotification', [
						'user' => $usr,
						'orderConfirmed'    =>  $invoice
					])
				);
			}
		}

	}

	public function onOrderShipped(OrderShipped $orderShipped)
	{
		if($orderShipped->shipment->send_notification)
		{
			$user = $orderShipped->shipment->order->customer;

			\Notification::send($user, new GenericNotification('sales::orderShippedNotification', [
					'orderShipped' => $orderShipped,
					'user' => $user
				])
			);
		}
	}

	public function onOrderRefunded(OrderRefunded $orderRefunded)
	{
		$user = $orderRefunded->order->customer;

		\Notification::send($user, new GenericNotification('sales::orderRefundedNotification', [
				'order' => $orderRefunded->order,
				'user' => $user
			])
		);
	}

	public function onOrderCanceled(OrderCanceled $orderCanceled)
	{
		$user = $orderCanceled->order->customer;

		\Notification::send($user, new GenericNotification('sales::orderCanceledNotification', [
				'orderCanceled' => $orderCanceled,
				'user' => $user
			])
		);

		$users   =   User::get();

		if($users->isNotEmpty())
		{
			foreach ($users as $usr)
			{
				\Notification::send($user, new GenericNotification('sales::orderCanceledAdminNotification', [
						'orderCanceled' => $orderCanceled,
						'user' => $usr
					])
				);
			}
		}
	}

	/**
	 * Register the listeners for the subscriber.
	 *
	 * @param  \Illuminate\Events\Dispatcher  $events
	 */
	public function subscribe($events)
	{
		$events->listen(OrderShipped::class, static::class.'@onOrderShipped');

		//$this->onInvoiceCreated('created', [Invoice::first()]);
		$events->listen(
			Utils::getModelEventName('invoices', 'created'),
			static::class.'@onOrderConfirmation'
		);



		$events->listen(OrderCanceled::class, static::class.'@onOrderCanceled');
		$events->listen(OrderRefunded::class, static::class.'@onOrderRefunded');

		/*$events->listen(
			'Illuminate\Auth\Events\Logout',
			'App\Listeners\UserEventSubscriber@onUserLogout'
		);*/
	}
}