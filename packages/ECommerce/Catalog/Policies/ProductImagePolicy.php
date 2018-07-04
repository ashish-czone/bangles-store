<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 10/5/18
 * Time: 6:20 PM
 */

namespace Czone\ECommerce\Catalog\Policies;


use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\ECommerce\Catalog\Models\Product;

class ProductImagePolicy extends CrudModelPolicy {

	protected $parentModel = Product::class;
}