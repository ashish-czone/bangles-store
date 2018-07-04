<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 12:31 PM
 */

namespace Czone\PaytmGateway\Controllers;


use Czone\Sales\Controllers\PaymentConfigsController;

class PaytmGatewayController extends PaymentConfigsController {

	public function config()
	{
		return view('paytm::settings');
	}

}