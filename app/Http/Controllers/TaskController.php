<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class TaskController extends Controller
{
    use AuthorizesRequests;
    protected TaskService $service;
    public function __construct(TaskService $taskService)
    {
        $this->service = $taskService;
        // $this->authorizeResource(Task::class, 'task');
    }
    public function index()
    {
        $task = Task::all();
        return view('tasks.index', compact('task'));
    }
    public function create(Project $project)
    {
        $this->authorize('create', [Task::class, $project]);
        return view('tasks.create', compact('project'));
    }
    public function edit(Task $task){
        $this->authorize('update',$task);
        return view('tasks.edit',compact('task'));
    }
    public function update(TaskRequest $request,Task $task){
        $this->authorize('update',$task);
        $this->service->updateTask($task,$request->validated());
        return redirect()->route('projects.show',$task->project->id)->with('success','Task Updated Successfully');
    }
    public function store(TaskRequest $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        try {
            $created = $this->service->createTask($project, $request->validated(), auth()->user());

            if (!$created) {
                return redirect()
                    ->route('projects.show', $project->id)
                    ->with('error', 'Cannot add tasks to an archived project.');
            }

            return redirect()
                ->route('projects.show', $project->id)
                ->with('success', 'Task Created Successfully');
        } catch (\Exception $e) {
            return back()
                ->withErrors(['due_date' => $e->getMessage()])
                ->withInput();
        }
    }
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $this->service->deleteTask($task);
        return redirect()->route('projects.show', $task->project->id)->with('success', 'Task Deleted Successfully');
    }
    function taskCompleted(Task $task)
    {
        $task->update(['status' => 'done']);
        return redirect()->route('projects.show', $task->project->id)->with('success', 'Task Completed successfully');
    }
}
