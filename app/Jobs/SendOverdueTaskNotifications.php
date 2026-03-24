<?php

namespace App\Jobs;

use App\Models\Task;
use App\Notifications\TaskOverdueNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendOverdueTaskNotifications implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('SendOverdueTaskNotifications started.');
        $tasks = Task::whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->where('status', '!=', 'done')
            ->with('project.creator')
            ->get();

        Log::info('SendOverdueTaskNotifications tasks found', [
            'count' => $tasks->count(),
        ]);

        foreach ($tasks as $task) {
            $creator = $task->project?->creator;
            if ($creator) {
                $creator->notify(new TaskOverdueNotification($task));
            }
        }
    }
}
