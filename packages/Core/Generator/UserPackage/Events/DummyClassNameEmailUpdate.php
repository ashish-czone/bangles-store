<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 8/2/18
 * Time: 7:25 PM
 */

namespace DummyNamespace\Events;

use DummyNamespace\Models\DummyClassName;

class DummyClassNameEmailUpdate {

	public $user;

	/**
	 * UserEmailUpdate constructor.
	 *
	 * @param User $user
	 */

	public function __construct(DummyClassName $user) {
		$this->user =   $user;
	}

}