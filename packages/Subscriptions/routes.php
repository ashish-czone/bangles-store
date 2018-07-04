<?php

Route::group(['middleware' => ['api', 'jwt.auth', 'web'], 'prefix' => 'api'], function(){

    \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Subscriptions\Controllers\SubscriptionsController::class, \Czone\Subscriptions\Models\Subscription::class);
    \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Subscriptions\Controllers\SubscriptionPlansController::class, \Czone\Subscriptions\Models\SubscriptionPlan::class);

    Route::post('/subscriptions/create-order', ['uses' => \Czone\Subscriptions\Controllers\SubscriptionsController::class."@createOrder"]);

});