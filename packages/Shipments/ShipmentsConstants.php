<?php

namespace Czone\Shipments;

class ShipmentsConstants
{
	const   PERM_SHIPMENTS_CREATE    =   'shipments.create';
	const   PERM_SHIPMENTS_UPDATE    =   'shipments.update';
	const   PERM_SHIPMENTS_DELETE    =   'shipments.delete';
	const   PERM_SHIPMENTS_VIEW      =   'shipments.view';

	public static function getPermissions()
	{
		return [
			self::PERM_SHIPMENTS_CREATE  =>   'Create new shipment',
			self::PERM_SHIPMENTS_UPDATE  =>   'Edit update',
			self::PERM_SHIPMENTS_DELETE  =>   'Delete delete',
			self::PERM_SHIPMENTS_VIEW    =>   'View shipment',
		];
	}
}