@extends('layout')

@section('title', $book->title . ' - Lecture - EduLib')

@section('extra-css')
<style>
    .read-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 2rem;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .read-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        border-bottom: 2px solid #e0e0e0;
        padding-bottom: 1rem;
    }

    .read-header h1 {
        margin: 0;
        font-size: 2rem;
        color: #2c3e50;
        flex: 1;
    }

    .read-header-actions {
        display: flex;
        gap: 1rem;
    }

    .read-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        margin-bottom: 2rem;
        background-color: #f9f9f9;
        padding: 2rem;
        border-radius: 4px;
        max-height: 600px;
        overflow-y: auto;
    }

    .read-footer {
        text-align: center;
        padding: 1rem;
        border-top: 2px solid #e0e0e0;
    }

    .btn-small {
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.95rem;
        transition: background-color 0.3s;
        text-decoration: none;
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

    .book-info-bar {
        background-color: #ecf0f1;
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .book-info-item {
        margin: 0.5rem 1rem 0.5rem 0;
    }

    .book-info-label {
        font-weight: bold;
        color: #2c3e50;
    }

    .book-info-value {
        color: #555;
    }

    @media (max-width: 768px) {
        .read-container {
            margin: 1rem;
            padding: 1rem;
        }

        .read-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .read-header h1 {
            font-size: 1.5rem;
        }

        .read-header-actions {
            width: 100%;
            flex-direction: column;
        }

        .read-content {
            max-height: 400px;
            padding: 1rem;
            font-size: 1rem;
        }
    }
</style>
@endsection

@section('content')
<div class="read-container">
    <div class="read-header">
        <h1>📖 {{ $book->title }}</h1>
        <div class="read-header-actions">
            <a href="{{ route('books.show', $book->id) }}" class="btn-small btn-secondary">Détails</a>
            <a href="{{ route('books.index') }}" class="btn-small btn-secondary">Retour</a>
        </div>
    </div>

    <div class="book-info-bar">
        <div class="book-info-item">
            <span class="book-info-label">Auteur:</span>
            <span class="book-info-value">{{ $book->author }}</span>
        </div>
        <div class="book-info-item">
            <span class="book-info-label">Éditeur:</span>
            <span class="book-info-value">{{ $book->publisher }}</span>
        </div>
        <div class="book-info-item">
            <span class="book-info-label">Pages:</span>
            <span class="book-info-value">{{ $book->pages }}</span>
        </div>
        <div class="book-info-item">
            <span class="book-info-label">Année:</span>
            <span class="book-info-value">{{ $book->publication_year }}</span>
        </div>
    </div>

    @if($book->content)
        <div class="read-content">
            {!! nl2br(e($book->content)) !!}
        </div>
    @else
        <div style="text-align: center; padding: 3rem; background-color: #f0f0f0; border-radius: 4px;">
            <p style="color: #7f8c8d; font-size: 1.1rem;">
                📄 Le contenu de ce livre n'est pas encore disponible en lecture en ligne.
            </p>
            <a href="{{ route('books.show', $book->id) }}" class="btn-small btn-primary" style="margin-top: 1rem;">
                Voir les détails du livre
            </a>
        </div>
    @endif

    <div class="read-footer">
        <a href="{{ route('books.index') }}" class="btn-small btn-secondary">← Retour à la bibliothèque</a>
    </div>
</div>
@endsection
