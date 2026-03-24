<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Arr;

class TaskService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function createTask(Project $project,array $data ){
        if ($project->archived_at !== null) {
            return false;
        }
        if($data['due_date'] >= $project->start_date){
            return $project->tasks()->create($data);
        }
        throw new \Exception("Task due date cannot be before project start date.");
    }
    public function updateTask(Task $task,array $data){
        if($task->project->archived_at !== null){
            return false;
        }
        return $task->update($data);
    }
    public function deleteTask(Task $task){
        return $task->delete();
    }
}
