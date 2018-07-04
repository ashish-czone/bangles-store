<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 20/2/18
 * Time: 4:09 PM
 */

namespace Czone\Theme\Banners;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Theme\Banners\Models\ThemeBanner;
use Czone\Theme\Banners\Policies\ThemeBannerPolicy;
use Czone\Theme\Banners\Widgets\ThemeBannerWidget;
use Czone\Theme\ParallaxBanners\Widgets\ParallaxBannerWidget;
use Czone\Theme\Widgets\WidgetsRegistry;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class BannersServiceProvider extends ServiceProvider {

	public function boot()
	{
		\Gate::policy(ThemeBanner::class, ThemeBannerPolicy::class);
		$this->loadRoutesFrom(__DIR__.'/routes.php');
		$this->loadViewsFrom(__DIR__.'/views', 'theme_banners');
		$this->loadMigrationsFrom(__DIR__.'/migrations');

		WidgetsRegistry::addWidget(app(ThemeBannerWidget::class));
		Permissions::register('theme_banners', BannersConstants::getPermissions());

		Relation::morphMap([
			ThemeBanner::class
		]);

		WidgetsRegistry::addWidget(app(ParallaxBannerWidget::class));
	}

	public function register()
	{
		
	}
}