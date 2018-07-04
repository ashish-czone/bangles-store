<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 12/3/18
 * Time: 2:56 PM
 */

namespace Czone\Core\Contact\Subscribers;


use Czone\Core\Contact\Events\ContactFormSubmissionEvent;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\Users\Models\User;

class NotificationSubscriber {

	public function onContactFormSubmission(ContactFormSubmissionEvent $contactFormSubmissionEvent)
	{
		$users   =   User::get();

		if($users->isNotEmpty())
		{
			foreach ($users as $user)
			{
				\Notification::send($user, new GenericNotification('contacts::contactFormSubmission', [
						'admin' => $user,
						'contact' => $contactFormSubmissionEvent->contactFormSubmission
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
		$events->listen(ContactFormSubmissionEvent::class, self::class.'@onContactFormSubmission');
	}

}