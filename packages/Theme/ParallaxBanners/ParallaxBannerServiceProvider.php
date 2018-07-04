<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 18/6/18
 * Time: 10:52 AM
 */

namespace Czone\Theme\ParallaxBanners;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Theme\ParallaxBanners\Models\ParallaxBanner;
use Czone\Theme\ParallaxBanners\Policies\ParallaxBannerPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class ParallaxBannerServiceProvider extends ServiceProvider {

	public function boot()
	{
		$this->loadMigrationsFrom(__DIR__.'/migrations');
		$this->loadViewsFrom(__DIR__.'/views', 'parallax_banners');

		\Gate::policy(ParallaxBanner::class, ParallaxBannerPolicy::class);

		Permissions::register('Parallax banners', ParallaxBannerConstants::getPermissions());

		Relation::morphMap([
			ParallaxBanner::class
		]);
	}

}