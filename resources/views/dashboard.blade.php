@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Dashboard</h2>
            <p class="text-muted">Welcome back, <strong>{{ auth()->user()->name }}</strong>!</p>
        </div>
        @can('create',[App\Models\Client::class])
        <a href="{{ route('projects.create') }}" class="btn btn-primary-custom text-white">+ New Project</a>
        @endcan
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="bg-light p-3 rounded-3 me-3"><i class="bi bi-layers text-secondary"></i></div>
                    <div>
                        <p class="text-muted mb-0 small">Total Projects</p>
                        <h4 class="fw-bold mb-0">{{ $projects->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="bg-light p-3 rounded-3 me-3"><i class="bi bi-rocket-takeoff text-secondary"></i></div>
                    <div>
                        <p class="text-muted mb-0 small">Active Projects</p>
                        <h4 class="fw-bold mb-0">{{ $projects->whereIn('status',['in_progress','active'])->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="bg-light p-3 rounded-3 me-3"><i class="bi bi-calendar-check text-secondary"></i></div>
                    <div>
                        <p class="text-muted mb-0 small">Tasks Today</p>
                        <h4 class="fw-bold mb-0">{{ $task->whereIn('status','todo')->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="bg-light p-3 rounded-3 me-3"><i class="bi bi-exclamation-triangle text-danger"></i></div>
                    <div>
                        <p class="text-muted mb-0 small">Overdue Tasks</p>
                        <h4 class="fw-bold mb-0 text-danger">{{ $task->where('due_date', '<', now())->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <h5 class="fw-bold mb-4">Recent Projects</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="border-0 text-muted small">Project Name</th>
                        <th class="border-0 text-muted small">Status</th>
                        <th class="border-0 text-muted small">Due Date</th>
                        <th class="border-0">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                    <tr>
                        <td class="fw-medium text-success">{{ $project->name }}</td>
                        <td><span class="badge badge-active rounded-pill">{{$project->status}}</span></td>
                        <td class="text-muted">{{ $project->due_date }}</td>
                        <td>
                            @can('assignMember',$project)
                            @php
                            $isDone = $project->status === 'done';
                            @endphp
                            <form action="{{ route( 'projects.complete', $project->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    @disabled($isDone)
                                    class="btn btn-sm rounded-circle {{ $isDone ? 'btn-success opacity-50' : 'btn-outline-success' }}"
                                    @if(!$isDone) onclick="return confirm('Mark this Project as finished?')" @endif
                                    title="{{ $isDone ? 'Project Completed' : 'Mark as Complete' }}">
                                    <i class="bi {{ $isDone ? 'bi-check-all' : 'bi-check-lg' }}"></i>
                                </button>
                            </form>
                            @endcan
                            @can('show',$project)
                            <a href="{{ route('projects.show', $project->id) }}"
                                class="btn btn-sm btn-outline-secondary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
