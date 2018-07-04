<?php

namespace Czone\Core\Policies;

class ModelPolicy
{

    public function before($user, $ability)
    {
	    /**
	     * this condition has been shifted to HasRoles traits hasPermission method
	     *

        if ($user->is_super_admin) {
            return true;
        }
	     *
	     **/
    }

}