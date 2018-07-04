<?php
Route::group(['middleware' => ['web', 'area:customer']], function(){

	Route::get('/checkout/init', ['as'=>'checkout.init', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@init']);


	Route::group(['middleware'=>['area:customer',  'auth.admin:customer']], function(){

		Route::get('/checkout/onepage/{key}', ['as'   =>  'checkout.onepage', 'uses'  =>  \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@onePage']);

		Route::post('/checkout/onepage/{key}', ['as'   =>  'checkout.onepage.post', 'uses'  =>  \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@onePagePost']);

	/*	Route::get('/shipping-address/{key}', ['as' => 'checkout.step1', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@stepShippingAddress']);*/

		Route::post('/shipping-address/{key}', ['as' => 'checkout.step1.post', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@stepShippingAddressPost']);

		/***
		 * checkout.step2 is newly added
		 * checkout.step2 renamed as checkout.step3 this might
		 * create problem in old code which might not in use
		 */


		/*Route::get('/billing-address/{key}', ['as' => 'checkout.step2', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@stepBillingAddress']);*/

		Route::post('/billing-address/{key}', ['as' => 'checkout.step2.post', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@stepBillingAddressPost']);

		/***
		 * checkout.step2 renamed as checkout.step3 this might
		 * create problem in old code which might not in use
		 */


		/*Route::get('/payment-selection/{key}', ['as' => 'checkout.step3', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@stepPaymentMethod']);*/

		Route::post('/payment-selection/{key}', ['as' => 'checkout.step3.post', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@stepPaymentMethodPost']);



		Route::get('/checkout-success', ['as' => 'checkout.success', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@success']);

	});

});

Route::group(['middleware' => [
    \App\Http\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    // \Illuminate\Session\Middleware\AuthenticateSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
    'area:customer',
    'auth.admin:customer'
]], function(){
    Route::any('/checkout-return-url/{transaction}', ['as' => 'checkout.returnUrl', 'uses' => \Czone\ECommerce\Checkout\Controllers\CheckoutController::class.'@returnUrl']);
});

/*\DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::register('checkout.step2', function ($breadcrumbs, $key){
	$breadcrumbs->parent('checkout.step1', $key);
	$breadcrumbs->push('Payment Selection', route('checkout.step2', $key));
});

\DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::register('checkout.step1', function ($breadcrumbs, $key){
	$breadcrumbs->parent('checkout.init', $key);
	$breadcrumbs->push('Shipping Address', route('checkout.step1', $key));
});*/

/*\DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::register('checkout.init', function($breadcrumbs){
	$breadcrumbs->parent('cart');
	$breadcrumbs->push('Customer Information', route('checkout.init'));
});*/


\DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::register('checkout', function($breadcrumbs, $key){
	$breadcrumbs->push('Shipping Address (step-1)', route('checkout.step1', $key));
	$breadcrumbs->push('Payment (step-2)', route('checkout.step2', $key));
});