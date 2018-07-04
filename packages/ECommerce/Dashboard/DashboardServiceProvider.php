<?php

namespace Czone\ECommerce\Dashboard;

use Czone\Theme\Menus\Menus;
use DaveJamesMiller\Breadcrumbs\BreadcrumbsManager;

class DashboardServiceProvider extends \Illuminate\Support\ServiceProvider
{

    public function boot(BreadcrumbsManager $breadcrumbsManager)
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'dashboard');
        // Home
        $breadcrumbsManager->register('home', function ($breadcrumbs) {
            $breadcrumbs->push('Home', route('home'));

        });

	    Menus::addMenuSegment(0, 'dashboard::admin.menu');

    }

    public function register()
    {

    }

}