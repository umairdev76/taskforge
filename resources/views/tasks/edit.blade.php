@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div class="bg-light p-3 rounded-3 me-3">
        <i class="bi bi-folder-plus text-success fs-4"></i>
    </div>
    <div>
        <h3 class="fw-bold mb-0">Edit Task For Project</h3>
        <p class="text-muted small">Fill in the details to forge a edit task.</p>
    </div>
</div>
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
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="stat-card border-0 shadow-sm bg-white rounded-4 p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary-custom-subtle p-2 rounded-3 me-3" style="background-color: #ecfdf5;">
                        <i class="bi bi-list-check text-success fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-0">Create New Task</h5>
                </div>

                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="title" class="form-label small fw-bold text-muted text-uppercase">Task Title</label>
                        <input type="text" name="title" id="title"
                            class="form-control bg-light border-0 py-2 px-3 rounded-3" value="{{ old('title',$task->title) }}"
                            placeholder="e.g. Design Dashboard Wireframes" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="status" class="form-label small fw-bold text-muted text-uppercase">Initial Status</label>
                            <select name="status" id="status" class="form-select bg-light border-0 py-2 px-3 rounded-3">
                                <option value="todo"{{ $task->status == 'todo' ? 'selected' : ''}} class="text-secondary">To Do</option>
                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : ''}} class="text-primary">In Progress</option>
                                <option value="done" {{ $task->status == 'done' ? 'selected' : '' }} class="text-success"> Done</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="due_date" class="form-label small fw-bold text-muted text-uppercase">Deadline</label>
                            <input type="date" name="due_date" id="due_date" value="{{ old('due_date',$task->due_date)->format('Y-m-d') }}"
                                class="form-control bg-light border-0 py-2 px-3 rounded-3" required>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary-custom text-white px-4 fw-bold flex-grow-1">
                            Update Task
                        </button>
                        <a href="{{ route('projects.show', $task->project->id) }}" class="btn btn-secondary">
                            <i class="fa-solid fa-xmark me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection