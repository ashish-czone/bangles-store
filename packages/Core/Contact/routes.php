<?php

	Route::group(['middleware'=> ['web', 'area:customer']], function(){

		Route::get('/contact-us', ['as' =>  'contactUsForm.view', 'uses'    =>  \Czone\Core\Contact\Controllers\ContactController::class.'@contactUsForm']);

		Route::post('/contact-us', ['as'    => 'contactUsForm.post', 'uses'   => \Czone\Core\Contact\Controllers\ContactController::class.'@save']);

		Route::get('/thank-you', ['as' => 'contactUs.thank_you', 'uses' => \Czone\Core\Contact\Controllers\ContactController::class.'@thank_you']);


	});