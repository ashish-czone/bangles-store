<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 7/4/18
 * Time: 2:17 PM
 */

namespace Czone\ProductImport;


class ProductImportConstants {

	const   PERM_PRODUCTS_IMPORT    =   'products.import';

	public static function getPermissions()
	{
		return [
			self::PERM_PRODUCTS_IMPORT  =>   'Products Import'
		];
	}

}