<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 8/2/18
 * Time: 7:25 PM
 */

namespace Czone\ECommerce\Customers\Events;

use Czone\ECommerce\Customers\Models\Customer;

class CustomerEmailUpdate {

	public $user;

	/**
	 * UserEmailUpdate constructor.
	 *
	 * @param User $user
	 */

	public function __construct(Customer $user) {
		$this->user =   $user;
	}

}