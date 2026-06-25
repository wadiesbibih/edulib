@extends('layout')

@section('title', $book->title . ' - EduLib')

@section('extra-css')
<style>
    .book-detail-container {
        padding: 2rem;
        max-width: 1000px;
        margin: 0 auto;
    }

    .book-detail {
        background-color: white;
        border-radius: 8px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .back-link {
        display: inline-block;
        color: #3498db;
        text-decoration: none;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .book-header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
        align-items: start;
    }

    .book-cover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

    .book-info-section {
        padding: 1rem 0;
    }

    .book-info-section h1 {
        font-size: 2rem;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .book-info-section .author {
        color: #7f8c8d;
        font-size: 1.1rem;
        margin-bottom: 1rem;
    }

    .book-meta {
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

    .availability {
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
        font-weight: bold;
    }

    .available {
        background-color: #d5f4e6;
        color: #27ae60;
    }

    .unavailable {
        background-color: #fdeaea;
        color: #e74c3c;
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
        background-color: #3498db;
        color: white;
    }

    .btn-primary:hover {
        background-color: #2980b9;
    }

    .btn-secondary {
        background-color: #95a5a6;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #7f8c8d;
    }

    .btn-primary:disabled,
    .btn-secondary:disabled {
        background-color: #bdc3c7;
        cursor: not-allowed;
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

    @media (max-width: 768px) {
        .book-header {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }

        .book-meta {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="book-detail-container">
    <a href="{{ route('books.index') }}" class="back-link">← Retour aux livres</a>

    <div class="book-detail">
        <div class="book-header">
            <div class="book-cover">📖</div>

            <div class="book-info-section">
                <h1>{{ $book->title }}</h1>
                <div class="author">par {{ $book->author }}</div>

                <div class="book-meta">
                    <div class="meta-item">
                        <div class="meta-label">Éditeur</div>
                        <div class="meta-value">{{ $book->publisher }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Année de publication</div>
                        <div class="meta-value">{{ $book->publication_year }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">ISBN</div>
                        <div class="meta-value">{{ $book->isbn }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Pages</div>
                        <div class="meta-value">{{ $book->pages }}</div>
                    </div>
                </div>

                <div class="availability @if($book->available_copies > 0) available @else unavailable @endif">
                    @if($book->available_copies > 0)
                        ✓ {{ $book->available_copies }}/{{ $book->total_copies }} exemplaires disponibles
                    @else
                        ✗ Actuellement indisponible
                    @endif
                </div>

                <div class="action-buttons">
                    <a href="{{ route('books.read', $book->id) }}" class="btn-primary">📖 Lire le livre</a>
                    @auth
                        @if($book->available_copies > 0)
                            <form action="{{ route('books.borrow', $book->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                <button type="submit" class="btn-primary">Emprunter ce livre</button>
                            </form>
                        @else
                            <button class="btn-primary" disabled>Indisponible</button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Se connecter pour emprunter</a>
                    @endauth
                    <a href="{{ route('books.index') }}" class="btn-secondary">Voir tous les livres</a>
                </div>
            </div>
        </div>

        <div class="description-section">
            <h2>À propos de ce livre</h2>
            <p>{{ $book->description }}</p>

            <div class="book-meta" style="margin-top: 2rem;">
                <div class="meta-item">
                    <div class="meta-label">Catégorie</div>
                    <div class="meta-value">{{ $book->category }}</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Langue</div>
                    <div class="meta-value">Français</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Total disponible</div>
                    <div class="meta-value">{{ $book->total_copies }} exemplaires</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Actuellement disponible</div>
                    <div class="meta-value">{{ $book->available_copies }} exemplaires</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
