@extends('layout')

@section('title', __('messages.books') . ' - EduLib')

@section('extra-css')
<style>
    .books-container {
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .books-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .books-header h1 {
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
        border: 2px solid #3498db;
        background-color: white;
        color: #3498db;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .category-btn:hover,
    .category-btn.active {
        background-color: #3498db;
        color: white;
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .book-card {
        background-color: white;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }

    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .book-category {
        display: inline-block;
        background-color: #e8f4f8;
        color: #2c3e50;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        width: fit-content;
    }

    .book-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .book-author {
        color: #7f8c8d;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
    }

    .book-description {
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .book-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        font-size: 0.85rem;
        color: #7f8c8d;
    }

    .book-availability {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .availability-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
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

    .book-actions {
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
        background-color: #3498db;
        color: white;
    }

    .btn-details:hover {
        background-color: #2980b9;
    }

    .btn-borrow {
        background-color: #27ae60;
        color: white;
    }

    .btn-borrow:hover:not(:disabled) {
        background-color: #229954;
    }

    .btn-borrow:disabled {
        background-color: #bdc3c7;
        cursor: not-allowed;
    }

    .no-books {
        text-align: center;
        padding: 2rem;
        color: #7f8c8d;
    }
</style>
@endsection

@section('content')
<div class="books-container">
    <div class="books-header">
        <h1>📚 {{ __('messages.books') }}</h1>
        <p>Découvrez notre collection de livres dans les domaines clés</p>
    </div>

    <div class="category-filter">
        <a href="{{ route('books.index') }}" class="category-btn @if(!isset($category)) active @endif">
            Tous les livres
        </a>
        @foreach($categories as $cat)
            @if(!empty($cat))
                <a href="{{ route('books.byCategory', $cat) }}" class="category-btn @if(isset($category) && $category == $cat) active @endif">
                    {{ $cat }}
                </a>
            @endif
        @endforeach
    </div>

    @if($books->count() > 0)
        <div class="books-grid">
            @foreach($books as $book)
                <div class="book-card">
                    <span class="book-category">{{ $book->category }}</span>
                    <div class="book-title">{{ $book->title }}</div>
                    <div class="book-author">par {{ $book->author }}</div>
                    <div class="book-description">{{ Str::limit($book->description, 120) }}</div>
                    
                    <div class="book-info">
                        <div>{{ $book->publication_year }}</div>
                        <div>{{ $book->pages }} pages</div>
                    </div>

                    <div class="book-availability">
                        @if($book->available_copies > 0)
                            <span class="availability-badge available">
                                {{ $book->available_copies }}/{{ $book->total_copies }} disponible
                            </span>
                        @else
                            <span class="availability-badge unavailable">
                                Indisponible
                            </span>
                        @endif
                    </div>

                    <div class="book-actions" style="margin-top: 1rem;">
                        <a href="{{ route('books.read', $book->id) }}" class="btn-small btn-details">📖 Lire</a>
                        <a href="{{ route('books.show', $book->id) }}" class="btn-small btn-details">Détails</a>
                        @auth
                            @if($book->available_copies > 0)
                                <form action="{{ route('books.borrow', $book->id) }}" method="POST" style="flex: 1;">
                                    @csrf
                                    <button type="submit" class="btn-small btn-borrow">Emprunter</button>
                                </form>
                            @else
                                <button class="btn-small btn-borrow" disabled>Indisponible</button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-small btn-borrow">Se connecter</a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-books">
            <p>Aucun livre trouvé dans cette catégorie.</p>
        </div>
    @endif
</div>
@endsection
