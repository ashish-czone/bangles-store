<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 6:23 PM
 */

namespace Czone\Core\Settings;



use Czone\Core\Notifications\NotificationsConstants;
use Czone\Core\Users\UsersConstants;

class SettingsConstants {

	const PERM_SETTINGS_APP = 'settings.app';
	const PERM_SETTINGS_MAIL = 'settings.mail';
	const PERM_SETTINGS_VIEW    =   'settings.view';

	public static function getPermissions()
	{
		return [
			self::PERM_SETTINGS_VIEW    =>  'View Settings',
			self::PERM_SETTINGS_APP    =>   'Manage App Settings',
			self::PERM_SETTINGS_MAIL    =>  'Manage Mail Settings',
			UsersConstants::PERM_USERS_CONFIGURE=> 'Manage User Settings',
			NotificationsConstants::PERM_NOTIFICATIONS_CONFIGURE =>  'Manage Notifications Settings'
		];
	}


}