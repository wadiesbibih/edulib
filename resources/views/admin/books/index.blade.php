@extends('admin.layout')

@section('title', 'Books Management')
@section('page-title', 'Books Management')

@section('content')
<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><i class="bi bi-book"></i> All Books</h5>
        <div class="btn-group">
            <a href="{{ route('admin.books.create') }}" class="btn btn-sm btn-primary-admin">
                <i class="bi bi-plus-circle"></i> Add Book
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
                    <th>Author</th>
                    <th>Category</th>
                    <th>Available</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            <strong>{{ substr($book->title, 0, 30) }}</strong>
                        </td>
                        <td>
                            <small>{{ $book->author }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $book->category }}</span>
                        </td>
                        <td>
                            <strong>{{ $book->available_copies }}</strong>
                        </td>
                        <td>{{ $book->total_copies }}</td>
                        <td>
                            @if ($book->available_copies == 0)
                                <span class="badge bg-danger">Out of Stock</span>
                            @elseif ($book->available_copies < 3)
                                <span class="badge bg-warning">Low Stock</span>
                            @else
                                <span class="badge bg-success">Available</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.books.show', $book) }}" class="btn btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
                        <td colspan="7" class="text-center text-muted py-5">No books found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $books->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
