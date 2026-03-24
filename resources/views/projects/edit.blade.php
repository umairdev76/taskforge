@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Project: {{ $project->name }}</h2>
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

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check me-2"></i>
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label>Project Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $project->name) }}" required>
        </div>
        <div class="form-group mb-3">
            <label>Client </label>
            <select name="client_id" id="client_id" class="form-select bg-light border-start-0 ps-0">
                <option value="" disabled>Select Client</option>
                @foreach ($clients as $client)
                <option value="{{ $client->id }}" {{ $client->id == $project->client_id ? 'selected' : '' }}>{{ $client->name }}</option>              
                @endforeach
            </select>
        </div>
        

        <div class="form-group mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="planning" {{ $project->status == 'planning' ? 'selected' : '' }}>Planning</option>
                    <option value="in_progress" {{ $project->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="terminated" {{ $project->status == 'terminated' ? 'selected' : '' }}>Terminated</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label>Start Date</label>
                <input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date', $project->start_date) }}" required>
            </div>

            <div class="col-md-3 mb-3">
                <label>Due Date</label>
                <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date', $project->due_date) }}" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary-custom text-white px-4">Update Project</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const startDateInput = document.getElementById('start_date');
        const dueDateInput = document.getElementById('due_date');

        const syncDueDateMin = () => {
            const startDate = startDateInput.value;
            dueDateInput.min = startDate || '';

            if (dueDateInput.value && startDate && dueDateInput.value < startDate) {
                dueDateInput.value = startDate;
            }
        };

        startDateInput.addEventListener('change', syncDueDateMin);
        syncDueDateMin();
    });
</script>
@endsection
