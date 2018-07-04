<?php

/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 25/1/18
 * Time: 11:39 AM
 */

namespace Czone\Core\Currencies;

use Illuminate\Support\ServiceProvider;

class CurrenciesServiceProvider extends ServiceProvider {

	public function boot()
	{
		$this->loadRoutesFrom(__DIR__.'/routes.php');
	}

	public function register()
	{

	}
}