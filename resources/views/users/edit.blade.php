@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="mb-4">
                <a href="{{ route('users.index') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> BACK TO USERS
                </a>
                <h2 class="fw-bold mt-2">Edit User</h2>
                <p class="text-muted">Update user profile details and role permissions.</p>
            </div>

            @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3">
                <p class="fw-bold mb-2">Validation Errors</p>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="stat-card p-5 border-0 shadow-sm bg-white rounded-4">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold small text-uppercase">Name*</label>
                        <input type="text" id="name" name="name"
                            class="form-control bg-light @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-bold small text-uppercase">Email*</label>
                        <input type="email" id="email" name="email"
                            class="form-control bg-light @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label fw-bold small text-uppercase">Role*</label>
                        <select id="role" name="role" class="form-select bg-light @error('role') is-invalid @enderror" required>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="employee" {{ old('role', $user->role) === 'employee' ? 'selected' : '' }}>Employee</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold small text-uppercase">Password (Optional)</label>
                        <input type="password" id="password" name="password"
                            class="form-control bg-light @error('password') is-invalid @enderror">
                        <small class="text-muted">Leave empty if you don't want to change the password.</small>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary-custom text-white px-5 fw-bold">Update User</button>
                        <a href="{{ route('users.index') }}" class="btn btn-light border px-4 fw-semibold text-muted">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
