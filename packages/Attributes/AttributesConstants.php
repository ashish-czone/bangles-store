<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 2:10 PM
 */

namespace Czone\Attributes;


class AttributesConstants {

	const PERM_ATTRIBUTES_CREATE =   'attributes.create';
	const PERM_ATTRIBUTES_UPDATE =   'attributes.update';
	const PERM_ATTRIBUTES_DELETE =   'attributes.delete';
	const PERM_ATTRIBUTES_VIEW   =   'attributes.view';

	public static function getPermissions()
	{
		return [
			self::PERM_ATTRIBUTES_CREATE =>  'Create new attributes',
			self::PERM_ATTRIBUTES_UPDATE =>  'Edit attributes',
			self::PERM_ATTRIBUTES_DELETE =>  'Delete attributes',
			self::PERM_ATTRIBUTES_VIEW   =>  'View attributes'
		];
	}

}