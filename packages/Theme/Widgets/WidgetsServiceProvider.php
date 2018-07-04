<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 20/02/18
 * Time: 12:25 PM
 */

namespace Czone\Theme\Widgets;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Settings\Settings;
use Czone\Theme\Widgets\Models\Widget;
use Czone\Theme\Widgets\Policies\WidgetPolicy;
use Illuminate\Support\ServiceProvider;

class WidgetsServiceProvider extends ServiceProvider
{

    public function boot(){
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__ . '/views', 'widgets');
        $this->loadMigrationsFrom(__DIR__.'/migrations');

	    \Gate::policy(Widget::class, WidgetPolicy::class);

	    Permissions::register('widgets', WidgetsConstants::getPermissions());


    }

    public function register()
    {

    }
}