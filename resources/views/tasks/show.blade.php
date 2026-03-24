@extends('layouts.app')

@section('content')
@if ($errors->any())
<div class="alert alert-danger">
    <strong><i class="fa-solid fa-triangle-exclamation me-2"></i>Oops! Please fix the following errors:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="mb-4">
    <a href="{{ route('projects.show', $task->project->id) }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left me-2"></i>Back to Project
    </a>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
    <div>
        <h2 class="fw-bold mb-1">{{ ucfirst($task->title) }}</h2>
        <span>
            Status:
            <p class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-2">{{ $task->status }}</p>
        </span>
    </div>
</div>
<div class="d-flex justify-content-between align-items-center">
    <h4 class="mt-4 mb-3">Time Logs</h4>
    @can('create',[App\Models\TimeLog::class,$task])
    <button type="button"
        class="btn btn-primary text-white px-4"
        data-bs-toggle="modal"
        data-bs-target="#logTimeModal{{ $task->id }}">
        <i class="bi bi-plus-lg me-1"></i> Log Time
    </button>
    @endcan
</div>
<table class="table table-bordered table-hover align-middle">
    <thead>
        <tr>
            <th>Date</th>
            <th>User</th>
            <th>Minutes</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($task->timelogs as $timelog)
        <tr>
            <td>{{ $timelog->created_at->format('M d, Y') }}</td>
            <td>{{ $timelog->user->name }}</td>
            <td>{{ $timelog->minutes }}</td>
            <td>{{ $timelog->note }}</td>
            <td>
                @can('update',[App\Models\TimeLog::class,$timelog])
                <button type="button"
                    class="btn btn-sm btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#editTimeLogModal{{ $timelog->id }}">
                    <i class="bi bi-pencil me-2"></i>
                </button>
                @endcan
                @include('timelogs.edit', ['timelog' => $timelog, 'task' => $task])
                @can('delete',[App\Models\TimeLog::class,$timelog])
                <form action="{{ route('timelogs.destroy', $timelog->id) }}"
                    method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="btn btn-sm btn-outline-danger"
                        title="Delete"
                        onclick="return confirm('Are you sure you want to delete this TimeLog?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endcan
            </td>
        </tr>
        @endforeach
        @if ($task->timelogs->isEmpty())
        <tr>
            <td colspan="4" class="text-center py-5 text-muted">
                <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
                No tasks found.
            </td>
        </tr>
        @endif
    </tbody>
</table>

@include('timelogs.create', ['task' => $task])

@endsection