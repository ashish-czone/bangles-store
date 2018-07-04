<?php
Route::group(['middleware' => 'web'], function (){
    Route::get('/', ['as' => 'home', 'uses' => \Czone\Dashboard\Controllers\HomeController::class.'@index']);
	Route::get('/home', ['as' => 'site.home', 'uses' => \Czone\Dashboard\Controllers\HomeController::class.'@index']);


});