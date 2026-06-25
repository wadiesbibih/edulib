@extends('layout')

@section('title', __('messages.courses') . ' - EduLib')

@section('extra-css')
<style>
    .courses-container {
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .courses-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .courses-header h1 {
        font-size: 2.5rem;
        color: #2c3e50;
        margin-bottom: 1rem;
    }

    .category-filter {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .category-btn {
        padding: 0.75rem 1.5rem;
        border: 2px solid #9b59b6;
        background-color: white;
        color: #9b59b6;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .category-btn:hover,
    .category-btn.active {
        background-color: #9b59b6;
        color: white;
    }

    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .course-card {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }

    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .course-category {
        display: inline-block;
        background-color: #f4e8f8;
        color: #2c3e50;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        width: fit-content;
    }

    .course-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .course-instructor {
        color: #7f8c8d;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
    }

    .course-description {
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .course-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        font-size: 0.85rem;
        color: #7f8c8d;
    }

    .course-level {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background-color: #e8f4f8;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
        color: #2c3e50;
    }

    .course-duration {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .course-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-small {
        flex: 1;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s;
        text-decoration: none;
        text-align: center;
        display: inline-block;
    }

    .btn-details {
        background-color: #9b59b6;
        color: white;
    }

    .btn-details:hover {
        background-color: #8e44ad;
    }

    .btn-enroll {
        background-color: #f39c12;
        color: white;
    }

    .btn-enroll:hover {
        background-color: #e67e22;
    }

    .no-courses {
        text-align: center;
        padding: 2rem;
        color: #7f8c8d;
    }
</style>
@endsection

@section('content')
<div class="courses-container">
    <div class="courses-header">
        <h1>🎓 {{ __('messages.courses') }}</h1>
        <p>Développez vos compétences dans les domaines clés</p>
    </div>

    <div class="category-filter">
        <a href="{{ route('courses.index') }}" class="category-btn @if(!isset($category)) active @endif">
            Tous les cours
        </a>
        @foreach($categories as $cat)
            @if(!empty($cat))
                <a href="{{ route('courses.byCategory', $cat) }}" class="category-btn @if(isset($category) && $category == $cat) active @endif">
                    {{ $cat }}
                </a>
            @endif
        @endforeach
    </div>

    @if($courses->count() > 0)
        <div class="courses-grid">
            @foreach($courses as $course)
                <div class="course-card">
                    <span class="course-category">{{ $course->category }}</span>
                    <div class="course-title">{{ $course->title }}</div>
                    <div class="course-instructor">par {{ $course->instructor }}</div>
                    <div class="course-description">{{ Str::limit($course->description, 100) }}</div>
                    
                    <div class="course-meta">
                        <span class="course-level">{{ $course->level }}</span>
                        <div class="course-duration">
                            ⏱ {{ $course->duration_hours }}h
                        </div>
                    </div>

                    <div class="course-actions" style="margin-top: 1rem;">
                        <a href="{{ route('courses.show', $course->id) }}" class="btn-small btn-details">Détails</a>
                        @auth
                            <form action="{{ route('courses.enroll', $course->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                <button type="submit" class="btn-small btn-enroll">S'inscrire</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-small btn-enroll">Se connecter</a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-courses">
            <p>Aucun cours trouvé dans cette catégorie.</p>
        </div>
    @endif
</div>
@endsection
