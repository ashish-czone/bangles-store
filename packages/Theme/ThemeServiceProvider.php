<?php

namespace Czone\Theme;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Settings\Settings;
use Czone\ProductImport\ProductImportServiceProvider;
use Czone\Theme\Testimonials\TestimonialsServiceProvider;
use Czone\Theme\Banners\BannersServiceProvider;
use Czone\Theme\Menus\Menus;
use Czone\Theme\Menus\MenusServiceProvider;
use Czone\Theme\ParallaxBanners\ParallaxBannerServiceProvider;
use Czone\Theme\Themes\ThemesServiceProvider;
use Czone\Theme\Widgets\WidgetsServiceProvider;
use Illuminate\Support\ServiceProvider;

class ThemeServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/views', 'theme');

        $this->app->register(WidgetsServiceProvider::class);
        $this->app->register(BannersServiceProvider::class);
        $this->app->register(ThemesServiceProvider::class);
	    $this->app->register(MenusServiceProvider::class);
	    $this->app->register(ParallaxBannerServiceProvider::class);
	    $this->app->register(TestimonialsServiceProvider::class);


	    if((file_exists(resource_path().'/views/bs3/Bs3ServiceProvider.php')))
	    {
	    	include resource_path().'/views/bs3/Bs3ServiceProvider.php';
		    $this->app->register(\Bs3ServiceProvider::class);
	    }

        Permissions::register('theme', ThemeConstants::getPermissions());
        //Settings::addSegment('Theme Settings', 'theme::elements.theme_settings');
    }

    public function register()
    {
    	Menus::addMenuSegment(10, 'theme::elements.menu');
    }
}