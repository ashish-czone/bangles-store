<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 4/6/18
 * Time: 5:30 PM
 */

namespace Czone\Core\Contact;


class ContactConstants {

	const PERM_CONTACTS_CONFIG  =   'contacts.config';

	public static function getPermissions()
	{
		return [
			self::PERM_CONTACTS_CONFIG  =>  'Contacts config'
		];
	}

}