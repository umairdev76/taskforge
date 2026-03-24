@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Users</h2>
            <p class="text-muted small">Manage system users and role access.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary-custom text-white px-4 shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i> New User
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="stat-card border-0 shadow-sm p-4 bg-white">
        <div class="table-responsive">
            <table class="table align-middle table-hover border-0 mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 border-0 text-muted small py-3">NAME</th>
                        <th class="border-0 text-muted small py-3">EMAIL</th>
                        <th class="border-0 text-muted small py-3">ROLE</th>
                        <th class="pe-3 border-0 text-muted small py-3 text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($user as $users)
                    <tr>
                        <td class="ps-3 fw-semibold text-dark">{{ $users->name }}</td>
                        <td class="text-muted">{{ $users->email }}</td>
                        <td>
                            @php
                            $roleClass = match($users->role) {
                                'admin' => 'bg-danger-subtle text-danger',
                                'manager' => 'bg-info-subtle text-info',
                                default => 'bg-success-subtle text-success',
                            };
                            @endphp
                            <span class="badge {{ $roleClass }} rounded-pill px-3">
                                {{ ucfirst($users->role) }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                <a href="{{ route('users.edit', $users->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('users.destroy', $users->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"
                                        onclick="return confirm('Are you sure you want to delete this user?')"
                                        {{ auth()->id() === $users->id ? 'disabled' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
