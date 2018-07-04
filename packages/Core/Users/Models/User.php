<?php

namespace Czone\Core\Users\Models;

use Czone\Core\Authorization\Interfaces\AuthorizesActionsInterface;


class User extends AbstractUser implements AuthorizesActionsInterface
{

    use \Czone\Core\Roles\Traits\HasRoles;

	protected $casts    =   [
		'is_super_admin'    =>  'boolean'
	];

    const ROLE_TYPE = 'users';

	public static $fulltextColumns = ['name', 'status'];
}