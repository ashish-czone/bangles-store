<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 17/03/18
 * Time: 11:34 AM
 */

Route::group(['middleware'=>['web', 'auth.admin:DummyVariableName'], "prefix" => 'DummyVariableName'], function() {

    // \Czone\Core\Api\Utils::addCrudRoutes(\DummyNamespace\Controllers\UsersController::class, \DummyNamespace\Models\User::class);

    Route::get('/account', ['as' => 'DummyUserType.edit', 'uses' => \DummyNamespace\Controllers\DummyControllerClass::class.'@userEdit']);
    Route::post('/update', ['as' => 'DummyUserType.update', 'uses' => \DummyNamespace\Controllers\DummyControllerClass::class.'@userUpdate']);

});


Route::group(['middleware'=>['web']], function () {

    Route::group(['prefix' => 'DummyVariableName'], function(){
        Route::get('login', ['as' => 'DummyUserType.login', 'uses' => \DummyNamespace\Controllers\LoginController::class.'@showLoginForm']);
        Route::post('login', ['as' => 'DummyUserType.postLogin', 'uses' => \DummyNamespace\Controllers\LoginController::class.'@login']);

        Route::get('register', ['as' => 'DummyUserType.register', 'uses' => \DummyNamespace\Controllers\RegisterController::class.'@showForm']);
        Route::post('register', ['as' => 'DummyUserType.postRegister', 'uses' => \DummyNamespace\Controllers\RegisterController::class.'@register']);

        Route::get('activate/{token}', ['uses' => \DummyNamespace\Controllers\EmailValidationController::class.'@activate', 'as' => 'DummyUserType.selfActivate']);

        Route::get('forgot-password', ['as' => 'DummyUserType.forgotPasswordForm', 'uses' => \DummyNamespace\Controllers\ForgotPasswordController::class.'@showForgotPasswordForm']);
        Route::post('forgot-password', ['as' => 'DummyUserType.forgotPassword', 'uses' => \DummyNamespace\Controllers\ForgotPasswordController::class.'@forgotPassword']);

        Route::get('reset-password/{code}', ['uses' => \DummyNamespace\Controllers\ForgotPasswordController::class.'@showResetPasswordForm', 'as' => 'DummyUserType.showResetPasswordFrom']);

        Route::post('reset-password/{code}', ['uses' => \DummyNamespace\Controllers\ForgotPasswordController::class.'@resetPassword', 'as' => 'DummyUserType.postResetPassword']);

        Route::get('logout', ['as' => 'DummyUserType.logout', 'uses' => \DummyNamespace\Controllers\LoginController::class.'@logout']);

        Route::get('registration-success', ['as' => 'DummyUserType.registrationSuccess', 'uses' => \DummyNamespace\Controllers\RegisterController::class.'@registrationSuccess']);

    });

});