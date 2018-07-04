<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 4:18 PM
 */

namespace Czone\Core\Settings\Controllers;


class MailSettingsController extends SettingsController {

	public function config() {
		return view('settings::elements.mail_settings');
	}

}