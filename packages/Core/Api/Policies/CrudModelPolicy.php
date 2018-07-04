<?php

namespace Czone\Core\Api\Policies;

use Czone\Core\Api\Utils;
use Czone\Core\Authorization\Services\AuthorizationService;
use Czone\Core\Policies\ModelPolicy;
use Czone\Core\Users\Models\User;

class CrudModelPolicy extends ModelPolicy
{

    public function view($user, string $modelClass, $modelId = null)
    {
        $model = app($modelClass);
        $permission = "{$model->getTable()}.view";
        return $user->hasPermission($permission);
    }

    public function create($user, string $modelClass){
        $model = app($modelClass);
        $permission = "{$model->getTable()}.create";
        return $user->hasPermission($permission);
    }

    public function update($user, \Eloquent $model){
        $permission = "{$model->getTable()}.update";
        return $user->hasPermission($permission);
    }

    public function delete($user, \Eloquent $model){
        $permission = "{$model->getTable()}.delete";
        return $user->hasPermission($permission);
    }

    public function updateStatus($user, \Eloquent $model){
        $permission = "{$model->getTable()}.update";
        $can = $user->hasPermission($permission);
        return $can;
    }

    public function accessRule($user, $ability)
    {
        $can = $user->hasPermission($ability);
        return $can;
    }

    public function checkPermission($user, $ability)
    {
    	$arr = explode('\\', $ability);
	    if(is_array($arr) && count($arr)>1)
	    {
	    	return $user->hasPermission($arr[1]);
	    }

	    return false;
    }


    public function deleteMedia($user, \Eloquent $media){
        $can = $user->hasPermission("{$media->getTable()}.update");
        return $can;
    }


    public function uploadMedia($user, $uploadableType, $uploadableId){
        $can = $user->hasPermission("{$uploadableType}.update");
        return $can;
    }


}