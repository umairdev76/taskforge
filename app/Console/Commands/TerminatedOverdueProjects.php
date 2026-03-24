<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Command;
use function Illuminate\Support\now;

class TerminatedOverdueProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:terminated-overdue-projects';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Project::where('due_date' , '<', now())->update(['status'=> 'terminated']);
    }
}
