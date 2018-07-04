<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 12:33 PM
 */

namespace Czone\Core\Roles;


class RolesConstants {

	const   PERM_ROLES_CREATE    =   'roles.create';
	const   PERM_ROLES_UPDATE    =   'roles.update';
	const   PERM_ROLES_DELETE    =   'roles.delete';
	const   PERM_ROLES_VIEW      =   'roles.view';

    const   PERM_ROLES_ASSIGN      =   'roles.assign';
	
	public static function getPermissions()
	{
		return [
			self::PERM_ROLES_ASSIGN => 'Assign Roles',
			self::PERM_ROLES_CREATE => 'Create new roles',
			self::PERM_ROLES_UPDATE => 'Edit roles',
			self::PERM_ROLES_DELETE => 'Delete roles',
			self::PERM_ROLES_VIEW   => 'View roles'
		];
	}
}