<?php

Route::group(['middleware' => ['api', 'jwt.auth'], 'prefix' => 'api/'], function(){

    Route::post('device', ['as' =>  'devices.save', 'uses'  =>  \Czone\Core\Devices\Controllers\DeviceController::class.'@save', 'middleware'   =>  'can:add,'.\Czone\Core\Devices\Models\Device::class]);

});