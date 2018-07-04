<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 13/4/18
 * Time: 3:16 PM
 */

namespace Czone\Core\Registrations\Subscribers;


use Illuminate\Auth\Events\Login;

class RegistrationSubscriber {

	public function onLoginEvent(Login $login)
	{
		$user = $login->user;

		$user->registration()->update(['last_logged_in' => new \DateTime()]);
	}

	/**
	 * Register the listeners for the subscriber.
	 *
	 * @param  \Illuminate\Events\Dispatcher  $events
	 */

	public function subscribe($events)
	{
		$events->listen(Login::class, self::class.'@onLoginEvent');
	}
}