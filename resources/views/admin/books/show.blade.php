@extends('admin.layout')

@section('title', 'Book Details - ' . $book->title)
@section('page-title', 'Book Details')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-admin">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Books</a></li>
        <li class="breadcrumb-item active">{{ $book->title }}</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="admin-card text-center">
            <div class="bg-light rounded" style="height: 200px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                <i class="bi bi-book" style="font-size: 4rem; color: #ccc;"></i>
            </div>
            <h5>{{ $book->title }}</h5>
            <p class="text-muted mb-3">{{ $book->author }}</p>
            <div class="mb-2">
                <span class="badge bg-info">{{ $book->category }}</span>
                <span class="badge bg-light text-dark">{{ $book->division }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Book Information -->
        <div class="admin-card mb-4">
            <h5 class="mb-3"><i class="bi bi-info-circle"></i> Book Information</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Title</small>
                    <strong>{{ $book->title }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Author</small>
                    <strong>{{ $book->author }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">ISBN</small>
                    <strong>{{ $book->isbn }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Publisher</small>
                    <strong>{{ $book->publisher ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Publication Year</small>
                    <strong>{{ $book->publication_year ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Pages</small>
                    <strong>{{ $book->pages ?? 'N/A' }}</strong>
                </div>
            </div>
        </div>

        <!-- Inventory -->
        <div class="admin-card mb-4">
            <h5 class="mb-3"><i class="bi bi-boxes"></i> Inventory</h5>
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <small class="text-muted d-block">Total Copies</small>
                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary);">{{ $book->total_copies }}</div>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <small class="text-muted d-block">Available</small>
                    <div style="font-size: 2rem; font-weight: bold; color: var(--success);">{{ $book->available_copies }}</div>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <small class="text-muted d-block">Borrowed</small>
                    <div style="font-size: 2rem; font-weight: bold; color: var(--warning);">{{ $book->total_copies - $book->available_copies }}</div>
                </div>
            </div>
        </div>

        <!-- Recent Loans -->
        <div class="admin-card">
            <h5 class="mb-3"><i class="bi bi-calendar"></i> Recent Loans</h5>
            @if (count($book->loans) > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Borrowed</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($book->loans->take(10) as $loan)
                                <tr>
                                    <td>{{ $loan->user->name }}</td>
                                    <td>{{ $loan->borrowed_at->format('M d, Y') }}</td>
                                    <td>{{ $loan->due_date->format('M d, Y') }}</td>
                                    <td>
                                        @if ($loan->status === 'active')
                                            <span class="badge bg-info">Active</span>
                                        @elseif ($loan->status === 'returned')
                                            <span class="badge bg-success">Returned</span>
                                        @else
                                            <span class="badge bg-danger">Overdue</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0"><i class="bi bi-info-circle"></i> No loan records</p>
            @endif
        </div>

        <hr>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-primary-admin">
                <i class="bi bi-pencil"></i> Edit Book
            </a>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Books
            </a>
            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure? This will also delete all related loan records.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Delete Book
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
