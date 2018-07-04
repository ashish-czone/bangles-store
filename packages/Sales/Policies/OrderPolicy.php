<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/4/18
 * Time: 5:10 PM
 */

namespace Czone\Sales\Policies;


use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Sales\Models\Order;
use Czone\Sales\SalesConstants;

class OrderPolicy extends CrudModelPolicy {

	public function duplicate($user)
	{
		return $user->hasPermission(SalesConstants::PERM_ORDERS_CREATE);
	}

	public function updateOrderStatus($user)
	{
		return $user->hasPermission(SalesConstants::PERM_ORDERS_UPDATE);
	}

	public function updatePaymentStatus($user)
	{
		return $user->hasPermission(SalesConstants::PERM_ORDERS_UPDATE);
	}

	public function viewFulfillment($user)
	{
		return $user->hasPermission(SalesConstants::PERM_ORDERS_UPDATE);
	}

	public function updateFulfillment($user)
	{
		return $user->hasPermission(SalesConstants::PERM_ORDERS_UPDATE);
	}

}