<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 12:40 PM
 */

namespace Czone\Core\Tags;


class TagsConstants {

	const PERM_TAGS_CREATE   =   'tags.create';
	const PERM_TAGS_UPDATE   =   'tags.update';
	const PERM_TAGS_DELETE   =   'tags.delete';
	const PERM_TAGS_VIEW     =   'tags.view';

	public static function getPermissions()
	{
		return [
			self::PERM_TAGS_CREATE   =>  'Create new tag',
			self::PERM_TAGS_UPDATE   =>  'Edit tag',
			self::PERM_TAGS_DELETE   =>  'Delete tag',
			self::PERM_TAGS_VIEW     =>  'View tag'
		];
	}

}