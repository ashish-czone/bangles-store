<?php

namespace Czone\Core\Tasks\Traits;

use Czone\Core\Tasks\Models\Task;

trait Taskable
{


    public function tasks(){
        return $this->morphMany(Task::class, 'taskable');
    }

}