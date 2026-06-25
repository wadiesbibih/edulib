@extends('admin.layout')

@section('title', 'Courses Management')
@section('page-title', 'Courses Management')

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><i class="bi bi-mortarboard"></i> All Courses</h5>
        <div class="btn-group">
            <a href="{{ route('admin.courses.create') }}" class="btn btn-sm btn-primary-admin">
                <i class="bi bi-plus-circle"></i> Add Course
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Instructor</th>
                    <th>Category</th>
                    <th>Division</th>
                    <th>Level</th>
                    <th>Duration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>
                            <strong>{{ substr($course->title, 0, 35) }}</strong>
                        </td>
                        <td>
                            <small>{{ $course->instructor }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $course->category }}</span>
                        </td>
                        <td>
                            <small>{{ substr($course->division, 0, 20) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $course->level }}</span>
                        </td>
                        <td>{{ $course->duration_hours }}h</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No courses found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $courses->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
