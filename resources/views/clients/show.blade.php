@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clients</a></li>
                    <li class="breadcrumb-item active">Client Details</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">Name: {{ $client->name }}</h1>
        </div>
        <div class="d-flex gap-2">
            @can('update', $client)
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i> Edit Client
            </a>
            @endcan

            @can('delete', $client)
            <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"
                    {{ $client->projects()->where('status', '!=', 'done')->exists() ? 'disabled' : '' }}>
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </form>
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Contact Information</h5>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Email Address</label>
                        <a href="mailto:{{ $client->email }}" class="text-decoration-none">{{ $client->email }}</a>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between text-center mt-3">
                        <div>
                            <span class="d-block fw-bold h5 mb-0">{{ $client->projects->count() }}</span>
                            <small class="text-muted">Total Projects</small>
                        </div>
                        <div>
                            <span class="d-block fw-bold h5 mb-0 text-success">{{ $client->projects->where('status', 'active')->count() }}</span>
                            <small class="text-muted">Active</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Associated Projects</h5>
                    @can('create', [App\Models\Project::class, $client])
                    <a href="{{ route('projects.create', $client) }}" class="btn btn-primary-custom text-white px-4 shadow-sm">
                        + New Project
                    </a>
                    @endcan
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Project Name</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($client->projects as $project)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $project->name }}</div>
                                </td>
                                <td>
                                    @php
                                    $statusColor = [
                                    'planning' => 'secondary',
                                    'active' => 'primary',
                                    'on_hold' => 'warning',
                                    'done' => 'success'
                                    ][$project->status] ?? 'info';
                                    @endphp
                                    <span class="badge rounded-pill bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} px-3">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="{{ $project->due_date < now() && $project->status != 'done' ? 'text-danger fw-bold' : '' }}">
                                        {{ $project->due_date }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-light border">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    No projects found for this client.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
