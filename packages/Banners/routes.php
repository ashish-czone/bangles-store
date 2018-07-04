<?php
Route::group(['middleware' => ['api', 'jwt.auth', 'web'], 'prefix' => 'api'], function(){

   \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Banners\Controllers\BannersController::class);


});
Route::group(['middleware' => ['api', 'web'], 'prefix' => 'api'], function(){
    Route::get('/banners/display', \Czone\Banners\Controllers\BannersController::class.'@display');
});
