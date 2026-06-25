@extends('admin.layout')

@section('title', 'Analytics & Reports')
@section('page-title', 'Analytics & Reports')

@section('content')
<div class="row">
    <!-- Top Borrowed Books -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-bar-chart"></i> Top 10 Borrowed Books</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Book</th>
                            <th>Loans</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topBorrowedBooks as $book)
                            <tr>
                                <td>
                                    <strong>{{ substr($book->title, 0, 30) }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $book->author }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $book->loans_count }}</span>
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

    <!-- Top Enrolled Courses -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-bar-chart"></i> Top 10 Enrolled Courses</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Enrollments</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topEnrolledCourses as $course)
                            <tr>
                                <td>
                                    <strong>{{ substr($course->title, 0, 30) }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $course->instructor }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $course->enrollments_count }}</span>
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

<div class="row">
    <!-- Enrollment Trends -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-graph-up"></i> Enrollment Trends (Last 30 Days)</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollmentTrends as $trend)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($trend->date)->format('M d, Y') }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" style="width: {{ ($trend->count / 50) * 100 }}%">
                                            {{ $trend->count }}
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

    <!-- Loan Activity -->
    <div class="col-md-6 mb-4">
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-book"></i> Loan Activity (Last 30 Days)</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($loanActivity as $activity)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: {{ ($activity->count / 50) * 100 }}%">
                                            {{ $activity->count }}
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
