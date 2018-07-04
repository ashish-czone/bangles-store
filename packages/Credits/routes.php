<?php

Route::group(['middleware' => ['api', 'jwt.auth', 'web'], 'prefix' => 'api'], function(){

    \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Credits\Controllers\CreditLogsController::class, \Czone\Credits\Models\CreditLog::class);
    \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Credits\Controllers\CreditPlansController::class, \Czone\Credits\Models\CreditPlan::class);

    Route::post('/credits/create-order', ['uses' => \Czone\Credits\Controllers\CreditLogsController::class."@createOrder"]);

});