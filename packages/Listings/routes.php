<?php

    Route::group(['prefix' => 'api', 'middleware' => ['api', 'jwt.auth', 'web']], function(){
        \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Listings\Controllers\ListingsController::class);

        Route::get('listings/search', ['as' => 'listings.user.search', 'uses' => \Czone\Listings\Controllers\ListingsController::class.'@userSearch', 'middleware'  =>  'can:viewAll,'.\Czone\Listings\Models\Listing::class.','.\Czone\Listings\Models\Listing::class]);

    });