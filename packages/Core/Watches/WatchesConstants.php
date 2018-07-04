<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 1:06 PM
 */

namespace Czone\Core\Watches;


class WatchesConstants {

	const   PERM_WATCHES_CREATE   =   'watches.create';
	const   PERM_WATCHES_UPDATE   =   'watches.update';
	const   PERM_WATCHES_DELETE   =   'watches.delete';
	const   PERM_WATCHES_VIEW     =   'watches.view';

	public static function getPermissions()
	{
		return [
			self::PERM_WATCHES_CREATE   =>  'Create new watches',
			self::PERM_WATCHES_UPDATE   =>  'Edit watches',
			self::PERM_WATCHES_DELETE   =>  'Delete watches',
			self::PERM_WATCHES_VIEW     =>  'View watches'
		];
	}
}