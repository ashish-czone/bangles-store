<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 12:36 PM
 */

namespace Czone\AxisGateway\Controllers;


use Czone\Core\Settings\Controllers\SettingsController;
use Czone\Sales\Controllers\PaymentConfigsController;

class AxisGatewayController extends PaymentConfigsController   {

	public function config()
	{
		return view('axis::settings');
	}

}