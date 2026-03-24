@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="stat-card p-5 shadow-sm border-0 bg-white rounded-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-light p-3 rounded-3 me-3">
                        <i class="bi bi-folder-plus text-success fs-4"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">Create New Project</h3>
                        <p class="text-muted small">Fill in the details to forge a new project.</p>
                    </div>
                </div>

                <hr class="text-muted opacity-25 mb-4">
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
                <form action="{{ route('projects.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="name" class="form-label fw-semibold">Project Name*</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-type"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-0" id="name" name="name" placeholder="e.g. Website Redesign" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="client_id" class="form-label fw-semibold">Client*</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                <select name="client_id" id="client_id" class="form-select bg-light border-start-0 ps-0" required>
                                    <option value="" selected disabled>Select Client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="role" class="form-label fw-semibold">Project Status</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shield-lock"></i></span>
                                <select name="status" id="status" class="form-select bg-light border-start-0 ps-0">
                                    <option value="in_progress">In-Progress</option>
                                    <option value="planning">Planning</option>
                                    <option value="terminated">Terminated</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="start_date" class="form-label fw-semibold">Start Date</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" class="form-control bg-light border-start-0 ps-0" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="due_date" class="form-label fw-semibold">End Date</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar-check"></i></span>
                                <input type="date" class="form-control bg-light border-start-0 ps-0" id="due_date" name="due_date" value="{{ old('due_date') }}" required>
                            </div>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control bg-light" id="description" name="description" rows="4" placeholder="Briefly describe the project goals..." required></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <a href="{{ url()->previous() }}" class="btn btn-light px-4 fw-semibold border text-muted">Cancel</a>
                        <button type="submit" class="btn btn-primary-custom text-white px-5 fw-bold">Create Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
