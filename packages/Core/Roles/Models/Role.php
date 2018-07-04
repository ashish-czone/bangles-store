<?php

namespace Czone\Core\Roles\Models;

use Czone\Core\Api\Traits\HasSlug;
use Czone\Core\Authorization\Models\AccessRule;
use Czone\Core\Users\Models\User;
use Illuminate\Notifications\Notifiable;

class Role extends \Eloquent
{
    use Notifiable, HasSlug;

    protected $fillable = ['title'];

	protected $adminFillable    =   ['title', 'type'];

	protected $rules    =   [
		'title' =>   'required|max:255',
		'type'  =>  'required|max:190'
	];

	const TYPE_USERS = 'users';
	const TYPE_EVALUATORS = 'evaluators';
	const TYPE_CLIENTS = 'clients';

	public static function getTypeOptions()
	{
		return [
			self::TYPE_USERS => 'Users',
			self::TYPE_EVALUATORS => 'Evaluators',
			self::TYPE_CLIENTS => 'Clients'
		];
	}

	public static function boot(){
		parent::boot();
		static::deleted(function (Role $role){
			$role->associations->each->delete();
			$role->permissions->each->delete();
		});
	}

    public function permissions(){
        return $this->morphMany(AccessRule::class, 'requestor');
    }

    public function routeNotificationForMail(){
        $emails = $this->users->pluck('email');
        return $emails;
    }

    public function associations()
    {
    	return $this->hasMany(RoleAssociation::class);
    }

}