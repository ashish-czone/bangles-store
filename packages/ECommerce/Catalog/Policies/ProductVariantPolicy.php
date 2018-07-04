<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/4/18
 * Time: 5:03 PM
 */

namespace Czone\ECommerce\Catalog\Policies;


use Czone\Core\Api\Policies\ChildCrudModelPolicy;
use Czone\ECommerce\Catalog\Models\Product;

/**
	IF A MODEL IS CHILD OF ANOTHER MODEL AND WANTS PERMISSIONS OF PARENT MODEL FOR OPERATIONS
 * THEN INHERIT CHILDCRUDMODEL POLICY
 **/

class ProductVariantPolicy extends ChildCrudModelPolicy  {

	protected $parentModel = Product::class;

	public function setimage($user)
	{
		return $user->hasPermission($this->getParentModel()->getTable().'.update');
	}
}