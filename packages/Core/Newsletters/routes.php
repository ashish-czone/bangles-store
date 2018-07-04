<?php
Route::group(['middleware' => 'web'], function (){
    Route::post('newsletters/subscribe', ['as' => 'newsletters.subscribe', 'uses' => \Czone\Core\Newsletters\Controllers\NewslettersController::class.'@subscribe']);

    Route::get('newsletters/send', ['as' => 'newsletters.sendForm', 'uses' => \Czone\Core\Newsletters\Controllers\NewslettersController::class.'@sendForm']);

    Route::post('newsletters/send', ['as' => 'newsletters.send', 'uses' => \Czone\Core\Newsletters\Controllers\NewslettersController::class.'@send']);
});