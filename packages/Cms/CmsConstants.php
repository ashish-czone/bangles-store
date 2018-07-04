<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 5:27 PM
 */

namespace Czone\Cms;


class CmsConstants {

	const PERM_PAGES_CREATE      =   'pages.create';
	const PERM_PAGES_UPDATE      =   'pages.update';
	const PERM_PAGES_DELETE      =   'pages.delete';
	const PERM_PAGES_VIEW        =   'pages.view';

	const PERM_FILES_EDIT        =   'files.edit';

	const PERM_CONTENT_TYPES_CREATE = 'content_types.create';
	const PERM_CONTENT_TYPES_UPDATE = 'content_types.update';
	const PERM_CONTENT_TYPES_DELETE = 'content_types.delete';
	const PERM_CONTENT_TYPES_VIEW   = 'content_types.view';

	const PERM_CONTENTS_CREATE = 'contents.create';
	const PERM_CONTENTS_UPDATE = 'contents.update';
	const PERM_CONTENTS_DELETE = 'contents.delete';
	const PERM_CONTENTS_VIEW   = 'contents.view';


	public static function getPermissions()
	{
		return [
			self::PERM_PAGES_CREATE   =>  'Create new pages',
			self::PERM_PAGES_UPDATE   =>  'Edit pages',
			self::PERM_PAGES_DELETE   =>  'Delete pages',
			self::PERM_PAGES_VIEW     =>  'View pages',

			self::PERM_CONTENT_TYPES_CREATE => 'Create new content type',
			self::PERM_CONTENT_TYPES_UPDATE => 'Edit content type',
			self::PERM_CONTENT_TYPES_DELETE => 'Delete content type',
			self::PERM_CONTENT_TYPES_VIEW   => 'View content type',

			self::PERM_CONTENTS_CREATE      =>  'Create new content',
			self::PERM_CONTENTS_UPDATE      =>  'Edit content',
			self::PERM_CONTENTS_DELETE      =>  'Delete content',
			self::PERM_CONTENTS_VIEW        =>  'view content'
		];
	}
}