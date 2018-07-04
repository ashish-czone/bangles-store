<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 11:26 AM
 */

namespace Czone\Tax;


class TaxesConstants {

	const PERM_TAX_CLASSES_CREATE     =   'tax_classes.create';
	const PERM_TAX_CLASSES_UPDATE     =   'tax_classes.update';
	const PERM_TAX_CLASSES_DELETE     =   'tax_classes.delete';
	const PERM_TAX_CLASSES_VIEW       =   'tax_classes.view';

	const PERM_TAX_RULES_CREATE     =   'tax_rules.create';
	const PERM_TAX_RULES_UPDATE     =   'tax_rules.update';
	const PERM_TAX_RULES_DELETE     =   'tax_rules.delete';
	const PERM_TAX_RULES_VIEW       =   'tax_rules.view';

	public static function getPermissions()
	{
		return [
			self::PERM_TAX_CLASSES_CREATE   =>  'Create new tax class',
			self::PERM_TAX_CLASSES_UPDATE   =>  'Edit tax class',
			self::PERM_TAX_CLASSES_DELETE   =>  'Delete tax class',
			self::PERM_TAX_CLASSES_VIEW     =>  'View tax class',

			self::PERM_TAX_RULES_CREATE      =>  'Create new tax rule',
			self::PERM_TAX_RULES_UPDATE      =>  'Edit tax rule',
			self::PERM_TAX_RULES_DELETE      =>  'Delete tax rule',
			self::PERM_TAX_RULES_VIEW        =>  'View tax rule'
		];
	}

}