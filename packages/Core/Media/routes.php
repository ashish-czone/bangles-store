<?php
Route::group(['middleware' => ['web', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme'), 'auth.admin'], 'prefix' => '{guard}'], function() {

    Route::post('media/media/upload/{uploadable_type?}/{uploadable_id?}', function($prefix, $uploadable_type = null, $uploadable_id = null){

        \Gate::authorize('upload', array_merge([\Czone\Core\Media\Models\Media::class, \Czone\Core\Media\Models\Media::class, $uploadable_type, $uploadable_id]));
        return App::call(\Czone\Core\Media\Controllers\MediaController::class.'@upload', [$uploadable_type, $uploadable_id]);
    })->name('media.upload');

    Route::post('media/media/delete/{id}', function($prefix, $id){
        $media = \Czone\Core\Media\Models\Media::findOrFail($id);
        \Gate::authorize('delete', array_merge([\Czone\Core\Media\Models\Media::class, $media]));
        return App::call(\Czone\Core\Media\Controllers\MediaController::class.'@delete', [$media]);
    })->name('media.delete');
});