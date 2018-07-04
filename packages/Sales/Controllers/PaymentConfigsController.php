<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 2/7/18
 * Time: 6:37 PM
 */

namespace Czone\Sales\Controllers;


use Czone\Core\Settings\Controllers\SettingsController;
use Czone\Sales\Models\PaymentGateway;

class PaymentConfigsController extends SettingsController {

	public static function getModelClass()
	{
		return PaymentGateway::class;
	}

}