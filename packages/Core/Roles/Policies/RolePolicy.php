<?php

namespace Czone\Core\Roles\Policies;

use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Core\Policies\ModelPolicy;
use Czone\Core\Roles\RolesConstants;

class RolePolicy extends CrudModelPolicy  {


    public function showAssign($user, $modelClass){
        $permission = RolesConstants::PERM_ROLES_ASSIGN;
        return $user->hasPermission($permission);
    }

    public function assign($user, $modelClass){
        $permission = RolesConstants::PERM_ROLES_ASSIGN;
        return $user->hasPermission($permission);
    }
}