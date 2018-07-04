<?php
namespace Czone\Core\Watches\Policies;


use Czone\Core\Api\Policies\CrudModelPolicy;
use Czone\Core\Users\Models\User;
use Czone\Core\Watches\Models\Watch;

class WatchPolicy extends CrudModelPolicy
{
    public function deleteMultiple(User $user, $modelClass)
    {
        $watchIds = \Request::input('watches');
        if(is_array($watchIds))
        {
            foreach ($watchIds as $watchId)
            {
                $watch = Watch::findOrFail($watchId);
                if(!$this->delete($user, $watch))
                {
                    return false;
                }
            }

            return true;
        }
        return false;
    }
}