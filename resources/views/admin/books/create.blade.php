@extends('admin.layout')

@section('title', 'Add New Book')
@section('page-title', 'Add New Book')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="admin-card">
            <h5 class="mb-4"><i class="bi bi-plus-circle"></i> Add New Book</h5>

            <form action="{{ route('admin.books.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="author" class="form-label">Author *</label>
                        <input type="text" class="form-control @error('author') is-invalid @enderror" 
                               id="author" name="author" value="{{ old('author') }}" required>
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="isbn" class="form-label">ISBN *</label>
                        <input type="text" class="form-control @error('isbn') is-invalid @enderror" 
                               id="isbn" name="isbn" value="{{ old('isbn') }}" required>
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category *</label>
                        <input type="text" class="form-control @error('category') is-invalid @enderror" 
                               id="category" name="category" value="{{ old('category') }}" required>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="division" class="form-label">Division *</label>
                        <input type="text" class="form-control @error('division') is-invalid @enderror" 
                               id="division" name="division" value="{{ old('division') }}" required>
                        @error('division')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="publisher" class="form-label">Publisher</label>
                        <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                               id="publisher" name="publisher" value="{{ old('publisher') }}">
                        @error('publisher')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="publication_year" class="form-label">Publication Year</label>
                        <input type="number" class="form-control @error('publication_year') is-invalid @enderror" 
                               id="publication_year" name="publication_year" value="{{ old('publication_year') }}">
                        @error('publication_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="pages" class="form-label">Pages</label>
                        <input type="number" class="form-control @error('pages') is-invalid @enderror" 
                               id="pages" name="pages" value="{{ old('pages') }}">
                        @error('pages')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="language" class="form-label">Language</label>
                        <input type="text" class="form-control @error('language') is-invalid @enderror" 
                               id="language" name="language" value="{{ old('language', 'French') }}">
                        @error('language')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="total_copies" class="form-label">Total Copies *</label>
                        <input type="number" class="form-control @error('total_copies') is-invalid @enderror" 
                               id="total_copies" name="total_copies" value="{{ old('total_copies') }}" required min="1">
                        @error('total_copies')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="available_copies" class="form-label">Available Copies *</label>
                        <input type="number" class="form-control @error('available_copies') is-invalid @enderror" 
                               id="available_copies" name="available_copies" value="{{ old('available_copies') }}" required min="0">
                        @error('available_copies')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <div class="d-flex gap-2 justify-content-between">
                    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary-admin">
                        <i class="bi bi-check-circle"></i> Add Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
