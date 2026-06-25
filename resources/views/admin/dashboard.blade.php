@extends('admin.layout')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-3">
        <div class="admin-stat-card">
            <h6>Total Users</h6>
            <div class="stat-number">{{ $totalUsers }}</div>
            <small class="text-muted">Active members</small>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="admin-stat-card success">
            <h6>Total Books</h6>
            <div class="stat-number">{{ $totalBooks }}</div>
            <small class="text-muted">In library</small>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="admin-stat-card warning">
            <h6>Total Courses</h6>
            <div class="stat-number">{{ $totalCourses }}</div>
            <small class="text-muted">Available</small>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="admin-stat-card danger">
            <h6>Active Loans</h6>
            <div class="stat-number">{{ $activeLoans }}</div>
            <small class="text-muted">Books borrowed</small>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Users -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="bi bi-people"></i> Recent Users</h5>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary-admin">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Division</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentUsers as $user)
                            <tr>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td><small>{{ $user->email }}</small></td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ substr($user->division, 0, 15) }}...</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-xs btn-outline-primary">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No users yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock Books -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Low Stock Books</h5>
                <a href="{{ route('admin.books.index') }}" class="btn btn-sm btn-primary-admin">Manage</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Available</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockBooks as $book)
                            <tr>
                                <td><strong>{{ substr($book->title, 0, 20) }}...</strong></td>
                                <td>{{ $book->available_copies }}</td>
                                <td>{{ $book->total_copies }}</td>
                                <td>
                                    @if ($book->available_copies == 0)
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @else
                                        <span class="badge bg-warning">Low Stock</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">All books well stocked</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Enrollment Stats -->
    <div class="col-md-12 mb-4">
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Recent Enrollments</h5>
                <span class="badge bg-primary">{{ $totalEnrollments }} Total</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Course</th>
                            <th>Enrolled</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollmentStats as $enrollment)
                            <tr>
                                <td><strong>{{ $enrollment->user->name ?? 'N/A' }}</strong></td>
                                <td>{{ substr($enrollment->course->title ?? 'N/A', 0, 30) }}</td>
                                <td><small class="text-muted">{{ $enrollment->created_at->diffForHumans() }}</small></td>
                                <td>
                                    <span class="badge bg-success">{{ $enrollment->status ?? 'Active' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No enrollments yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Users by Division Chart -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-pie-chart"></i> Users by Division</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <tbody>
                        @forelse ($usersByDivision as $item)
                            <tr>
                                <td>{{ $item->division }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" style="width: {{ ($item->count / $totalUsers) * 100 }}%">
                                            {{ $item->count }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">No data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Books by Category Chart -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-bar-chart"></i> Books by Category</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <tbody>
                        @forelse ($booksByCategory as $item)
                            <tr>
                                <td>{{ $item->category }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: {{ ($item->count / $totalBooks) * 100 }}%">
                                            {{ $item->count }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">No data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
