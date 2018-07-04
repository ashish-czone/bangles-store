<?php

namespace Czone\Core\Settings;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Settings\Models\Setting;
use Czone\Core\Settings\Policies\SettingPolicy;
use Czone\Theme\Menus\Menus;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{

    public function boot(){
	    \Gate::policy(Setting::class, SettingPolicy::class);

	    \Gate::define(SettingsConstants::PERM_SETTINGS_VIEW, function ($user){
		    return $user->hasPermission(SettingsConstants::PERM_SETTINGS_VIEW);
	    });
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->loadViewsFrom(__DIR__.'/views', 'settings');

        // Fetch your config from the database table / cache as an array
       config(\Cache::get('settings'));

	    Menus::addMenuSegment(11, 'settings::settings.menu');

	    Permissions::register('settings', SettingsConstants::getPermissions());

	    /*Settings::addSegment('Config', [
		    [
			    'title' =>  'Config',
			    'url'   =>  route('settings.config'),
			    'permissionAlias'    => \Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_VIEW
		    ]
	    ]);*/

	    Settings::addSegment('appSettings', [Settings::makeParams('App Settings', url('/admin/settings/app_settings/config'), 'admin/settings/app_settings/*', SettingsConstants::PERM_SETTINGS_APP)]);
	    Settings::addSegment('appSettings', [Settings::makeParams('Mail Settings', url('/admin/settings/mail_settings/config'), 'admin/settings/mail_settings/*', SettingsConstants::PERM_SETTINGS_MAIL)]);

    }

    public function register()
    {

    }
}