<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 14/3/18
 * Time: 11:16 AM
 */

namespace Czone\Core\Users\Subscribers;


use Czone\Core\Users\Events\UserRegistered;
use Illuminate\Auth\Events\Login;

class UserSubscriber {

	public function onLogin(Login $login)
	{
		$user = $login->user;
		$user->last_logged_in = new \DateTime();

		$user->save();
	}

	public function onUserRegisteredEvent(UserRegistered $registered)
	{
		$registered->user->addPermission('users.login');
	}

	/**
	 * Register the listeners for the subscriber.
	 *
	 * @param  \Illuminate\Events\Dispatcher  $events
	 */
	public function subscribe($events)
	{
		//$events->listen(Login::class, self::class.'@onLogin');

		$events->listen(UserRegistered::class, self::class.'@onUserRegisteredEvent');
	}

}