<?php

namespace Czone\Core\Watches\Models;

use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Users\Models\User;

class Watch extends \Eloquent
{
    protected $fillable = ['userable_id', 'userable_type', 'watchable_type', 'watchable_id'];

    public function watchable(){
        return $this->morphTo();
    }

    public function userable(){
        return $this->morphTo();
    }
}