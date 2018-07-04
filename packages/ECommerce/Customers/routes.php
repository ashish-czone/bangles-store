<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 17/03/18
 * Time: 11:34 AM
 */

Route::group(['middleware'=>['web', 'auth.admin:customer'], "prefix" => 'customer'], function() {

    // \Czone\Core\Api\Utils::addCrudRoutes(\Czone\ECommerce\Customers\Controllers\UsersController::class, \Czone\ECommerce\Customers\Models\User::class);

    Route::get('/account', ['as' => 'customer.edit', 'uses' => \Czone\ECommerce\Customers\Controllers\CustomersController::class.'@userEdit']);
    Route::post('/update', ['as' => 'customer.update', 'uses' => \Czone\ECommerce\Customers\Controllers\CustomersController::class.'@userUpdate']);

	Route::get('/addresses', ['as' => 'customers.addresses', 'uses' => \Czone\ECommerce\Customers\Controllers\CustomersController::class.'@addresses']);

	Route::post('/addresses', ['as' => 'customers.post.addresses', 'uses' => \Czone\ECommerce\Customers\Controllers\CustomersController::class.'@manageAddresses']);

	Route::any('/addresses/delete/{address_id}', ['as' => 'customers.deleteAddress', 'uses' => \Czone\ECommerce\Customers\Controllers\CustomersController::class.'@deleteAddress']);

});


Route::group(['middleware'=>['web', 'area:customer']], function () {

    Route::group(['prefix' => 'customer'], function(){
        Route::get('login', ['as' => 'customer.login', 'uses' => \Czone\ECommerce\Customers\Controllers\LoginController::class.'@showLoginForm']);
        Route::post('login', ['as' => 'customer.postLogin', 'uses' => \Czone\ECommerce\Customers\Controllers\LoginController::class.'@login']);

        Route::get('register', ['as' => 'customer.register', 'uses' => \Czone\ECommerce\Customers\Controllers\RegisterController::class.'@showForm']);
        Route::post('register', ['as' => 'customer.postRegister', 'uses' => \Czone\ECommerce\Customers\Controllers\RegisterController::class.'@register']);

        Route::get('activate/{token}', ['uses' => \Czone\ECommerce\Customers\Controllers\EmailValidationController::class.'@activate', 'as' => 'customer.selfActivate']);

        Route::get('forgot-password', ['as' => 'customer.forgotPasswordForm', 'uses' => \Czone\ECommerce\Customers\Controllers\ForgotPasswordController::class.'@showForgotPasswordForm']);
        Route::post('forgot-password', ['as' => 'customer.forgotPassword', 'uses' => \Czone\ECommerce\Customers\Controllers\ForgotPasswordController::class.'@forgotPassword']);

        Route::get('reset-password/{code}', ['uses' => \Czone\ECommerce\Customers\Controllers\ForgotPasswordController::class.'@showResetPasswordForm', 'as' => 'customer.showResetPasswordFrom']);

        Route::post('reset-password/{code}', ['uses' => \Czone\ECommerce\Customers\Controllers\ForgotPasswordController::class.'@resetPassword', 'as' => 'customer.postResetPassword']);

        Route::get('logout', ['as' => 'customer.logout', 'uses' => \Czone\ECommerce\Customers\Controllers\LoginController::class.'@logout']);

        Route::get('registration-success', ['as' => 'customer.registrationSuccess', 'uses' => \Czone\ECommerce\Customers\Controllers\RegisterController::class.'@registrationSuccess']);

    });

});