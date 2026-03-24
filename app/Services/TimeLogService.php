<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TimeLog;
use App\Models\User;

use function Symfony\Component\Clock\now;

class TimeLogService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function createTimeLog(Task $task, array $data,User $user){
        return TimeLog::create([
            'user_id' => $user->id,
            'task_id' => $task->id,
            'logged_at' => $data['logged_at'],
            'minutes' => $data['minutes'],
            'note' => $data['note'] ?? null,
        ]);
    }
    public function updateTimelog(TimeLog $timelog,array $data){
        $timelog->update($data);
        return $timelog;
    }
    public function destroyTimelog(TimeLog $timelog){
        return $timelog->delete();
    }
}
