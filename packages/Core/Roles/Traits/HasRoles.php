<?php

namespace Czone\Core\Roles\Traits;

use Czone\Core\Authorization\Models\AccessRule;
use Czone\Core\Roles\Models\Role;
use Czone\Core\Roles\Models\RoleAssociation;

trait HasRoles
{

    public static function bootHasRoles(){
        static::deleted(function (\Eloquent $model){
            $model->roleAssociations->each->delete();
        });
    }

    public function roleAssociations()
    {
        return $this->morphMany(RoleAssociation::class, 'roleable');
    }

    /**
     * @param int $userId
     * @param string $permission
     * @param \Eloquent|null $resource
     * @return bool
     */
    public function hasPermission($permissions, ?\Eloquent $resource = null): bool
    {
    	if($this->is_super_admin)
	    {
	    	return true;
	    }

        if(is_string($permissions)){
            $permissions = [$permissions];
        }

        $roles = $this->roleAssociations->pluck('role_id');

	    $_this = $this;
        $result = AccessRule::where(function($query) use($roles, $_this){
        	$query
		        ->where(function($query) use($roles){
			        $query->whereIn('requestor_id', $roles)
			              ->where('requestor_type', 'roles');
		        })
	              ->orWhere(function($query) use($_this){
		              $query->where('requestor_id', $_this->getKey())
		                    ->where('requestor_type', $_this->getTable());
	              });
            })
            ->whereIn('permission', $permissions)
            ->first();

        return $result ? true : false;
    }

    public function addPermission($permission){
	    $rule = app(AccessRule::class);
	    $rule->permission = $permission;
	    $rule->requestor_id = $this->getKey();
	    $rule->requestor_type = $this->getTable();
	    $rule->save();
    }
}