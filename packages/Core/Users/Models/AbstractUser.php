<?php

namespace Czone\Core\Users\Models;

use Carbon\Carbon;

use Czone\Core\Api\Controllers\UtilsController;
use Czone\Core\Authorization\Interfaces\AuthorizesActionsInterface;
use Czone\Core\Countries\Models\Country;
use Czone\Core\Media\Traits\HasMediaAttributes;
use Czone\Core\Notifications\Models\Notification;
use Czone\Core\Registrations\Models\Registration;
use Czone\Core\Roles\Traits\HasRoles;
use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notifiable;

use Eloquent;


abstract class AbstractUser extends Eloquent  implements \Illuminate\Contracts\Auth\Authenticatable ,\Illuminate\Contracts\Auth\CanResetPassword, Authorizable
{
    use \Illuminate\Auth\Authenticatable, \Illuminate\Foundation\Auth\Access\Authorizable, CanResetPassword, Notifiable, HasMediaAttributes, HasRoles;



    //public $timestamps = false;

    public $displayField = 'name';


    const STATUS_ACTIVE = 'active';
    const STATUS_PENDING = 'pending';

    protected $attributes = ['status' => self::STATUS_PENDING];

    protected $fillable =   ["name","timezone"];

    public static $fulltextColumns = ['name', 'status'];



    protected $rules = [
        'name' => 'required|max:255',
        //'email' => 'required|email|max:190',
    ];


    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'device_token' => 'array',
        'country_id' => 'reference.countries'
    ];

    public static function boot(){
        parent::boot();
        static::deleted(function (AbstractUser $user){
            $user->registration->delete();
        });
    }

	public function registration()
	{
		return $this->morphOne(Registration::class, 'userable');
	}


    public function getStatusOptions(){
        return [
            static::STATUS_PENDING => 'Pending',
            static::STATUS_ACTIVE => 'Active'
        ];
    }

    public function getTimezoneOptions()
    {
        return UtilsController::$timezones;
    }

    public function country(){
        return $this->belongsTo(Country::class, 'country_id', 'country_id');
    }



    /**
    DEFINE RELATIONS HERE
     ***/

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class, 'notifiable_id')
            ->where('notifications.read_at', NULL);
    }


    /**
     * Route notifications for the Nexmo channel.
     *
     * @return string
     */

    public function routeNotificationForMail(){
	    $this->load('registration');
        return $this->registration->email;
    }

    public function routeNotificationForSms()
    {
        return $this->mobile;
    }

    public function routeNotificationForNexmo()
    {
        return $this->mobile;
    }

    public function routeNotificationForFcm()
    {
        return $this->device_token;
    }

    public function getMediaColumns(): array
    {
        return ['avatar' => static::MEDIA_TYPE_IMAGE];
    }

    public static function getUsersWithBirthDaysOn(Carbon $date):Collection{
        return static::where(\DB::raw("DATE_FORMAT(date_of_birth,'%m-%d')"), $date->format('m-d'))
            ->get();
    }

    public static function getUsersWhoDidNotLoginSince(Carbon $date, $interval){
        $date = $date->subDays($interval);
        return static::where("last_logged_in", "<", $date)
            ->get();
    }


    public function getLastLoggedInAttribute($value){
        return $this->toUserTimezone($value);
    }


	/**
	 * Get the password for the user.
	 *
	 * @return string
	 */
	public function getAuthPassword()
	{
		return $this->registration->password;
	}



}