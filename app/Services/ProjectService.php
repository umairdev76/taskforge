<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use DateTime;

class ProjectService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function createProject(array $data,User $user){
        $data['created_by'] = $user->id;
        return Project::create($data);
    }
    public function getClientsForUser(User $user){
         if ($user->role === 'admin') {
        return Client::all();
    }
    return Client::where('created_by', $user->id)->get();
    }
    public function archiveProject(Project $project, User $user){
        $incompleteTask = $project->tasks()->where('status', '!=', 'done')->count();
        if($incompleteTask > 0){
            throw new \Exception("Cannot archive. {$incompleteTask} incomplete tasks.");
        }
        
        $project->update(['archived_at' => now()]);
        event(new \App\Events\ProjectArchived($project, $user));
        return true;
    }
    public function updateProject(Project $project,array $data,User $user){
        if($project->archived_at !== null){
            return false;
        }
        return $project->update($data);
    }
    // public function showProject(){
        
    // }
    public function assignMember(array $userIds, Project $project){
        if($project->archived_at !== null){
            return false;
        }

        $allowedUserIds = User::whereIn('id', $userIds)
            ->whereIn('role', ['employee', 'manager'])
            ->pluck('id')
            ->all();

        $project->users()->sync($allowedUserIds);
        return true;
    }
    public function deleteProject(Project $project){
        if($project->archived_at !== null){
            return false;
        }
        return $project->delete();
    }
}
