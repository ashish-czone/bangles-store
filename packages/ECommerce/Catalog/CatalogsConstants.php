<?php

namespace Czone\ECommerce\Catalog;

use Czone\Attributes\AttributesConstants;
use Czone\Core\Tags\TagsConstants;
use Czone\ProductImport\ProductImportConstants;

class CatalogsConstants {

	const PERM_PRODUCTS_CREATE           =   'products.create';
	const PERM_PRODUCTS_VIEW             =   'products.view';
	const PERM_PRODUCTS_UPDATE           =   'product.update';
	const PERM_PRODUCTS_DELETE           =   'product.delete';

	const PERM_PRODUCT_VARIANTS_CREATE   =   'product_variants.create';
	const PERM_PRODUCT_VARIANTS_UPDATE   =   'product_variants.update';
	const PERM_PRODUCT_VARIANTS_VIEW     =   'product_variants.view';
	const PERM_PRODUCT_VARIANTS_DELETE   =   'product_variants.delete';

	const PERM_PRODUCT_CATEGORIES_CREATE  =   'product_categories.create';
	const PERM_PRODUCT_CATEGORIES_UPDATE  =   'product_categories.update';
	const PERM_PRODUCT_CATEGORIES_VIEW    =   'product_categories.view';
	const PERM_PRODUCT_CATEGORIES_DELETE  =   'product_categories.delete';

	public static function getPermissions()
	{
		return [
			self::PERM_PRODUCTS_CREATE               =>  'Create new products',
			self::PERM_PRODUCTS_UPDATE               =>  'Edit products',
			self::PERM_PRODUCTS_DELETE               =>  'Delete products',
			self::PERM_PRODUCTS_VIEW                 =>  'View products',
			self::PERM_PRODUCT_VARIANTS_CREATE       =>  'Create new product variants',
			self::PERM_PRODUCT_VARIANTS_UPDATE       =>  'Edit product variants',
			self::PERM_PRODUCT_VARIANTS_DELETE       =>  'Delete product variants',
			self::PERM_PRODUCT_VARIANTS_VIEW         =>  'View product variants',
			self::PERM_PRODUCT_CATEGORIES_CREATE     =>  'Create new product categories',
			self::PERM_PRODUCT_CATEGORIES_UPDATE     =>  'Edit product categories',
			self::PERM_PRODUCT_CATEGORIES_DELETE     =>  'Delete product categories',
			self::PERM_PRODUCT_CATEGORIES_VIEW       =>  'View product categories'
		];
	}

}