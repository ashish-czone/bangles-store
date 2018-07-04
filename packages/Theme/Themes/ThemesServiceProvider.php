<?php

namespace Czone\Theme\Themes;
use Czone\Theme\Themes\Widgets\CustomHtmlWidget;
use Czone\Theme\Themes\Widgets\GridWidget;
use Czone\Theme\Themes\Widgets\HorizontalGridsWidget;
use Czone\Theme\Widgets\WidgetsRegistry;
use Illuminate\Support\ServiceProvider;

class ThemesServiceProvider extends ServiceProvider
{

    public function boot(){
        config(['themes.customer_theme' => \Cache::get('themes.customer_theme', 'bs3')]);
        \Theme::set(config('themes.customer_theme'));
        $this->loadViewsFrom(__DIR__.'/views', 'themes');
        WidgetsRegistry::addWidget(app(CustomHtmlWidget::class));
	    WidgetsRegistry::addWidget(app(HorizontalGridsWidget::class));
        WidgetsRegistry::addWidget(app(GridWidget::class));

        //require_once themes_path('install.php');
        $migrations = themes_path(config('themes.customer_theme').'/migrations');
        $this->loadMigrationsFrom($migrations);
    }

    public function register(){

    }
}