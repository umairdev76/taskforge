@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Clients</h2>
            <p class="text-muted small">Manage your business partners and their associated projects.</p>
        </div>
        @can('create',App\Models\Client::class)
        <a href="{{ route('clients.create') }}" class="btn btn-primary-custom text-white px-4 shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i> New Client
        </a>
        @endcan
    </div>

    <div class="stat-card border-0 shadow-sm p-4 bg-white">
        <div class="table-responsive">
            <table id="clientsTable" class="table align-middle table-hover border-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 border-0 text-muted small py-3">CLIENT NAME</th>
                        <th class="border-0 text-muted small py-3">CONTACT EMAIL</th>
                        <th class="border-0 text-muted small py-3">PROJECTS</th>
                        <th class="pe-3 border-0 text-muted small py-3 text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($client as $clients)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3 bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                    {{ strtoupper(substr($clients->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold text-dark">{{ $clients->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted italic">{{ $clients->email }}</td>
                        <td>
                            <span class="badge bg-light text-dark border px-3 rounded-pill">
                                {{ $clients->projects_count ?? $clients->projects->count() }} Projects
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                <a href="{{ route('clients.show',$clients->id) }}"
                                    class="btn btn-sm btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Edit --}}
                                @can('update',$clients)
                                <a href="{{ route('clients.edit', $clients->id) }}"
                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan

                                {{-- Delete --}}
                                @can('delete',$clients)
                                <form action="{{ route('clients.destroy', $clients->id) }}"
                                    method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete"
                                        onclick="return confirm('Are you sure you want to delete?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endcan

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- DataTables CSS & JS --}}
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    /* TaskForge DataTable Custom Styles */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #10b981 !important;
        border-color: #10b981 !important;
        color: white !important;
        border-radius: 50%;
    }

    .dataTables_filter input {
        border-radius: 20px;
        padding: 5px 15px;
        border: 1px solid #e5e7eb;
        background-color: #f9fafb;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#clientsTable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "info": false,
            "language": {
                "search": "",
                "searchPlaceholder": "Search clients..."
            }
        });
    });
</script>
@endpush

@endsection