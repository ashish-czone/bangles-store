<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 8/2/18
 * Time: 7:25 PM
 */

namespace Czone\Core\Users\Events;


use Czone\Core\Users\Models\User;

class UserEmailUpdate {

	public $user;

	/**
	 * UserEmailUpdate constructor.
	 *
	 * @param User $user
	 */

	public function __construct(User $user) {
		$this->user =   $user;
	}

}