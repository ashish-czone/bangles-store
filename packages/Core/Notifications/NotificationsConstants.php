<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 6:48 PM
 */

namespace Czone\Core\Notifications;


class NotificationsConstants {

	const PERM_NOTIFICATIONS_CREATE  =   'notifications.create';
	const PERM_NOTIFICATIONS_UPDATE  =   'notifications.update';
	const PERM_NOTIFICATIONS_DELETE  =   'notifications.delete';
	const PERM_NOTIFICATIONS_VIEW  =   'notifications.view';
	const PERM_NOTIFICATIONS_CONFIGURE  =   'notifications.config';

	const PERM_NOTIFICATION_TEMPLATES_CREATE  =  'notification_templates.create' ;
	const PERM_NOTIFICATION_TEMPLATES_UPDATE  =  'notification_templates.update';
	const PERM_NOTIFICATION_TEMPLATES_DELETE  =  'notification_templates.delete';
	const PERM_NOTIFICATION_TEMPLATES_VIEW  =  'notification_templates.view';

	public static function getPermissions()
	{
		return  [
			self::PERM_NOTIFICATIONS_CONFIGURE=> 'Configure notification',
			self::PERM_NOTIFICATIONS_CREATE  =>  'Create new notifications',
			self::PERM_NOTIFICATIONS_UPDATE  =>  'Edit notifications',
			self::PERM_NOTIFICATIONS_DELETE  =>  'Delete notifications',
			self::PERM_NOTIFICATIONS_VIEW    =>  'View notifications',
			self::PERM_NOTIFICATION_TEMPLATES_CREATE    =>  'Create new notification template',
			self::PERM_NOTIFICATION_TEMPLATES_UPDATE    =>  'Edit notification template',
			self::PERM_NOTIFICATION_TEMPLATES_DELETE    =>  'Delete notification template',
			self::PERM_NOTIFICATION_TEMPLATES_VIEW      =>  'View notification template'
		];
	}
}