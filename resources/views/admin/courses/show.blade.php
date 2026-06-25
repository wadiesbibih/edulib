@extends('admin.layout')

@section('title', 'Course Details - ' . $course->title)
@section('page-title', 'Course Details')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-admin">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
        <li class="breadcrumb-item active">{{ $course->title }}</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="admin-card text-center">
            <div class="bg-light rounded" style="height: 200px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                <i class="bi bi-mortarboard" style="font-size: 4rem; color: #ccc;"></i>
            </div>
            <h5>{{ $course->title }}</h5>
            <p class="text-muted mb-3">{{ $course->instructor }}</p>
            <div class="mb-2">
                <span class="badge bg-info">{{ $course->category }}</span>
                <span class="badge bg-light text-dark">{{ $course->level }}</span>
            </div>
            <div class="mt-3">
                <small class="text-muted d-block">Duration</small>
                <strong>{{ $course->duration_hours }} Hours</strong>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Course Information -->
        <div class="admin-card mb-4">
            <h5 class="mb-3"><i class="bi bi-info-circle"></i> Course Information</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Title</small>
                    <strong>{{ $course->title }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Instructor</small>
                    <strong>{{ $course->instructor }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Category</small>
                    <strong>{{ $course->category }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Division</small>
                    <strong>{{ $course->division }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Level</small>
                    <span class="badge bg-secondary">{{ $course->level }}</span>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Language</small>
                    <strong>{{ $course->language ?? 'N/A' }}</strong>
                </div>
            </div>

            @if ($course->description)
                <hr>
                <small class="text-muted d-block">Description</small>
                <p>{{ $course->description }}</p>
            @endif

            @if ($course->objectives)
                <small class="text-muted d-block">Objectives</small>
                <p>{{ $course->objectives }}</p>
            @endif
        </div>

        <!-- Enrollment Stats -->
        <div class="admin-card mb-4">
            <h5 class="mb-3"><i class="bi bi-people"></i> Enrollment Statistics</h5>
            <div class="row">
                <div class="col-md-6 text-center mb-3">
                    <small class="text-muted d-block">Total Enrolled</small>
                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary);">{{ $enrollmentCount }}</div>
                </div>
                <div class="col-md-6 text-center mb-3">
                    <small class="text-muted d-block">Active</small>
                    <div style="font-size: 2rem; font-weight: bold; color: var(--success);">{{ $course->enrollments()->where('status', 'active')->count() }}</div>
                </div>
            </div>
        </div>

        <!-- Enrolled Users -->
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-person-lines-fill"></i> Enrolled Users</h5>
            @if ($enrollmentCount > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Division</th>
                                <th>Status</th>
                                <th>Enrolled</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($course->enrollments as $enrollment)
                                <tr>
                                    <td><strong>{{ $enrollment->user->name }}</strong></td>
                                    <td>{{ $enrollment->user->email }}</td>
                                    <td>{{ substr($enrollment->user->division, 0, 25) }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $enrollment->status }}</span>
                                    </td>
                                    <td>{{ $enrollment->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0"><i class="bi bi-info-circle"></i> No enrollments yet</p>
            @endif
        </div>

        <hr>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-primary-admin">
                <i class="bi bi-pencil"></i> Edit Course
            </a>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Courses
            </a>
            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure? This will also remove all enrollments.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Delete Course
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
