<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 09/06/18
 * Time: 6:43 PM
 */
Route::group([], function(){
    Route::get('/payments/test', function (){
        return include('code/PHP_VPC_3Party_Order.php');
    });

    Route::post('/payments/post', function (){

        include('code/PHP_VPC_3Party_Order_DO.php');
        //Since the page above issues a location header, we should exit immediately to let it be processed
        exit();
    });

    Route::any('/payments/receipt', function (){
        return include('code/PHP_VPC_3Party_Order_DR.php');
    });

    Route::any('/payments/response', function (){
        return \Czone\AxisGateway\AxisGatewayHelper::receiveResponse();
    });
});