<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 12:47 PM
 */

namespace Czone\Core\Tasks;


class TasksConstants {
	const   PERM_TASKS_CREATE    =   'tasks.create';
	const   PERM_TASKS_UPDATE    =   'tasks.update';
	const   PERM_TASKS_DELETE    =   'tasks.delete';
	const   PERM_TASKS_VIEW    =   'tasks.view';
	
	public static function getPermissions()
	{
		return [
			self::PERM_TASKS_CREATE   =>  'Create new tasks',
			self::PERM_TASKS_UPDATE   =>  'Edit tasks',
			self::PERM_TASKS_DELETE   =>  'Delete tasks',
			self::PERM_TASKS_VIEW   =>  'View tasks'
		];
	}
}