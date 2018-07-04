<?php

    Route::group(['middleware' => ['web', 'auth.admin:customer']], function(){
        Gate::policy(\Czone\Core\Watches\Models\Watch::class, \Czone\Core\Watches\Policies\WatchPolicy::class);

        Route::get('watches', ['as' => 'watches.index', 'uses' => \Czone\Core\Watches\Controllers\WatchesController::class.'@userIndex']);
        Route::post('watches/delete/{watchable_type}/{watchable_id}', ['as' => 'watches.delete', 'uses' => \Czone\Core\Watches\Controllers\WatchesController::class.'@userDelete']);
        Route::any('watches/save/{watchable_type}/{watchable_id}', ['as' => 'watches.add', 'uses' => \Czone\Core\Watches\Controllers\WatchesController::class.'@userSave']);
        Route::post('watches/delete', ['as' => 'watches.deleteMultiple', 'uses' => \Czone\Core\Watches\Controllers\WatchesController::class.'@deleteMultiple', 'middleware'  =>  'can:deleteMultiple,'.\Czone\Core\Watches\Models\Watch::class.','.\Czone\Core\Watches\Models\Watch::class]);

    });