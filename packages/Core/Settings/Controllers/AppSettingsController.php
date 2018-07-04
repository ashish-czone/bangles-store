<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 4:17 PM
 */

namespace Czone\Core\Settings\Controllers;


class AppSettingsController extends SettingsController {

	public function config() {
		return view('settings::elements.app_settings');
	}

}