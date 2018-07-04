<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 2:16 PM
 */

namespace Czone\Core\Masters;


use Czone\Theme\Menus\Menus;
use Illuminate\Support\ServiceProvider;

class MastersServiceProvider extends ServiceProvider {

	public function boot()
	{
		$this->loadViewsFrom(__DIR__.'/views', 'masters');

		Menus::addMenuSegment('8', 'masters::menu');
	}

}