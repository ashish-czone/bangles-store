<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 7/4/18
 * Time: 2:44 PM
 */
Route::group(['middleware' => ['web', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme'), 'auth.admin:admin'], 'prefix' => 'admin'], function() {

	Route::get('product_import/import/index', ['uses' => \Czone\ProductImport\Controllers\ImportController::class.'@index', 'middleware' => 'can:products.import']);

	Route::any('product_import/import/import', ['uses' => \Czone\ProductImport\Controllers\ImportController::class.'@import', 'middleware' => 'can:products.import']);
});