<?php
Route::group(['middleware' => ['web', 'area:customer']], function (){
    Route::get('/', ['as' => 'home', 'uses' => \Czone\ECommerce\Dashboard\Controllers\HomeController::class.'@index']);
	Route::get('/home', ['as' => 'site.home', 'uses' => \Czone\ECommerce\Dashboard\Controllers\HomeController::class.'@index']);

});

Route::group(['middleware' => ['web', 'area:admin', 'auth.admin:admin', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme')]], function(){
	Route::get('/admin', ['as'  =>  'admin.index', 'uses'   =>  \Czone\ECommerce\Dashboard\Controllers\AdminController::class.'@index']);
});