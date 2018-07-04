<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 09/06/18
 * Time: 6:43 PM
 */
Route::group(['prefix' => 'payments/paytm'], function(){
    Route::get('test', function (){
        return include('code/TxnTest.php');
    });

    Route::post('post', function (){

        include('code/pgRedirect.php');
        //Since the page above issues a location header, we should exit immediately to let it be processed
        exit();
    });


    Route::any('callback', function (){
        return include('code/pgResponse.php');
    });

    Route::any('response', function (){
        return \Czone\PaytmGateway\PaytmGatewayHelper::receiveResponse();
    });
});