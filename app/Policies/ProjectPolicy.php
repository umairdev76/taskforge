<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;

class ProjectPolicy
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
    public function view(User $user, Project $project): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Client $client): bool
    {
        if (!$client->exists) {
            return $user->role === 'admin' || $user->role === 'manager';
        }
        return $user->role === 'admin' ||
            ($user->role === 'manager' && $client->created_by === $user->id);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project)
    {
        if ($project->archived_at !== null) {
            return false;
        }
        return Gate::forUser($user)->allows('is-admin') || Gate::forUser($user)->allows('manager-project', $project);
    }
    public function show(User $user, Project $projects)
    {
        return Gate::forUser($user)->allows('is-admin') || Gate::forUser($user)->allows('manager-project', $projects)
            || Gate::forUser($user)->allows('employee-project', $projects);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project)
    {
        return Gate::forUser($user)->allows('is-admin') || Gate::forUser($user)->allows('manager-project', $project);
    }
    public function assignMember(User $user, Project $project)
    {
        if ($project->archived_at !== null) {
            return false;
        }
        return Gate::forUser($user)->allows('is-admin') || Gate::forUser($user)->allows('manager-project', $project);
    }
    public function archive(User $user, Project $project)
    {
        return Gate::forUser($user)->allows('is-admin') || Gate::forUser($user)->allows('manager-project', $project);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        return false;
    }

    /** 
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return false;
    }
}
