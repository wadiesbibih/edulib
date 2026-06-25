@extends('layout')

@section('title', 'Business Dashboard - EduLib')

@section('extra-css')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 2rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .dashboard-header h1 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .dashboard-header p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .division-badge {
        display: inline-block;
        background-color: rgba(255,255,255,0.2);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        margin-top: 1rem;
        font-size: 0.9rem;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .card {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        border-left: 5px solid #f5576c;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .card-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .card-number {
        font-size: 2rem;
        color: #f5576c;
        font-weight: bold;
    }

    .card-description {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .quick-actions {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .quick-actions h2 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        font-size: 1.3rem;
    }

    .action-buttons {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
    }

    .courses-section {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .courses-section h2 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .course-item {
        padding: 1rem;
        border: 1px solid #ecf0f1;
        border-radius: 6px;
        margin-bottom: 1rem;
        transition: background-color 0.3s;
    }

    .course-item:hover {
        background-color: #f8f9fa;
    }

    .course-title {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .course-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.85rem;
        color: #7f8c8d;
    }

    .user-info {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .user-info h2 {
        color: #2c3e50;
        margin-bottom: 1rem;
        font-size: 1.3rem;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #ecf0f1;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #7f8c8d;
        font-weight: 500;
    }

    .info-value {
        color: #2c3e50;
        font-weight: 600;
    }

    .highlight-business {
        background-color: #fff5f5;
        padding: 1rem;
        border-radius: 6px;
        border-left: 4px solid #f5576c;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="dashboard-header">
        <h1>💼 Bienvenue {{ $user->name }}!</h1>
        <p>Tableau de bord - Gestion d'Entreprise</p>
        <div class="division-badge">
            📊 Division Business - Année {{ $user->year_of_study }}
        </div>
    </div>

    <div class="highlight-business">
        <strong>💡 Conseil du jour :</strong> Explorez les derniers cours de gestion, finance et entrepreneuriat pour développer vos compétences en affaires.
    </div>

    <div class="dashboard-grid">
        <div class="card">
            <div class="card-icon">📚</div>
            <div class="card-title">Ressources</div>
            <div class="card-number">{{ count($books) }}</div>
            <div class="card-description">Livres et cas d'étude</div>
        </div>

        <div class="card">
            <div class="card-icon">🎓</div>
            <div class="card-title">Cours</div>
            <div class="card-number">{{ count($courses) }}</div>
            <div class="card-description">Cours en Gestion d'Entreprise</div>
        </div>

        <div class="card">
            <div class="card-icon">✅</div>
            <div class="card-title">Inscriptions</div>
            <div class="card-number">{{ $enrolledCourses }}</div>
            <div class="card-description">Cours auxquels vous êtes inscrit</div>
        </div>

        <div class="card">
            <div class="card-icon">🏆</div>
            <div class="card-title">Progression</div>
            <div class="card-number">{{ intval(($enrolledCourses / max(1, count($courses))) * 100) }}%</div>
            <div class="card-description">Taux de progression</div>
        </div>
    </div>

    <div class="quick-actions">
        <h2>⚡ Actions Rapides</h2>
        <div class="action-buttons">
            <a href="{{ route('courses.index') }}" class="btn btn-primary">Voir les Cours</a>
            <a href="{{ route('books.index') }}" class="btn btn-primary">Parcourir les Livres</a>
            <a href="#" class="btn btn-primary">Mes Ressources</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-secondary">Déconnexion</a>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div class="courses-section">
        <h2>📖 Cours Populaires en Gestion d'Entreprise</h2>
        @if($courses->count() > 0)
            @foreach($courses as $course)
                <div class="course-item">
                    <div class="course-title">{{ $course->title }}</div>
                    <div class="course-meta">
                        <span>👨‍🏫 {{ $course->instructor ?? 'Non spécifié' }}</span>
                        <span>⏱️ {{ $course->duration ?? 'N/A' }} heures</span>
                        @if($course->level)
                            <span>📊 Niveau: {{ $course->level }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <p style="color: #7f8c8d; text-align: center;">Aucun cours disponible pour le moment.</p>
        @endif
    </div>

    <div class="user-info">
        <h2>👤 Votre Profil</h2>
        <div class="info-item">
            <span class="info-label">Nom complet:</span>
            <span class="info-value">{{ $user->name }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Email:</span>
            <span class="info-value">{{ $user->email }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Division:</span>
            <span class="info-value">Gestion d'Entreprise</span>
        </div>
        <div class="info-item">
            <span class="info-label">Année d'étude:</span>
            <span class="info-value">Année {{ $user->year_of_study }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Membre depuis:</span>
            <span class="info-value">{{ $user->created_at->format('d M Y') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Statut:</span>
            <span class="info-value">
                <span style="color: #27ae60; font-weight: bold;">✓ Actif</span>
            </span>
        </div>
    </div>
</div>
@endsection
