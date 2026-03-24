<?php

namespace App\Http\Controllers;

use App\Http\Requests\TimeLogRequest;
use App\Models\Task;
use App\Models\TimeLog;
use App\Policies\TimeLogPolicy;
use App\Services\TimeLogService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class TimeLogController extends Controller
{
    use AuthorizesRequests;
    
    protected TimeLogService $service;
    
    public function __construct(TimeLogService $service)
    {
        $this->service = $service;
    }
    
    public function create(Task $task){
        $this->authorize('create', [TimeLog::class, $task]);
        return view('timelogs.create',compact('task'));
    }
    public function store(TimeLogRequest $request, Task $task){
        $this->authorize('create',[TimeLog::class,$task]);
        $this->service->createTimeLog($task, $request->validated(), auth()->user());
        return redirect()->route('tasks.show',$task->id)->with('success','Time logged successfully');
    }
    public function edit(TimeLog $timelog){
        $task = $timelog->task;
        return view('timelogs.edit',compact('timelog','task'));
    }
    public function update(TimeLogRequest $request,TimeLog $timelog){
        $this->authorize('update',$timelog);
        $this->service->updateTimelog($timelog,$request->validated());
        return redirect()->route('tasks.show',$timelog->task->id)->with('success','Timelog Updated Successfully');
    }
    public function destroy(TimeLog $timelog){
        $this->authorize('delete',$timelog);
        $this->service->destroyTimelog($timelog);
        return redirect()->route('tasks.show',$timelog->task->id)->with('success','Timelog Deleted Successfully');

    }

}
