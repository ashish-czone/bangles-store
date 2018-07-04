<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/4/18
 * Time: 5:23 PM
 */

namespace Czone\Core\Newsletters\Policies;


use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Core\Newsletters\NewslettersConstants;

class NewsletterSubscriberPolicy extends CrudModelPolicy {

	public function setStatus($user)
	{
		return $user->hasPermission(NewslettersConstants::PERM_NEWSLETTER_SUBSCRIBERS_UPDATE);
	}

}