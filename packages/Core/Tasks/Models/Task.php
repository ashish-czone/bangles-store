<?php

namespace Czone\Core\Tasks\Models;


use Czone\Core\Comments\Traits\Commentable;
use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Tags\Traits\HasTags;
use Czone\Core\Users\Models\User;

class Task extends \Eloquent
{
    use Commentable;

    //  PRIORITIES
    const   PRIORITY_LOW    =   100;
    const   PRIORITY_MEDIUM =   200;
    const   PRIORITY_HIGH   =   300;
    const   PRIORITY_URGENT =   400;

    //  STATUS
    const   STATUS_CLOSED   =   'closed';
    const   STATUS_OPEN     =   'open';
    

    protected $observables= ["statusUpdated"];

    protected $fillable =   ["taskable_id", "taskable_type", "title", "description", "priority", "status", "type", "due_date"];

    protected $attributes = [
        'status' => self::STATUS_OPEN,
        'priority' => self::PRIORITY_LOW
    ];

	protected $rules = [
			'title' =>  'required|max:190'
	];

    public static function getPriorityOptions(){
        return [
            self::PRIORITY_LOW      => 'Low',
            self::PRIORITY_MEDIUM   => 'Medium',
            self::PRIORITY_HIGH     => 'High',
            self::PRIORITY_URGENT   => 'Urgent'
        ];
    }

    public static function getPriorityText($weight){
        $priorities = app(Task::class)->getPriorityOptions();
        return $priorities[$weight];
    }

    public function getStatusOptions(){
        return [
            self::STATUS_OPEN => 'Open',
            self::STATUS_CLOSED => 'Closed'
        ];
    }

    public static function boot()
    {
        parent::boot();


        static::updating(function (Task $task){
            $changed = $task->getDirty();
            if(array_key_exists('status', $changed)){
                $task->fireModelEvent('statusUpdating');
            }
        });

        static::updated(function (Task $task){
            $changed = $task->getDirty();
            if(array_key_exists('status', $changed)){
                $task->fireModelEvent('statusUpdated');
            }
        });
    }




    public function taskable()
    {
        return $this->morphTo();
    }

	public function assignees(){
		return $this->belongsToMany(U::class);
	}

    /*public function participants(){
        return $this->hasMany(TaskParticipant::class);
    }

    public function owner(){
        return $this->hasOne(TaskParticipant::class)->where('role', TaskParticipant::ROLE_OWNER);
    }*/

}