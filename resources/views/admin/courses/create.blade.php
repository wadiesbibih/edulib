@extends('admin.layout')

@section('title', 'Add New Course')
@section('page-title', 'Add New Course')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="admin-card">
            <h5 class="mb-4"><i class="bi bi-plus-circle"></i> Add New Course</h5>

            <form action="{{ route('admin.courses.store') }}" method="POST">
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
                        <label for="instructor" class="form-label">Instructor *</label>
                        <input type="text" class="form-control @error('instructor') is-invalid @enderror" 
                               id="instructor" name="instructor" value="{{ old('instructor') }}" required>
                        @error('instructor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category *</label>
                        <input type="text" class="form-control @error('category') is-invalid @enderror" 
                               id="category" name="category" value="{{ old('category') }}" required>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="division" class="form-label">Division *</label>
                        <input type="text" class="form-control @error('division') is-invalid @enderror" 
                               id="division" name="division" value="{{ old('division') }}" required>
                        @error('division')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="level" class="form-label">Level *</label>
                        <select class="form-select @error('level') is-invalid @enderror" id="level" name="level" required>
                            <option value="">Select Level</option>
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced">Advanced</option>
                        </select>
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="duration_hours" class="form-label">Duration (Hours) *</label>
                        <input type="number" class="form-control @error('duration_hours') is-invalid @enderror" 
                               id="duration_hours" name="duration_hours" value="{{ old('duration_hours') }}" required min="1">
                        @error('duration_hours')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="language" class="form-label">Language</label>
                        <input type="text" class="form-control @error('language') is-invalid @enderror" 
                               id="language" name="language" value="{{ old('language', 'French') }}">
                        @error('language')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="objectives" class="form-label">Objectives</label>
                    <textarea class="form-control @error('objectives') is-invalid @enderror" 
                              id="objectives" name="objectives" rows="3">{{ old('objectives') }}</textarea>
                    @error('objectives')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="prerequisites" class="form-label">Prerequisites</label>
                    <textarea class="form-control @error('prerequisites') is-invalid @enderror" 
                              id="prerequisites" name="prerequisites" rows="3">{{ old('prerequisites') }}</textarea>
                    @error('prerequisites')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <div class="d-flex gap-2 justify-content-between">
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary-admin">
                        <i class="bi bi-check-circle"></i> Add Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
