<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/4/18
 * Time: 5:02 PM
 */

namespace Czone\ECommerce\Catalog\Policies;


use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\ECommerce\Catalog\CatalogsConstants;

class ProductPolicy extends CrudModelPolicy {

    public function regenerateThumbnails($user){
        return $user->hasPermission(CatalogsConstants::PERM_PRODUCTS_UPDATE);
    }

    public function regenerated_thumbnails($user)
    {
	    return $user->hasPermission(CatalogsConstants::PERM_PRODUCTS_UPDATE);
    }
}