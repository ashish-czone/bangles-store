<?php

Route::group(['prefix' => 'api', 'middleware' => ['api', 'jwt.auth', 'web']], function(){
    \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Core\Notifications\Controllers\NotificationsController::class);
});