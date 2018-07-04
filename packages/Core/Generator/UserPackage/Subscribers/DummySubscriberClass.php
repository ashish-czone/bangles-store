<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 14/3/18
 * Time: 11:16 AM
 */

namespace DummyNamespace\Subscribers;

use DummyNamespace\Events\DummyClassNameRegisteredEvent;
use Illuminate\Auth\Events\Login;

class DummySubscriberClass {

	public function onLogin(Login $login)
	{
		$user = $login->user;
		$user->last_logged_in = new \DateTime();

		$user->save();
	}

	public function onDummyClassNameRegisteredEvent(DummyClassNameRegisteredEvent $event)
	{
		$event->user->addPermission('DummyTableName.login');
	}

	/**
	 * Register the listeners for the subscriber.
	 *
	 * @param  \Illuminate\Events\Dispatcher  $events
	 */
	public function subscribe($events)
	{
		//$events->listen(Login::class, self::class.'@onLogin');

		$events->listen(DummyClassNameRegisteredEvent::class, self::class.'@onDummyClassNameRegisteredEvent');
	}

}