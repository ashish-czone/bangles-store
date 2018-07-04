<?php

namespace Czone\Sales;

class SalesConstants
{
	const PERM_ORDERS_CREATE         =       'orders.create';
	const PERM_ORDERS_UPDATE         =       'orders.udpate';
	const PERM_ORDERS_DELETE         =       'orders.delete';
	const PERM_ORDERS_VIEW           =       'orders.view';

	const PERM_PAYMENT_METHODS_CREATE         =       'payment_methods.create';
	const PERM_PAYMENT_METHODS_UPDATE         =       'payment_methods.update';
	const PERM_PAYMENT_METHODS_DELETE         =       'payment_methods.delete';
	const PERM_PAYMENT_METHODS_VIEW           =       'payment_methods.view';

	const PERM_PAYMENT_GATEWAY_SETTINGS = 'payment_gateways.config';

	public static function getPermissions()
	{
		return [

			self::PERM_ORDERS_CREATE    =>  'Create new orders',
			self::PERM_ORDERS_UPDATE    =>  'Edit orders',
			self::PERM_ORDERS_DELETE    =>  'Delete orders',
			self::PERM_ORDERS_VIEW      =>  'View orders',

			self::PERM_PAYMENT_METHODS_CREATE       =>  'Create new payment methods',
			self::PERM_PAYMENT_METHODS_UPDATE       =>  'Edit payment methods',
			self::PERM_PAYMENT_METHODS_DELETE       =>  'Delete payment methods',
			self::PERM_PAYMENT_METHODS_VIEW         =>  'View payment methods',
			self::PERM_PAYMENT_GATEWAY_SETTINGS     =>  'Manage Payment Gateway Settings'
		];
	}
}