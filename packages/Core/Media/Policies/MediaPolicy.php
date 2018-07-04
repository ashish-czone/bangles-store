<?php

namespace Czone\Core\Media\Policies;

use Czone\Core\Api\Policies\CrudModelPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;

class MediaPolicy extends CrudModelPolicy {

    protected function getPolicy($uploadableType){
        $uploadableClass = Relation::getMorphedModel($uploadableType);
        if($uploadableClass::$inheritsPermissionsFrom){
            $alias = app($uploadableClass::$inheritsPermissionsFrom)->getTable();
            $uploadableClass = Relation::getMorphedModel($alias);
        }
        return \Gate::getPolicyFor($uploadableClass);
    }

	public function delete($user, \Eloquent $media){
		if(!$media->uploadable_id){
			return true;
		}
		$policy = $this->getPolicy($media->uploadable_type);
        return $policy->deleteMedia($user, $media);
	}

    public function upload($user, $modelClass, $uploadableType, $uploadableId){
	    if(!$uploadableType){
		    return true;
	    }
        $policy = $this->getPolicy($uploadableType);
        return $policy->uploadMedia($user, $uploadableType, $uploadableId);
    }

}