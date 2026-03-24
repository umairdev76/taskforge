<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\TimeLog;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;

class TimeLogPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TimeLog $timeLog): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Task $task): bool
    {
        if ($user->role === 'admin') {
            return true;
        }
        if ($user->role === 'manager' && $task->project && $task->project->created_by === $user->id) {
            return true;
        }
        if (in_array($user->role, ['employee', 'member'], true)) {
            if (!$task->project) {
                return false;
            }

            return $task->project->users()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TimeLog $timeLog): bool
    {
        return Gate::forUser($user)->allows('timeLog', $timeLog) || Gate::forUser($user)->allows('is-admin') || Gate::forUser($user)->allows('is-manager');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TimeLog $timeLog): bool
    {
        return Gate::forUser($user)->allows('timeLog', $timeLog) || Gate::forUser($user)->allows('is-admin') || Gate::forUser($user)->allows('is-manager');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TimeLog $timeLog): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TimeLog $timeLog): bool
    {
        return false;
    }
}
