<?php


Route::group(['prefix' => 'api/attributes'], function (){

	Route::get('/', ['uses' => \Czone\Attributes\Controllers\Api\AttributesController::class.'@all']);

});