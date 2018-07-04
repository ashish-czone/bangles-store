<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/4/18
 * Time: 5:14 PM
 */

namespace Czone\Theme\Widgets\Policies;


use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Theme\Widgets\WidgetsConstants;

class WidgetPolicy extends CrudModelPolicy {

	public function updatePosition($user)
	{
		return $user->hasPermission(WidgetsConstants::PERM_WIDGETS_UPDATE);
	}

}