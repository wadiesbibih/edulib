@extends('admin.layout')

@section('title', 'User Details - ' . $user->name)
@section('page-title', 'User Details')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-admin">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
        <li class="breadcrumb-item active">{{ $user->name }}</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="admin-card">
            <div class="text-center mb-3">
                <div class="bg-light rounded-circle" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class="bi bi-person" style="font-size: 3rem; color: #ccc;"></i>
                </div>
                <h5>{{ $user->name }}</h5>
                <p class="text-muted mb-0">{{ $user->email }}</p>
            </div>
            <hr>
            <div class="mb-3">
                <small class="text-muted d-block">Division</small>
                <strong>{{ $user->division }}</strong>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Year of Study</small>
                <strong>{{ $user->year_of_study }}</strong>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Role</small>
                @if ($user->role === 'admin')
                    <span class="badge bg-danger">Admin</span>
                @else
                    <span class="badge bg-secondary">User</span>
                @endif
            </div>
            <div class="mb-3">
                <small class="text-muted d-block">Member Since</small>
                <strong>{{ $user->created_at->format('M d, Y') }}</strong>
            </div>
            <hr>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary-admin">
                    <i class="bi bi-pencil"></i> Edit User
                </a>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash"></i> Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- User Information -->
        <div class="admin-card mb-4">
            <h5 class="mb-3"><i class="bi bi-info-circle"></i> User Information</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Full Name</small>
                    <strong>{{ $user->name }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Email Address</small>
                    <strong>{{ $user->email }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Division</small>
                    <strong>{{ $user->division }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Email Verification</small>
                    @if ($user->email_verified_at)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Verified
                        </span>
                    @else
                        <span class="badge bg-warning">
                            <i class="bi bi-clock"></i> Pending
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Enrollments -->
        <div class="admin-card mb-4">
            <h5 class="mb-3">
                <i class="bi bi-mortarboard"></i> Courses Enrolled ({{ count($user->enrollments) }})
            </h5>
            @if (count($user->enrollments) > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Course</th>
                                <th>Status</th>
                                <th>Enrolled</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user->enrollments as $enrollment)
                                <tr>
                                    <td>
                                        <strong>{{ $enrollment->course->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $enrollment->course->instructor }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $enrollment->status }}</span>
                                    </td>
                                    <td>
                                        <small>{{ $enrollment->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0"><i class="bi bi-info-circle"></i> Not enrolled in any courses</p>
            @endif
        </div>

        <!-- Loans -->
        <div class="admin-card">
            <h5 class="mb-3">
                <i class="bi bi-book"></i> Book Loans ({{ count($user->loans) }})
            </h5>
            @if (count($user->loans) > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Book</th>
                                <th>Status</th>
                                <th>Borrowed</th>
                                <th>Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user->loans as $loan)
                                <tr>
                                    <td>
                                        <strong>{{ $loan->book->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $loan->book->author }}</small>
                                    </td>
                                    <td>
                                        @if ($loan->status === 'active')
                                            <span class="badge bg-info">Active</span>
                                        @elseif ($loan->status === 'returned')
                                            <span class="badge bg-success">Returned</span>
                                        @else
                                            <span class="badge bg-danger">Overdue</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $loan->borrowed_at->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <small>{{ $loan->due_date->format('M d, Y') }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0"><i class="bi bi-info-circle"></i> No book loans</p>
            @endif
        </div>
    </div>
</div>
@endsection
