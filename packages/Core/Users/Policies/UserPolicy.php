<?php

namespace Czone\Core\Users\Policies;

use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Core\Users\UsersConstants;

class UserPolicy extends CrudModelPolicy
{
    public function userProfile($user, $modelClass){
        return true;
    }

    public function config($user)
    {
    	return $user->hasPermission(UsersConstants::PERM_USERS_CONFIGURE);
    }

}