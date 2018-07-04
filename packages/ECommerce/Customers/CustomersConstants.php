<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 11:58 AM
 */

namespace Czone\ECommerce\Customers;


class CustomersConstants {
	
	const   PERM_CUSTOMERS_LOGIN      =   'customers.login';
	const   PERM_CUSTOMERS_CREATE     =   'customers.create';
	const   PERM_CUSTOMERS_UPDATE     =   'customers.update';
	const   PERM_CUSTOMERS_DELETE     =   'customers.delete';
	const   PERM_CUSTOMERS_VIEW       =   'customers.view';
	
	public static function getPermissions()
	{
		return [
			self::PERM_CUSTOMERS_LOGIN   =>  'Customer Login',
			self::PERM_CUSTOMERS_CREATE  =>  'Create new customers',
			self::PERM_CUSTOMERS_UPDATE  =>  'Edit customers',
			self::PERM_CUSTOMERS_DELETE  =>  'Delete customers',
			self::PERM_CUSTOMERS_DELETE  =>  'View customers'
		];
	}
}