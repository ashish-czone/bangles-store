<?php

namespace Czone\Core\Roles\Models;


class RoleAssociation extends \Eloquent
{
    protected $fillable = ['role_id', 'roleable_id', 'roleable_type', 'resource_id', 'resource_type'];

    protected $rules = [

        'role_id' => 'required',
        'roleable_id' => 'required',
        'roleable_type' => 'required',
    ];

    public function roleable(){
        return $this->morphTo();
    }

    public function resource(){
        return $this->morphTo();
    }

    public function role(){
        return $this->belongsTo(Role::class);
    }


}