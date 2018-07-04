<?php

Route::group(['middleware' => ['web', 'auth.admin:admin', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme')], 'prefix' => 'admin'], function(){

	//\Gate::allows(\Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_VIEW);

	Route::get('/settings/settings/config', ['as' => 'settings.config', 'uses' => \Czone\Core\Settings\Controllers\SettingsController::class.'@config'])->middleware('can:checkPermission,'.\Czone\Core\Settings\Models\Setting::class.',permission\\'.\Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_VIEW);

	Route::post('/settings/settings/config/update', ['as' => 'settings.config.update', 'uses' => \Czone\Core\Settings\Controllers\SettingsController::class.'@update'] )->middleware('can:checkPermission,'.\Czone\Core\Settings\Models\Setting::class.',permission\\'.\Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_VIEW);

	Route::get('/settings/app_settings/config', ['as' => 'settings.app.config', 'uses' => \Czone\Core\Settings\Controllers\AppSettingsController::class.'@config'])->middleware('can:checkPermission,'.\Czone\Core\Settings\Models\Setting::class.',permission\\'.\Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_APP);

	Route::post('/settings/app_settings/config/update', ['as' => 'settings.app.update', 'uses' => \Czone\Core\Settings\Controllers\AppSettingsController::class.'@update'])->middleware('can:checkPermission,'.\Czone\Core\Settings\Models\Setting::class.',permission\\'.\Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_APP);

	Route::get('/settings/mail_settings/config', ['as' => 'settings.mail.config', 'uses' => \Czone\Core\Settings\Controllers\MailSettingsController::class.'@config'])->middleware('can:checkPermission,'.\Czone\Core\Settings\Models\Setting::class.',permission\\'.\Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_MAIL);

	Route::post('/settings/mail_settings/config/update', ['as' => 'settings.mail.update', 'uses' => \Czone\Core\Settings\Controllers\MailSettingsController::class.'@update'])->middleware('can:checkPermission,'.\Czone\Core\Settings\Models\Setting::class.',permission\\'.\Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_MAIL);

});