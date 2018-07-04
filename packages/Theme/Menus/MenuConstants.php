<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 25/5/18
 * Time: 12:34 PM
 */

namespace Czone\Theme\Menus;


class MenuConstants {

	const PERM_CREATE_MENU      =   'menus.create';
	const PERM_CREATE_UPDATE    =   'menus.update';
	const PERM_CREATE_VIEW      =   'menus.view';
	const PERM_CREATE_DELETE    =   'menus.delete';

	public static function getPermissions()
	{
		return [
			self::PERM_CREATE_MENU  =>  'Create new menu',
			self::PERM_CREATE_UPDATE=>  'Edit menu',
			self::PERM_CREATE_DELETE=>  'Delete menu',
			self::PERM_CREATE_VIEW  =>  'View menu'
		];
	}

}