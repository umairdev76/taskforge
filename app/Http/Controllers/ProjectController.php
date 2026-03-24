<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignMemberRequest;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\User;
use App\Models\Client;
use App\Models\Task;
use App\Services\ProjectService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    use AuthorizesRequests;
    protected ProjectService $service;
    public function __construct(ProjectService $projectService)
    {
        $this->service = $projectService;
        // $this->authorizeResource(Project::class, 'project');
    }
    public function index(Request $request)
    {
        if ($request->status) {
            $project = Project::where('status', $request->status)->get();
        } else {
            $project = Project::all();
        }
        return view('projects.index', compact('project'));
    }
    public function create(Client $client)
    {
        $this->authorize('create', [Project::class,$client]);
        $clients = $this->service->getClientsForUser(auth()->user());
        return view('projects.create', compact('clients','client'));
    }
    public function store(ProjectRequest $request)
    {
        $client = Client::findOrFail($request->client_id);
        $this->authorize('create', [Project::class,$client]);
        $project = $this->service->createProject($request->validated(), auth()->user());
        return redirect()->route('projects.index')->with('success', 'Project Created Successfully');
    }
    public function edit(Project $project)
    {
        $clients = $this->service->getClientsForUser(auth()->user());
        $this->authorize('update', $project);
        return view('projects.edit', compact('project','clients'));
    }
    public function update(ProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $updated = $this->service->updateProject($project, $request->validated(), auth()->user());
        if (!$updated) {
            return redirect()->route('projects.index')
                ->with('error', 'Cannot update an archived project.');
        }
        return redirect()->route('projects.index')->with('success', 'Project Updated Successfully');
    }
    public function show(Project $project)
    {
        $this->authorize('show',$project);
        $project->load([
            'tasks' => function ($query) {
                $query->withSum('timeLogs', 'minutes');
            },
            'users',
        ]);
        $employees = User::whereIn('role', ['employee', 'manager'])
            ->orderBy('name')
            ->get();
        return view('projects.show', compact('project', 'employees'));
    }
    public function assignMember(AssignMemberRequest $request, Project $project)
    {
        $this->authorize('assignMember', $project);
        $validated = $request->validated();
        $memberIds = $validated['user_ids'] ?? [];
        $assigned = $this->service->assignMember($memberIds, $project);

        if (!$assigned) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Project is archived or selected users are not allowed.',
                ], 422);
            }
            return back()->with('error', 'Project is archived or selected users are not allowed.');
        }

        if ($request->expectsJson()) {
            $currentMemberIds = $project->users()->pluck('users.id')->all();
            return response()->json([
                'message' => 'Members updated successfully.',
                'member_ids' => $currentMemberIds,
            ]);
        }

        return back()->with('success', 'Members updated successfully.');
    }
    public function archive(Project $project)
    {
        $this->authorize('archive', $project);

        try {
            $this->service->archiveProject($project, auth()->user());
            return redirect()->route('projects.index')
                ->with('success', 'Project Archived Successfully');
        } catch (\Exception $e) {
            return redirect()->route('projects.index')
                ->with('error', $e->getMessage());
        }
    }
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $delete = $this->service->deleteProject($project);
        if (!$delete) {
            return redirect()->route('projects.index')->with('error', 'cannot delete project with active tasks');
        }
        return redirect()->route('projects.index')->with('success', 'Project Deleted Successfully');
    }
    public function markAsComplete(Project $project, Task $task)
    {
        if ($project->archived_at !== null) {
            return back()->with('error', 'Cannot update an archived project.');
        }
        $inCompleteTask = $project->tasks()->where('status', '!=', 'done',)->count();
        if ($inCompleteTask > 0) {
            return back()->with('error','Cannot Complete project the Tasks is still pending');
        }
        $project->update(['status' => 'done']);

        return back()->with('success', 'Project marked as completed!');
    }
}
