<?php

namespace Czone\Theme\Menus;

use Czone\Theme\Menus\Models\Menu;
use Czone\Theme\Menus\Models\MenuItem;
use Czone\Theme\Menus\Policies\MenuItemPolicy;
use Czone\Theme\Menus\Policies\MenuPolicy;
use Czone\Theme\Menus\Widgets\MenuWidget;
use Czone\Theme\Widgets\WidgetsRegistry;
use Illuminate\Support\ServiceProvider;

class MenusServiceProvider extends ServiceProvider {

	public function boot()
	{
		$this->loadMigrationsFrom(__DIR__.'/migrations');
		$this->loadViewsFrom(__DIR__.'/views', 'menus');
		$this->loadRoutesFrom(__DIR__.'/routes.php');

		\Gate::policy(Menu::class, MenuPolicy::class);
		\Gate::policy(MenuItem::class, MenuItemPolicy::class);

		WidgetsRegistry::addWidget(app(MenuWidget::class));
	}
}