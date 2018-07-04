<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 17/3/18
 * Time: 4:10 PM
 */

namespace DummyNamespace\Subscribers;


use Carbon\Carbon;
use DummyNamespace\Events\DummyClassNameEmailUpdate;
use DummyNamespace\Events\DummyClassNameRegisteredEvent;
use DummyNamespace\Models\DummyClassName;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\ValidationTokens\Services\ValidationService;
use Illuminate\Auth\Events\Registered;

class DummyNotificationSubscriberClass {

	public function onDummyClassNameEmailUpdate(DummyClassNameEmailUpdate $emailUpdate)
	{
		$validationService = app(ValidationService::class);
		$validationToken = $validationService->createToken($emailUpdate->user, 'email_updated', Carbon::now()->addYear());
		\Notification::send($emailUpdate->user, new GenericNotification('DummyTableName::emailUpdateConfirmationNotification', [
				'user'  =>  $emailUpdate->user,
				'validationToken' => $validationToken
			]
		));

		$emailUpdate->user->registration->email_verified_at = NULL;
		$emailUpdate->user->registration->save();
	}

	public function onRegisteredEvent(DummyClassNameRegisteredEvent $event)
	{

		$validationService = app(ValidationService::class);
		$validationToken = $validationService->createToken($event->user, 'email_validation', Carbon::now()->addYear());
		\Notification::send($event->user, new GenericNotification('DummyTableName::emailConfirmationNotification', [
			'validationToken' => $validationToken,
			'user' => $event->user
		]));

	}

	public function subscribe($events)
	{
		$events->listen(DummyClassNameEmailUpdate::class, self::class.'@onDummyClassNameEmailUpdate');

		if(config('users.email_validation'))
		{
			$events->listen(DummyClassNameRegisteredEvent::class, self::class.'@onRegisteredEvent');
		}
	}

}