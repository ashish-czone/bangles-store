<?php

Route::group(['middleware'=>['web', 'jwt.auth'], "prefix" => 'api'], function() {

	 \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Core\Currencies\Controllers\CurrenciesController::class);

});