<?php

namespace Czone\Core\Authorization\Services;


use Czone\Core\Authorization\Models\RoleAssociation;
use Czone\Core\Authorization\Models\RolePermission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;

class AuthorizationService
{

    /**
     * @param int $userId
     * @param string $permission
     * @param \Eloquent|null $resource
     * @return bool
     */
    public function hasPermission($roleable, $permissions, $controllable = null): bool
    {
        if(is_string($permissions)){
            $permissions = [$permissions];
        }

        $roles = self::getRoles($roleable, $controllable);

        $result = RolePermission::select('permission')
            ->whereIn('role_id', $roles)
            ->whereIn('permission', $permissions)
            ->first();

        return $result ? true : false;
    }


    public function getRoles($roleable, $controllable = null){
        $query = RoleAssociation::select('id')
            ->where('roleable_id', $roleable->getKey())
            ->where('roleable_type', $roleable->getTable())
        ;
        if($controllable){
            $query->orWhere(function($query) use ($controllable){
                $query->where('controllable_id', '=', '0');
                $query->where(function ($query) use ($controllable){
                    $query->where('controllable_id', '=', $controllable->getKey())
                        ->where('controllable_type', '=', $controllable->getTable())
                    ;
                });

            });

        }else{
            $query
                ->where('controllable_id', '=', 0)
            ;
        }
        return $query->pluck('id');
    }


    public function attachResourceAccessCondition(string $model, int $userId, string $permission): Builder{
        $modelObj = new $model();
        return $model::select($modelObj->getTable().".*")

            ->leftJoin('auth_user_role', function(JoinClause $query) use($modelObj, $model, $userId){
                $query->on('auth_user_role.resource_id', '=', $modelObj->getTable().".".$modelObj->getKeyName())
                    ->on('auth_user_role.resource_type', '=', DB::raw("'".addslashes($model)."'"))
                    ->on('auth_user_role.user_id', '=', $userId)
                    ;
            })
            ->join('auth_role_permission', 'auth_role_permission.role_id', '=', 'auth_user_role.role_id')
            ->orWhere(function ($query) use ($permission, $modelObj, $userId){
                $query
                    ->where('auth_role_permission.permission', '=', $permission)
                    ->where($modelObj->getTable().'.created_by', '=', $userId)
                ;
            })

            ;
    }

  
}