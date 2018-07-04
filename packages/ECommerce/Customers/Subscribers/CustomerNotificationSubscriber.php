<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 17/3/18
 * Time: 4:10 PM
 */

namespace Czone\ECommerce\Customers\Subscribers;


use Carbon\Carbon;
use Czone\ECommerce\Customers\Events\CustomerEmailUpdate;
use Czone\ECommerce\Customers\Events\CustomerRegisteredEvent;
use Czone\ECommerce\Customers\Models\Customer;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\ValidationTokens\Services\ValidationService;
use Illuminate\Auth\Events\Registered;

class CustomerNotificationSubscriber {

	public function onCustomerEmailUpdate(CustomerEmailUpdate $emailUpdate)
	{
		$validationService = app(ValidationService::class);
		$validationToken = $validationService->createToken($emailUpdate->user, 'email_updated', Carbon::now()->addYear());
		\Notification::send($emailUpdate->user, new GenericNotification('customers::emailUpdateConfirmationNotification', [
				'user'  =>  $emailUpdate->user,
				'validationToken' => $validationToken
			]
		));

		$emailUpdate->user->registration->email_verified_at = NULL;
		$emailUpdate->user->registration->save();
	}

	public function onRegisteredEvent(CustomerRegisteredEvent $event)
	{

		$validationService = app(ValidationService::class);
		$validationToken = $validationService->createToken($event->user, 'email_validation', Carbon::now()->addYear());
		\Notification::send($event->user, new GenericNotification('customers::emailConfirmationNotification', [
			'validationToken' => $validationToken,
			'user' => $event->user
		]));

	}

	public function subscribe($events)
	{
		$events->listen(CustomerEmailUpdate::class, self::class.'@onCustomerEmailUpdate');


		$events->listen(CustomerRegisteredEvent::class, self::class.'@onRegisteredEvent');
	}

}