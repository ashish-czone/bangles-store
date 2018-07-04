<?php

namespace Czone\Core\Users;

class UsersConstants
{

    const PERM_USERS_CONFIGURE = 'users.configure';

    const PERM_USERS_CREATE = 'users.create';

	const PERM_USERS_UPDATE  =   'users.update';
	const PERM_USERS_DELETE  =   'users.delete';
	const PERM_USERS_VIEW    =   'users.view';

	public static function getPermissions()
	{
		return [
			self::PERM_USERS_CREATE  =>  'Create new users',
			self::PERM_USERS_UPDATE  =>  'Edit users',
			self::PERM_USERS_DELETE  =>  'Delete users',
			self::PERM_USERS_VIEW    =>  'View users'
		];
	}

}