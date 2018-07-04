<?php

namespace Czone\Core\Tasks\Models;


use Czone\Core\Comments\Traits\Commentable;
use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Tags\Traits\HasTags;
use Czone\Core\Users\Models\User;

class TaskParticipant extends \Eloquent
{

	protected $casts    =   [
	'task_id'   =>  'integer'
	];

    const ROLE_ASSIGNEE = 'assignee';
    const ROLE_OWNER = 'owner';

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function assignable(){
        return $this->morphTo();
    }

}