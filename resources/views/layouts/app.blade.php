<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskForge - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body>

    <div class="sidebar">
        <div class="logo"><i class="bi bi-stack me-2 text-success"></i> TaskForge</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}"
                href="{{ route('dashboard') }}">
                <i class="bi bi-grid-fill me-2"></i> Dashboard
            </a>

            <a class="nav-link {{ Route::is('clients.*') ? 'active' : '' }}"
                href="{{ route('clients.index') }}">
                <i class="bi bi-people me-2"></i> Clients
            </a>

            <a class="nav-link {{ Route::is('projects.*') ? 'active' : '' }}"
                href="{{ route('projects.index') }}">
                <i class="bi bi-folder-fill me-2"></i> Projects
            </a>
            @can('is-admin')
            <a class="nav-link {{ Route::is('users.*') ? 'active' : '' }}"
                href="{{ route('users.index') }}">
                <i class="bi bi-person-gear me-2"></i> Users (adm)
            </a>
            @endcan
        </nav>
    </div>

    <div class="main-content">
        <div class="top-nav d-flex justify-content-between align-items-center">
            <div class="links">
                <a href="#" class="text-decoration-none text-dark fw-medium me-4">Overview</a>
                <a href="#" class="text-decoration-none text-muted fw-medium">Reports</a>
            </div>
            <div class="user-profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="profile-meta">
                    <span class="profile-name">{{ auth()->user()->name }}</span>
                    <span class="profile-role">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="profile-logout-form">
                    @csrf
                    <button type="submit" class="profile-logout-btn">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="p-4">
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Page-specific scripts --}}
    @stack('scripts')
</body>

</html>