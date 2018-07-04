<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 25/5/18
 * Time: 11:20 AM
 */

namespace Czone\Theme\Menus\Policies;


use Czone\Core\Api\Policies\ChildCrudModelPolicy;
use Czone\Theme\Menus\Models\Menu;

class MenuItemPolicy extends ChildCrudModelPolicy {

	protected $parentModel = Menu::class;

}