<?php
Route::group(['middleware' => ['web', 'auth.admin:admin'], 'prefix' => 'admin'], function () {



});