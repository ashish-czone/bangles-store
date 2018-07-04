<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 27/6/18
 * Time: 5:24 PM
 */

namespace Czone\Attributes\Controllers\Api;

use Czone\Attributes\Models\Attribute;

class AttributesController extends \Czone\Attributes\Controllers\AttributesController  {

	public function all()
	{
		$attributes = Attribute::with('attributeValues')->get();

		return $attributes;
	}
}