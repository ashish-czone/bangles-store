<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 12/4/18
 * Time: 7:14 PM
 */

namespace Czone\Core\Newsletters\Events;


class NewsletterSubscribeEvent {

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