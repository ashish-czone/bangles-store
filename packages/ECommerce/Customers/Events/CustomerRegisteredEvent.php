<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 20/3/18
 * Time: 11:19 AM
 */

namespace Czone\ECommerce\Customers\Events;


use Czone\ECommerce\Customers\Models\Customer;
use Illuminate\Queue\SerializesModels;

class CustomerRegisteredEvent {

	use SerializesModels;

	/**
	 * @var Customer
	 */

	public $user;

	/**
	 * CustomerRegisteredEvent constructor.
	 *
	 * @param Customer $user
	 */

	public function __construct(Customer $user) {
		$this->user =   $user;
	}
}