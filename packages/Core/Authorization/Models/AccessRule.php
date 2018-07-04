<?php

namespace Czone\Core\Authorization\Models;

class AccessRule extends \Eloquent
{

    public function requestor(){
        return $this->morphTo();
    }

}