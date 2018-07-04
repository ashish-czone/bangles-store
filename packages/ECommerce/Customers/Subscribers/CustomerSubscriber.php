<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 14/3/18
 * Time: 11:16 AM
 */

namespace Czone\ECommerce\Customers\Subscribers;

use Czone\ECommerce\Customers\Events\CustomerRegisteredEvent;
use Illuminate\Auth\Events\Login;

class CustomerSubscriber {

	public function onLogin(Login $login)
	{
		$user = $login->user;
		$user->last_logged_in = new \DateTime();

		$user->save();
	}

	public function onCustomerRegisteredEvent(CustomerRegisteredEvent $event)
	{
		$event->user->addPermission('customers.login');
	}

	/**
	 * Register the listeners for the subscriber.
	 *
	 * @param  \Illuminate\Events\Dispatcher  $events
	 */
	public function subscribe($events)
	{
		//$events->listen(Login::class, self::class.'@onLogin');

		$events->listen(CustomerRegisteredEvent::class, self::class.'@onCustomerRegisteredEvent');
	}

}