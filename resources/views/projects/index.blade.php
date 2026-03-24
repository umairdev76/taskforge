@extends('layouts.app')

@section('content') {{-- Note: 'yeild' ko 'content' se fix kiya hai --}}
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Projects</h2>
            <p class="text-muted small">Manage and track your ongoing work</p>
        </div>
        @can('create',[App\Models\Client::class])
        <a href="{{ route('projects.create') }}" class="btn btn-primary-custom text-white px-4">
            <i class="bi bi-plus-lg me-1"></i> New Project
        </a>
        @endcan

    </div>

    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('projects.index') }}" class="btn btn-sm {{ request()->status == null ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">All</a>
        <a href="{{ route('projects.index', ['status' => 'in_progress']) }}" class="btn btn-sm {{ request()->status == 'in_progress' ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">In-Progress</a>
        <a href="{{ route('projects.index', ['status' => 'planning']) }}" class="btn btn-sm {{ request()->status == 'planning' ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">Planning</a>
        <a href="{{ route('projects.index', ['status' => 'terminated']) }}" class="btn btn-sm {{ request()->status == 'terminated' ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">Terminated</a>
    </div>

    <div class="stat-card border-0 shadow-sm p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 border-0 text-muted small py-3">NAME</th>
                        <th class="border-0 text-muted small py-3">CLIENT</th>
                        <th class="border-0 text-muted small py-3">STATUS</th>
                        <th class="border-0 text-muted small py-3">DUE DATE</th>
                        <th class="pe-4 border-0 text-muted small py-3 text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($project as $projects)
                    <tr>
                        <td class="ps-4 fw-medium text-success">
                            <i class="bi bi-folder2 me-2 text-muted"></i>{{ $projects->name }}
                        </td>
                        <td>
                            <span class="text-dark">{{ $projects->client->name ?? 'No Client' }}</span>
                        </td>
                        <td>
                            {{-- Dynamic Badges based on status --}}
                            @php
                            $badgeClass = match($projects->status) {
                            'In-Progress' => 'bg-success-subtle text-success',
                            'planning' => 'bg-info-subtle text-info',
                            'terminated' => 'bg-danger-subtle text-danger',
                            default => 'bg-light text-dark'
                            };
                            @endphp
                            <span class="badge {{ $badgeClass }} rounded-pill px-3">
                                {{ ucfirst($projects->status) }}
                            </span>
                        </td>
                        <td class="text-muted">
                            <i class="bi bi-calendar3 me-1 small"></i>
                            {{ \Carbon\Carbon::parse($projects->due_date)->format('M d, Y') }}
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                @can('show',$projects)
                                <a href="{{ route('projects.show', $projects->id) }}"
                                    class="btn btn-sm btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @endcan
                                @can('update',$projects)
                                <a href="{{ route('projects.edit', $projects->id) }}"
                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('archive',$projects)
                                    @if (!$projects->archived_at)
                                        <form action="{{ route('projects.archive', $projects->id) }}"
                                            method="POST" style="display:inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-warning"
                                                title="Archive"
                                                onclick="return confirm('Archive this project?')">
                                                <i class="bi bi-archive"></i>
                                            </button>
                                        </form>
                                    @else
                                    <span class="badge bg-secondary">Archived</span>
                                    @endif
                                @endcan

                                @can('delete',$projects)
                                <form action="{{ route('projects.destroy', $projects->id) }}"
                                    method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete"
                                        onclick="return confirm('Are you sure you want to delete this project?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endcan

                            </div>
                        </td>
                    </tr>
                    @if ($project->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                            No projects found.
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Bootstrap JS Bundle with Popper --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endpush