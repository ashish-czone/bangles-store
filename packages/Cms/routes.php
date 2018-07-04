<?php

Route::group(['middleware' => 'web'], function(){
    Route::bind('page', function($value) {
        return \Czone\Cms\Models\Page::where('slug', $value)->where('status', \Czone\Cms\Models\Page::STATUS_PUBLISHED)->firstOrFail();
    });
   //Route::get('pages/{page}', ['as' => 'pages.view', 'uses' => \Czone\Cms\Controllers\PagesController::class.'@display']);

	Route::group(['middleware' => ['auth.admin:admin', 'area:admin'], 'prefix' => 'admin/cms'], function(){

		Route::get('/files/index', ['as' => 'files.index', 'uses' => \Czone\Cms\Controllers\FilesController::class.'@index']);

		Route::get('/files/edit', ['as' => 'files.edit', 'uses' => \Czone\Cms\Controllers\FilesController::class.'@edit']);

		Route::any('/files/save', ['as' => 'files.save', 'uses' => \Czone\Cms\Controllers\FilesController::class.'@save']);
	});

});
