<?php

    Route::group(['middleware' => ['api', 'jwt.auth', 'web'], 'prefix' => 'api'], function(){

        \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Messages\Controllers\MessagesController::class, \Czone\Messages\Models\Message::class);

        \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Messages\Controllers\ThreadsController::class);
        
    });