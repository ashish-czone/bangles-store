<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 26/02/18
 * Time: 2:29 PM
 */

namespace Czone\Core\Tasks\Classes;


use Czone\Core\Tasks\Models\Task;
use Czone\Core\Tasks\Models\TaskParticipant;
use Illuminate\Support\Collection;

class TasksHelper
{

    protected $task;

    public function createTask(string $title, string $description = null, \Eloquent $taskable = null, $priority = Task::PRIORITY_LOW, $status = Task::STATUS_OPEN){
        $task = app(Task::class);
        $task->title = $title;
        $task->description = $description;
        $task->taskable_id = $taskable->getKey();
        $task->taskable_type = $taskable->getTable();
        $task->priority = $priority;
        $task->status = Task::STATUS_OPEN;
        $task->save();
        $this->task = $task;
        return $this;
    }

    public function addParticipant(\Eloquent $participant, string $role){
        $taskAssignee = app(TaskParticipant::class);
        $taskAssignee->task_id = $this->task->id;
        $taskAssignee->participant_id = $participant->getKey();
        $taskAssignee->participant_type = $participant->getTable();
        $taskAssignee->role = $role;
        $taskAssignee->save();
        return $this;
    }

}