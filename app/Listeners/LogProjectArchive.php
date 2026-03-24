<?php

namespace App\Listeners;

use App\Events\ProjectArchived;
use App\Models\AuditLog;
use App\Models\Project;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogProjectArchive
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ProjectArchived $event): void
    {
        AuditLog::create([
            'user_id'        => $event->archivedBy->id,
            'action'         => 'project_archived',
            'auditable_type' => Project::class,
            'auditable_id'   => $event->project->id,
            'meta'           => ['project_name' => $event->project->name],
        ]);
    }
}
