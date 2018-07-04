<?php

Route::group(['middleware' => ['web', 'area:customer']], function(){
    Route::get('/checkout/cart', ['as' => 'cart.checkout', 'uses' => \Czone\ECommerce\Cart\Controllers\CartController::class.'@view']);

    Route::post('/cart/add', ['as' => 'cart.add', 'uses' => \Czone\ECommerce\Cart\Controllers\CartController::class.'@save']);

	Route::get('/cart/remove/{cartItem}', ['as' => 'cart.remove', 'uses' => \Czone\ECommerce\Cart\Controllers\CartController::class.'@removeItem']);

	Route::post('/cart/update', ['as' => 'cart.update', 'uses' => \Czone\ECommerce\Cart\Controllers\CartController::class.'@update']);
});

\DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::register('cart', function($breadcrumbs){
		$breadcrumbs->push('Cart', route('cart.checkout'));
});