<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 11:25 AM
 */

namespace Czone\Sales\Policies;

use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Core\Users\Models\User;
use Czone\Sales\SalesConstants;

class PaymentGatewayPolicy extends CrudModelPolicy  {

	/**
	 * @param $user User
	 *
	 * @return mixed
	 */
	public function config($user)
	{
		return $user->hasPermission(SalesConstants::PERM_PAYMENT_GATEWAY_SETTINGS);
	}

}