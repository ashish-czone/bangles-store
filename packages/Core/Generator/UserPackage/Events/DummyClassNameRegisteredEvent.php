<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 20/3/18
 * Time: 11:19 AM
 */

namespace DummyNamespace\Events;


use DummyNamespace\Models\DummyClassName;
use Illuminate\Queue\SerializesModels;

class DummyClassNameRegisteredEvent {

	use SerializesModels;

	/**
	 * @var DummyClassName
	 */

	public $user;

	/**
	 * DummyClassNameRegisteredEvent constructor.
	 *
	 * @param DummyClassName $user
	 */

	public function __construct(DummyClassName $user) {
		$this->user =   $user;
	}
}