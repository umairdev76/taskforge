@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="mb-4">
                <a href="{{ route('clients.index') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> BACK TO CLIENTS
                </a>
                <h2 class="fw-bold mt-2">Edit Client</h2>
                <p class="text-muted">Enter the details below to edit a business partner.</p>
            </div>

            @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3">
                <div class="d-flex">
                    <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                    <div>
                        <p class="fw-bold mb-1">Validation Errors</p>
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <div class="stat-card p-5 border-0 shadow-sm bg-white rounded-4">
                <form action="{{ route('clients.update',$client->id) }}" method="POST">
                    @csrf 
                    @method('PUT')
                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="name" class="form-label fw-bold small text-uppercase">Client Name*</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-building"></i>
                                </span>
                                <input type="text" name="name" id="name"
                                    class="form-control bg-light border-start-0 ps-0 @error('name') is-invalid @enderror"
                                    placeholder="Name" value="{{ old('name',$client->name) }}" required>
                            </div>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="email" class="form-label fw-bold small text-uppercase">Contact Email*</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email" id="email"
                                    class="form-control bg-light border-start-0 ps-0 @error('email') is-invalid @enderror"
                                    placeholder="Email" value="{{ old('email',$client->email) }}" required>
                            </div>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="phone" class="form-label fw-bold small text-uppercase">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-telephone"></i>
                                </span>
                                <input type="text" name="phone" id="phone"
                                    class="form-control bg-light border-start-0 ps-0"
                                    placeholder="Phone No" value="{{ old('phone',$client->phone) }}">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary-custom text-white px-5 fw-bold">
                            Update Client
                        </button>
                        <a href="{{ route('clients.index') }}" class="btn btn-light border px-4 fw-semibold text-muted">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection