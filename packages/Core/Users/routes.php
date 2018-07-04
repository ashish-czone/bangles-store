<?php


Route::group(['middleware'=>['web', 'auth.admin:admin', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme')], "prefix" => 'admin'], function() {

   // \Czone\Core\Api\Utils::addCrudRoutes(\Czone\Core\Users\Controllers\UsersController::class, \Czone\Core\Users\Models\User::class);

    Route::get('/', ['as'  =>  'admin.index', 'uses'   =>  \Czone\Dashboard\Controllers\AdminController::class.'@index'])
    ;
	Route::get('/account', ['as' => 'user.edit', 'uses' => \Czone\Core\Users\Controllers\UsersController::class.'@userProfile']);
	Route::post('/update', ['as' => 'user.update', 'uses' => \Czone\Core\Users\Controllers\UsersController::class.'@userProfileUpdate']);

});


Route::group(['middleware'=>['web', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme')]], function () {

        Route::group(['prefix' => 'admin'], function(){
            Route::get('login', ['as' => 'user.login', 'uses' => \Czone\Core\Users\Controllers\LoginController::class.'@showLoginForm']);

	        //AdminAuthenticate middleware redirects unauthenticated users to guard.login below route is defined for eliminate that exception

	        Route::get('admin-login', ['as' => 'admin.login', 'uses' => \Czone\Core\Users\Controllers\LoginController::class.'@showLoginForm']);

            Route::post('login', ['as' => 'user.postLogin', 'uses' => \Czone\Core\Users\Controllers\LoginController::class.'@login']);
            Route::get('logout', ['as' => 'user.logout', 'uses' => \Czone\Core\Users\Controllers\LoginController::class.'@logout']);

            Route::get('register', ['as' => 'user.register', 'uses' => \Czone\Core\Users\Controllers\RegisterController::class.'@showForm']);
            Route::post('register', ['as' => 'user.postRegister', 'uses' => \Czone\Core\Users\Controllers\RegisterController::class.'@register']);

            Route::get('activate/{token}', ['uses' => \Czone\Core\Users\Controllers\EmailValidationController::class.'@activate', 'as' => 'user.selfActivate']);

            Route::get('forgot-password', ['as' => 'user.forgotPasswordForm', 'uses' => \Czone\Core\Users\Controllers\ForgotPasswordController::class.'@showForgotPasswordForm']);

            Route::post('forgot-password', ['as' => 'user.forgotPassword', 'uses' => \Czone\Core\Users\Controllers\ForgotPasswordController::class.'@forgotPassword']);

            Route::get('reset-password/{code}', ['uses' => \Czone\Core\Users\Controllers\ForgotPasswordController::class.'@showResetPasswordForm', 'as' => 'user.showResetPasswordFrom']);

            Route::post('reset-password/{code}', ['uses' => \Czone\Core\Users\Controllers\ForgotPasswordController::class.'@resetPassword', 'as' => 'user.postResetPassword']);



	        Route::get('registration-success', ['as' => 'user.registrationSuccess', 'uses' => \Czone\Core\Users\Controllers\RegisterController::class.'@registrationSuccess']);

        });

});


