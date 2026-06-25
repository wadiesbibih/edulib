<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #7c3aed;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        body {
            background: #f8f9fa;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 260px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 1rem 1.5rem;
            margin: 0.25rem 0;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            font-size: 0.95rem;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: white;
        }

        .admin-sidebar .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
        }

        .admin-sidebar .nav-section-title {
            color: rgba(255,255,255,0.5);
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            padding: 1.5rem 1.5rem 0.75rem;
            margin-top: 1.5rem;
            letter-spacing: 1px;
        }

        .admin-sidebar .sidebar-brand {
            color: white;
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 1rem;
        }

        .admin-sidebar .sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
        }

        .admin-main {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .admin-header {
            background: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h4 {
            margin: 0;
            color: #1f2937;
            font-weight: 600;
        }

        .admin-header .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .admin-content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        .admin-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .admin-stat-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            border-left: 4px solid var(--primary);
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        .admin-stat-card h6 {
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .admin-stat-card .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .admin-stat-card.success {
            border-left-color: var(--success);
        }

        .admin-stat-card.success .stat-number {
            color: var(--success);
        }

        .admin-stat-card.warning {
            border-left-color: var(--warning);
        }

        .admin-stat-card.warning .stat-number {
            color: var(--warning);
        }

        .admin-stat-card.danger {
            border-left-color: var(--danger);
        }

        .admin-stat-card.danger .stat-number {
            color: var(--danger);
        }

        .btn-primary-admin {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            transition: all 0.3s ease;
        }

        .btn-primary-admin:hover {
            background: #4338ca;
            border-color: #4338ca;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .table-hover tbody tr:hover {
            background-color: #f9fafb;
        }

        .badge-admin {
            padding: 0.5rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .breadcrumb-admin {
            background: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-admin .breadcrumb-item a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb-admin .breadcrumb-item.active {
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            .admin-sidebar.show {
                max-height: 500px;
            }

            .admin-main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-brand">
                <h5><i class="bi bi-speedometer2"></i> EduLib Admin</h5>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard*') ? 'active' : '' }}">
                <i class="bi bi-graph-up"></i> Dashboard
            </a>

            <div class="nav-section-title">Management</div>

            <a href="{{ route('admin.users.index') }}" class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users
            </a>

            <a href="{{ route('admin.books.index') }}" class="nav-link {{ Route::is('admin.books.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Books
            </a>

            <a href="{{ route('admin.courses.index') }}" class="nav-link {{ Route::is('admin.courses.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i> Courses
            </a>

            <div class="nav-section-title">Reports</div>

            <a href="{{ route('admin.analytics') }}" class="nav-link {{ Route::is('admin.analytics') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Analytics
            </a>

            <div class="nav-section-title">System</div>

            <a href="{{ route('admin.settings') }}" class="nav-link {{ Route::is('admin.settings') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>

            <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div>
                    <h4>@yield('page-title', 'Dashboard')</h4>
                </div>
                <div class="user-menu">
                    <span class="text-muted">{{ auth()->user()->name }}</span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="admin-content">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle"></i> Please fix the errors below
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
