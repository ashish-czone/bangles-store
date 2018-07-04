<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 20/6/18
 * Time: 5:35 PM
 */

namespace Czone\Core\Newsletters\Subscribers;


use Czone\Core\Api\Utils;
use Czone\Core\Notifications\GenericNotification;

class NotificationSubscriber {

	public function onSubscribe(\Czone\Core\Newsletters\Models\NewsletterSubscriber $subscriber)
	{
		\Notification::send($subscriber, new GenericNotification('newsletters::confirmSubscribed', [
				'subscriber' => $subscriber,
			])
		);
	}

	/**
	 * Register the listeners for the subscriber.
	 *
	 * @param  \Illuminate\Events\Dispatcher  $events
	 */
	public function subscribe($events)
	{
		$events->listen(Utils::getModelEventName('newsletter_subscribers', 'created'), self::class.'@onSubscribe');
	}

}