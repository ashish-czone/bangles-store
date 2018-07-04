<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 11:58 AM
 */

namespace DummyNamespace;


class DummyConstantsClass {
	
	const   PERM_DUMMYTABLENAME_LOGIN      =   'DummyTableName.login';
	const   PERM_DUMMYTABLENAME_CREATE     =   'DummyTableName.create';
	const   PERM_DUMMYTABLENAME_UPDATE     =   'DummyTableName.update';
	const   PERM_DUMMYTABLENAME_DELETE     =   'DummyTableName.delete';
	const   PERM_DUMMYTABLENAME_VIEW       =   'DummyTableName.view';
	
	public static function getPermissions()
	{
		return [
			self::PERM_DUMMYTABLENAME_LOGIN   =>  'DummyClassName Login',
			self::PERM_DUMMYTABLENAME_CREATE  =>  'Create new DummyTableName',
			self::PERM_DUMMYTABLENAME_UPDATE  =>  'Edit DummyTableName',
			self::PERM_DUMMYTABLENAME_DELETE  =>  'Delete DummyTableName',
			self::PERM_DUMMYTABLENAME_DELETE  =>  'View DummyTableName'
		];
	}
}