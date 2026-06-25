@extends('layout')

@section('title', $course->title . ' - EduLib')

@section('extra-css')
<style>
    .course-detail-container {
        padding: 2rem;
        max-width: 1000px;
        margin: 0 auto;
    }

    .course-detail {
        background-color: white;
        border-radius: 8px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .back-link {
        display: inline-block;
        color: #9b59b6;
        text-decoration: none;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .course-header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
        align-items: start;
    }

    .course-icon {
        background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
        padding: 3rem;
        border-radius: 8px;
        text-align: center;
        color: white;
        font-size: 5rem;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .course-info-section {
        padding: 1rem 0;
    }

    .course-info-section h1 {
        font-size: 2rem;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .course-info-section .instructor {
        color: #7f8c8d;
        font-size: 1.1rem;
        margin-bottom: 1rem;
    }

    .course-meta {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .meta-item {
        padding: 1rem;
        background-color: #f8f9fa;
        border-radius: 4px;
    }

    .meta-label {
        color: #7f8c8d;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .meta-value {
        color: #2c3e50;
        font-size: 1rem;
        font-weight: bold;
        margin-top: 0.25rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .btn-primary,
    .btn-secondary {
        flex: 1;
        padding: 1rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: bold;
        transition: all 0.3s;
        text-decoration: none;
        text-align: center;
        display: inline-block;
    }

    .btn-primary {
        background-color: #9b59b6;
        color: white;
    }

    .btn-primary:hover {
        background-color: #8e44ad;
    }

    .btn-secondary {
        background-color: #95a5a6;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #7f8c8d;
    }

    .description-section {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #ecf0f1;
    }

    .description-section h2 {
        color: #2c3e50;
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .description-section p {
        color: #555;
        line-height: 1.8;
        margin-bottom: 1rem;
    }

    .description-section ul {
        color: #555;
        line-height: 1.8;
        margin-left: 1.5rem;
        margin-bottom: 1rem;
    }

    .description-section li {
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .course-header {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .course-meta {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="course-detail-container">
    <a href="{{ route('courses.index') }}" class="back-link">← Retour aux cours</a>

    <div class="course-detail">
        <div class="course-header">
            <div class="course-icon">🎓</div>

            <div class="course-info-section">
                <h1>{{ $course->title }}</h1>
                <div class="instructor">par {{ $course->instructor }}</div>

                <div class="course-meta">
                    <div class="meta-item">
                        <div class="meta-label">Durée</div>
                        <div class="meta-value">{{ $course->duration_hours }} heures</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Niveau</div>
                        <div class="meta-value">{{ $course->level }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Catégorie</div>
                        <div class="meta-value">{{ $course->category }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Langue</div>
                        <div class="meta-value">Français</div>
                    </div>
                </div>

                <div class="action-buttons">
                    @auth
                        <form action="{{ route('courses.enroll', $course->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn-primary">S'inscrire à ce cours</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Se connecter pour s'inscrire</a>
                    @endauth
                    <a href="{{ route('courses.index') }}" class="btn-secondary">Voir tous les cours</a>
                </div>
            </div>
        </div>

        <div class="description-section">
            <h2>À propos de ce cours</h2>
            <p>{{ $course->description }}</p>

            @if($course->objectives)
                <h2>Objectifs du cours</h2>
                <ul>
                    @foreach(explode(',', $course->objectives) as $objective)
                        <li>{{ trim($objective) }}</li>
                    @endforeach
                </ul>
            @endif

            @if($course->prerequisites)
                <h2>Prérequis</h2>
                <ul>
                    @foreach(explode(',', $course->prerequisites) as $prerequisite)
                        <li>{{ trim($prerequisite) }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
