<?php

namespace App\Providers;

use App\Events\ProjectArchived;
use App\Listeners\LogProjectArchive;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\TimeLog;
use App\Models\User;
use App\Policies\ClientPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\TaskPolicy;
use App\Policies\TimeLogPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(Client::class, ClientPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(TimeLog::class, TimeLogPolicy::class);
        Gate::define('is-admin', fn(User $user) => $user->role === 'admin');
        Gate::define('is-manager', fn(User $user) => $user->role === 'manager');
        Gate::define('manager-project',fn(User $user, Project $project) =>
            $user->role === 'manager' && $project->created_by === $user->id
        );
        Gate::define('employee-project', fn(User $user,Project $project)=>
            $user->role === 'employee' && $project->users()->where('user_id', $user->id)->exists()
        );
        Gate::define('archived', fn(User $user, Client $client) =>
            $client->projects()->whereNull('archived_at')->count() > 0
        );
        Gate::define('timeLog', fn(User $user, TimeLog $timeLog)=>
            $user->role === 'employee' && $user->id === $timeLog->user_id
        );
        Event::listen(ProjectArchived::class, LogProjectArchive::class);
    }
}
