<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 6:06 PM
 */

namespace Czone\Core\Users\Controllers;


use Czone\Core\Settings\Controllers\SettingsController;
use Czone\Core\Users\Models\User;

class UserSettingsController extends SettingsController {

	public static function getModelClass()
	{
		return User::class;
	}

	public function config() {
		return view('users::elements.user_settings');
	}

}