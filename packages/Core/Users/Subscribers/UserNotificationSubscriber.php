<?php

namespace Czone\Core\Users\Subscribers;

use Carbon\Carbon;
use Czone\Core\Api\Events\DayStartedEvent;
use Czone\Core\Notifications\GenericNotification;
use Czone\Core\Users\Events\CustomerEmailUpdate;
use Czone\Core\Users\Events\UserEmailUpdate;
use Czone\Core\Users\Events\UserRegistered;
use Czone\Core\Users\Models\User;
use Czone\Core\ValidationTokens\Services\ValidationService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;

class UserNotificationSubscriber
{

    public function onDayStarted(DayStartedEvent $event){
        //Send notification to users with birthdays
        $users = User::getUsersWithBirthDaysOn($event->getDate());
        foreach ($users as $user){
            \Notification::send($user, new GenericNotification('users::birthdayNotification', [
                'user' => $user,
                'date' => $event->getDate()
            ]));
        }

        //Send notifications to user for not logging in
        $interval = config('users.threshold_for_notifying_not_logged_in_users');
        $users = User::getUsersWhoDidNotLoginSince($event->getDate(), $interval);
        foreach ($users as $user){
            \Notification::send($user, new GenericNotification('users::notLoggedInNotification', [
                'user' => $user,
                'date' => $event->getDate(),
                'interval' => $interval
            ]));
        }

    }

    public function onRegistered(UserRegistered $event){
	    /**
	     * @var $validationService ValidationService
	     */

	    $user = app(User::class);


	    $validationService = app(ValidationService::class);
	    $validationToken = $validationService->createToken($event->user, 'email_validation', Carbon::now()->addYear());
	    \Notification::send($event->user, new GenericNotification('users::emailConfirmationNotification', [
		    'validationToken' => $validationToken,
		    'user' => $event->user
	    ]));

    }

    public function onUserEmailUpdate(UserEmailUpdate $emailUpdate)
    {
	    $validationService = app(ValidationService::class);
	    $validationToken = $validationService->createToken($emailUpdate->user, 'email_updated', Carbon::now()->addYear());
	    \Notification::send($emailUpdate->user, new GenericNotification('users::emailUpdateConfirmationNotification', [
			    'user'  =>  $emailUpdate->user,
			    'validationToken' => $validationToken
		    ]
	    ));

	    $emailUpdate->user->registration->email_verified_at = NULL;
	    $emailUpdate->user->registration->save();
    }


    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        //$this->onInvoiceCreated('created', [Invoice::first()]);

        $events->listen(
            DayStartedEvent::class,
            static::class.'@onDayStarted'
        );

	    if(config('users.email_validation')){
		    $events->listen(UserRegistered::class, static::class.'@onRegistered');
	    }

	    $events->listen(UserEmailUpdate::class, self::class.'@onUserEmailUpdate');

    }

}