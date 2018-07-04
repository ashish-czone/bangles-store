<?php

namespace Czone\Core\Newsletters\Models;

use Czone\Core\Users\Models\User;
use Illuminate\Notifications\Notifiable;
use Czone\Core\Registrations\Models\Registration;

class NewsletterSubscriber extends \Eloquent
{
    use Notifiable;

    protected $table = 'newsletter_subscribers';
    //fields- email, created_at, user_id

    protected $rules = [
        'email' => 'required|email|max:255',
	    'status'    =>  'max:255'
    ];

	protected $unique = [
		'email'
	];

	protected $attributes = [
		'status'    =>  self::STATUS_SUBSCRIBED
	];

    protected $fillable = ['email', 'userable_id', 'userable_type'];

	const STATUS_SUBSCRIBED = 'subscribed';
	const STATUS_UNSUBSCRIBED = 'unsubscribed';

	public static function getStatusOptions()
	{
		return [
			self::STATUS_SUBSCRIBED     => 'Subscribe',
			self::STATUS_UNSUBSCRIBED   => 'UnSubscribe'
		];
	}


	public function registration()
	{
		return $this->belongsTo(Registration::class);
	}

    /**
     * Route notifications for the Nexmo channel.
     *
     * @return string
     */

    public function routeNotificationForMail(){
        return $this->email?:$this->registration->email;
    }
}