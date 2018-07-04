<?php

Route::group(['middleware' => ['web',  'auth.admin:customer']], function(){

    Route::model('order_id', \Czone\Sales\Models\Order::class);
	Route::model('order', \Czone\Sales\Models\Order::class);
    // SAVE
    Route::post('/payments/make-payment/{order_id}', ['uses' => \Czone\Sales\Controllers\PaymentsController::class."@makePayment"]);
    Route::get('/payments/success', ['uses' => \Czone\Sales\Controllers\PaymentsController::class."@success"]);
    Route::get('/payments/failure', ['uses' => \Czone\Sales\Controllers\PaymentsController::class."@failure"]);

	Route::get('/orders', ['as' => 'orders.index', 'uses' => \Czone\Sales\Controllers\OrdersController::class.'@userIndex']);
	Route::get('/orders/{order}', ['as' => 'orders.view', 'uses' => \Czone\Sales\Controllers\OrdersController::class.'@userView']);

    Route::get('/orders/invoice/{order}', ['as' => 'orders.invoice', 'uses' => \Czone\Sales\Controllers\OrdersController::class.'@downloadInvoice']);

	Route::get('/orders/{order}/update-status', ['as' =>  'order.updateStatus', 'uses'   =>  \Czone\Sales\Controllers\OrdersController::class.'@updateOrderStatus']);

	/*Route::post('/orders/{order}/update-payment-fulfillment', ['as' => 'orders.update.paymentNfulfillment', 'uses' => \Czone\Sales\Controllers\OrdersController::class.'@updatePaymentNFulfillment']);*/
});