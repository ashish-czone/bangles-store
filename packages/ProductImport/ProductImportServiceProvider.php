<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 28/3/18
 * Time: 1:14 PM
 */

namespace Czone\ProductImport;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Theme\Menus\Menus;
use Illuminate\Support\ServiceProvider;

class ProductImportServiceProvider extends ServiceProvider {

	public function boot()
	{
		$this->loadRoutesFrom(__DIR__.'/routes.php');

		Menus::addMenuSegment(2, 'product_import::menu');

		\Gate::define(ProductImportConstants::PERM_PRODUCTS_IMPORT, function ($user){
			return $user->hasPermission(ProductImportConstants::PERM_PRODUCTS_IMPORT);
		});

		$this->loadViewsFrom(__DIR__.'/views', 'product_import');

		Permissions::register('product i    mport', ProductImportConstants::getPermissions());
	}

	public function register()
	{

	}
}